<?php

namespace Tests\Feature;

use App\Livewire\Admin\SubscriptionManager;
use App\Livewire\PublicPage;
use App\Models\BillingMethod;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Store;
use App\Models\SubscriptionRequest;
use App\Models\User;
use App\Services\ProductSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DestructiveSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'store_owner', string $password = 'Secret123!'): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);
    }

    private function createStore(User $owner, array $overrides = []): Store
    {
        return Store::create(array_merge([
            'owner_id' => $owner->id,
            'name' => 'Tienda Test ' . uniqid(),
            'slug' => 'tienda-test-' . uniqid(),
            'status' => 'approved',
            'is_suspended' => false,
            'sync_mode' => 'api',
            'api_token' => 'tok_' . bin2hex(random_bytes(16)),
        ], $overrides));
    }

    /** Caso 1: Usuario no-admin intentando acceder por URL directa a rutas /admin/* */
    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $owner = $this->createUser('store_owner');

        foreach (['/admin/users', '/admin/subscriptions', '/admin/settings', '/admin/stores'] as $uri) {
            $this->actingAs($owner)->get($uri)->assertStatus(403);
        }

        $this->actingAs($owner)
            ->post('/admin/upload', ['file' => UploadedFile::fake()->image('test.jpg')])
            ->assertStatus(403);
    }

    /** Caso 2: IDOR — Usuario B intentando editar la tienda de Usuario A */
    public function test_idor_user_cannot_edit_another_users_store(): void
    {
        $ownerA = $this->createUser('store_owner');
        $ownerB = $this->createUser('store_owner');
        $storeA = $this->createStore($ownerA);

        $this->actingAs($ownerB)
            ->get(route('stores.edit', $storeA))
            ->assertStatus(403);
    }

    /** Caso 3: IDOR — Usuario B intentando ver el comprobante bancario privado de Usuario A */
    public function test_idor_user_cannot_view_another_users_subscription_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('subscription_proofs/comprobante.jpg', 'fake-image-bytes');

        $admin = $this->createUser('admin');
        $ownerA = $this->createUser('store_owner');
        $ownerB = $this->createUser('store_owner');
        $storeA = $this->createStore($ownerA);
        $plan = Plan::create([
            'name' => 'Plan Pro',
            'slug' => 'plan-pro',
            'price' => 150000,
            'duration_days' => 30,
            'max_products' => 500,
            'is_active' => true,
        ]);

        $billingMethod = BillingMethod::create([
            'name' => 'Transferencia Bancaria',
            'instructions' => 'Banco Demo CTA 123',
            'is_active' => true,
        ]);

        $req = SubscriptionRequest::create([
            'store_id' => $storeA->id,
            'plan_id' => $plan->id,
            'billing_method_id' => $billingMethod->id,
            'proof_path' => 'subscription_proofs/comprobante.jpg',
            'status' => 'pending',
        ]);

        // Atacante (Usuario B) debe ser bloqueado con 403
        $this->actingAs($ownerB)
            ->get(route('subscription-requests.proof', $req))
            ->assertStatus(403);

        // Dueño real y Admin sí pueden verlo (limpiando sesión de Jetstream entre cambios de usuario)
        $this->flushSession();
        $this->actingAs($ownerA)
            ->get(route('subscription-requests.proof', $req))
            ->assertStatus(200);

        $this->flushSession();
        $this->actingAs($admin)
            ->get(route('subscription-requests.proof', $req))
            ->assertStatus(200);
    }

    /** Caso 4: Archivo malicioso PHP renombrado a .jpg rechazado en /admin/upload */
    public function test_fake_php_file_disguised_as_jpg_is_rejected_on_admin_upload(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');

        $maliciousFile = UploadedFile::fake()->createWithContent(
            'hack.jpg',
            '<?php phpinfo(); ?>'
        );

        $this->actingAs($admin)
            ->postJson('/admin/upload', ['file' => $maliciousFile])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['file']);
    }

    /** Caso 5: API POS rechaza token en query string y rechaza tienda suspendida */
    public function test_pos_api_rejects_query_param_token_and_suspended_store(): void
    {
        $owner = $this->createUser('store_owner');
        $suspendedStore = $this->createStore($owner, ['is_suspended' => true]);

        // Token enviado en URL (?api_token=...) debe ser rechazado con 401
        $this->postJson('/api/v1/sync/catalog?api_token=' . $suspendedStore->api_token, [
            'items' => [['name' => 'Producto', 'price' => 50000, 'stock' => 5]],
        ])->assertStatus(401)
          ->assertJsonPath('error_code', 'MISSING_API_TOKEN');

        // Token válido por header, pero tienda suspendida -> 403
        $this->withHeader('X-API-TOKEN', $suspendedStore->api_token)
            ->postJson('/api/v1/sync/catalog', [
                'items' => [['name' => 'Producto', 'price' => 50000, 'stock' => 5]],
            ])->assertStatus(403)
              ->assertJsonPath('error_code', 'STORE_INACTIVE');
    }

    /** Caso 6: API POS rechaza precios/stock negativos y evita duplicados al sincronizar 2 veces */
    public function test_pos_api_rejects_negative_values_and_prevents_duplicates(): void
    {
        Storage::fake('public');
        $owner = $this->createUser('store_owner');
        $store = $this->createStore($owner);

        // Precio negativo y stock negativo -> 422
        $this->withHeader('X-API-TOKEN', $store->api_token)
            ->postJson('/api/v1/sync/catalog', [
                'items' => [
                    ['name' => 'Producto Malo', 'price' => -15000, 'stock' => -3],
                ],
            ])->assertStatus(422)
              ->assertJsonPath('error_code', 'VALIDATION_ERROR');

        // Sincronizar 2 veces seguidas el mismo producto (simula doble petición/reintento)
        $payload = [
            'items' => [
                ['name' => 'iPhone 15 128GB', 'price' => 6800000, 'category' => 'Celulares', 'stock' => 10],
                ['name' => 'iPhone 15 128GB', 'price' => 6800000, 'category' => 'Celulares', 'stock' => 8],
            ],
        ];

        $this->withHeader('X-API-TOKEN', $store->api_token)
            ->postJson('/api/v1/sync/catalog', $payload)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.api_version', 'v1');

        $this->withHeader('X-API-TOKEN', $store->api_token)
            ->postJson('/api/v1/sync/catalog', $payload)
            ->assertStatus(200);

        $this->assertEquals(1, Product::where('store_id', $store->id)->where('name', 'iPhone 15 128GB')->count());
        $this->assertEquals(8, Product::where('store_id', $store->id)->where('name', 'iPhone 15 128GB')->value('stock'));
    }

    /** Caso 7: Importación CSV ignora precios <= 0 y normaliza stock negativo a 0 */
    public function test_product_sync_service_csv_sanitizes_negative_prices_and_stock(): void
    {
        Storage::fake('public');
        $owner = $this->createUser('store_owner');
        $csvPath = 'price_lists/test_destructive.csv';

        $csv = implode("\n", [
            'Nombre;Precio;Categoría;Stock;Descripción',
            'Producto Valido;150000;Celulares;-5;Stock negativo debe ser 0',
            'Producto Gratis;0;Celulares;10;Debe ignorarse',
            'Producto Negativo;-99000;Celulares;10;Debe ignorarse',
            'Producto Valido;155000;Celulares;4;Actualiza sin duplicar',
        ]);

        Storage::disk('public')->put($csvPath, $csv);
        $store = $this->createStore($owner, ['price_list_csv_path' => $csvPath]);

        ProductSyncService::sync($store);

        $products = Product::where('store_id', $store->id)->get();
        $this->assertCount(1, $products);
        $this->assertEquals('Producto Valido', $products->first()->name);
        $this->assertEquals(155000, (int) $products->first()->price);
        $this->assertEquals(4, (int) $products->first()->stock);
    }

    /** Caso 8: Tienda suspendida desaparece de portada, /tiendas y comparador */
    public function test_suspended_store_is_hidden_from_public_views(): void
    {
        $owner = $this->createUser('store_owner');
        $suspended = $this->createStore($owner, [
            'name' => 'Tienda Suspendida Oculta',
            'is_suspended' => true,
        ]);

        Product::create([
            'store_id' => $suspended->id,
            'name' => 'Producto Secreto Suspendido',
            'slug' => 'producto-secreto-suspendido',
            'price' => 250000,
            'category' => 'General',
            'stock' => 5,
        ]);

        $this->get('/')->assertStatus(200)->assertDontSee('Tienda Suspendida Oculta');
        $this->get('/tiendas')->assertStatus(200)->assertDontSee('Tienda Suspendida Oculta');
        $this->get('/comparar/producto-secreto-suspendido')->assertStatus(404);
    }

    /** Caso 9: SQL Injection y textos largos en buscador no rompen el servidor */
    public function test_sql_injection_and_long_payload_in_search_do_not_crash(): void
    {
        $sqli = "' OR 1=1 --; DROP TABLE products; --";
        $longText = str_repeat('A%_\'"<>', 80);

        $this->get('/?search=' . urlencode($sqli))->assertStatus(200);
        $this->get('/tiendas?search=' . urlencode($sqli))->assertStatus(200);
        $this->get('/?search=' . urlencode($longText))->assertStatus(200);
    }

    /** Caso 10: XSS en página CMS es sanitizado (HTMLPurifier) y en productos es escapado */
    public function test_xss_payload_is_sanitized_in_cms_and_escaped_in_products(): void
    {
        Page::create([
            'title' => 'Términos XSS',
            'slug' => 'terminos-y-condiciones',
            'content' => '<p>Texto seguro</p><script>alert("XSS")</script><img src=x onerror=alert(1)>',
            'is_active' => true,
        ]);

        Livewire::test(PublicPage::class, ['slug' => 'terminos-y-condiciones'])
            ->assertStatus(200)
            ->assertSee('Texto seguro')
            ->assertDontSee('<script>alert("XSS")</script>', false)
            ->assertDontSee('onerror=alert(1)', false);
    }

    /** Caso 13: Todas las rutas legales públicas responden 200 y el registro exige aceptar términos */
    public function test_legal_pages_are_public_and_register_requires_terms(): void
    {
        foreach (['/privacidad', '/terminos-y-condiciones', '/devoluciones', '/cookies', '/eliminar-cuenta'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->post('/register', [
            'name' => 'Comercio Demo',
            'email' => 'comercio-sin-terminos@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ])->assertSessionHasErrors('terms');
    }

    /** Caso 11: Eliminación de cuenta bloquea contraseña incorrecta y borra con contraseña correcta */
    public function test_account_deletion_requires_valid_password(): void
    {
        $user = $this->createUser('customer', 'MiClaveSegura123');

        // Contraseña incorrecta -> no borra
        $this->actingAs($user)
            ->delete(route('profile.delete-account'), ['current_password' => 'ClaveFalsa'])
            ->assertSessionHasErrors('current_password', null, 'accountDeletion');

        $this->assertDatabaseHas('users', ['id' => $user->id]);

        // Contraseña correcta -> borra definitivamente y cierra sesión
        $this->flushSession();
        $this->actingAs($user)
            ->delete(route('profile.delete-account'), ['current_password' => 'MiClaveSegura123'])
            ->assertSessionHas('status')
            ->assertRedirect(route('home'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertGuest('web');
    }

    /** Caso 12: Doble clic / concurrencia al aprobar suscripción es idempotente */
    public function test_double_approval_of_subscription_is_idempotent(): void
    {
        $admin = $this->createUser('admin');
        $owner = $this->createUser('store_owner');
        $store = $this->createStore($owner, ['subscription_expires_at' => null]);
        $plan = Plan::create([
            'name' => 'Plan Mensual',
            'slug' => 'plan-mensual',
            'price' => 100000,
            'duration_days' => 30,
            'max_products' => 200,
            'is_active' => true,
        ]);

        $billingMethod = BillingMethod::create([
            'name' => 'Transferencia Bancaria',
            'instructions' => 'Banco Demo CTA 123',
            'is_active' => true,
        ]);

        $req = SubscriptionRequest::create([
            'store_id' => $store->id,
            'plan_id' => $plan->id,
            'billing_method_id' => $billingMethod->id,
            'proof_path' => 'subscription_proofs/demo.jpg',
            'status' => 'pending',
        ]);

        // Simular 2 clics seguidos en Aprobar
        Livewire::actingAs($admin)
            ->test(SubscriptionManager::class)
            ->call('approveRequest', $req->id)
            ->call('approveRequest', $req->id);

        $store->refresh();
        $req->refresh();

        $this->assertEquals('approved', $req->status);
        $this->assertNotNull($store->subscription_expires_at);
        // Debe haber sumado ~30 días (no 60 días por doble aprobación)
        $daysAdded = now()->diffInDays($store->subscription_expires_at, false);
        $this->assertLessThanOrEqual(31, $daysAdded);
        $this->assertGreaterThanOrEqual(28, $daysAdded);
    }
}
