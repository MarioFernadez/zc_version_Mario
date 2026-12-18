<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Livewire\StoreManager\StoreList;
use App\Livewire\StoreManager\StoreEditor;
use App\Livewire\PublicStoreView;

use App\Livewire\Home;

Route::get('/', Home::class)->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    // Eliminación de cuenta disponible incluso si el usuario aún no verificó su correo (requisito Google Play)
    Route::delete('/perfil/eliminar-cuenta', [\App\Http\Controllers\AccountDeletionController::class, 'destroy'])
        ->name('profile.delete-account');

    // Comprobantes privados de suscripción (solo admin o dueño de la tienda)
    Route::get('/subscription-requests/{subscriptionRequest}/proof', [\App\Http\Controllers\SubscriptionProofController::class, 'show'])
        ->name('subscription-requests.proof');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/store-management', StoreList::class)->name('stores.index');
    Route::get('/store-management/create', StoreEditor::class)->name('stores.create');
    Route::get('/store-management/{store}', StoreEditor::class)->name('stores.edit');
    Route::get('/store-management/{store}/subscription', \App\Livewire\StoreManager\SubscriptionSettings::class)->name('stores.subscription');

    // Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/users', \App\Livewire\Admin\UserManager::class)->name('admin.users');
        Route::get('/admin/subscriptions', \App\Livewire\Admin\SubscriptionManager::class)->name('admin.subscriptions');
        Route::get('/admin/plans', \App\Livewire\Admin\PlanManager::class)->name('admin.plans');
        Route::get('/admin/billing', \App\Livewire\Admin\BillingMethodManager::class)->name('admin.billing');
        Route::get('/admin/settings', \App\Livewire\Admin\SettingsManager::class)->name('admin.settings');
        Route::get('/admin/stores', \App\Livewire\Admin\StoreManager::class)->name('admin.stores');
        Route::get('/admin/carousel', \App\Livewire\Admin\CarouselManager::class)->name('admin.carousel');
        Route::get('/admin/sidebar-banners', \App\Livewire\Admin\SidebarBannerManager::class)->name('admin.sidebar_banners');
        Route::get('/admin/pages', \App\Livewire\Admin\PageManager::class)->name('admin.pages');
        Route::get('/admin/menus', \App\Livewire\Admin\MenuManager::class)->name('admin.menus');
        Route::post('/admin/upload', [\App\Http\Controllers\Admin\UploadController::class, 'store'])->name('admin.upload');
        Route::get('/admin/categories', \App\Livewire\Admin\CategoryManager::class)->name('admin.categories');
        Route::get('/admin/catalog', \App\Livewire\Admin\MasterProductManager::class)->name('admin.master_products');
        Route::get('/admin/zones', \App\Livewire\Admin\ZoneManager::class)->name('admin.zones');
        Route::get('/admin/exchange-rates', \App\Livewire\Admin\ExchangeRateManager::class)->name('admin.exchange_rates');
    });
});

Route::get('/quienes-somos', \App\Livewire\AboutUs::class)->name('about');
Route::get('/favoritos', \App\Livewire\WishlistPage::class)->name('wishlist');
Route::get('/tiendas', \App\Livewire\PublicStoreList::class)->name('stores.public_list');

Route::get('/tienda/{slug}', PublicStoreView::class)->name('stores.public');
Route::get('/comparar/{slug}', \App\Livewire\ProductComparison::class)->name('product.compare');
Route::redirect('/politica-de-privacidad', '/privacidad', 301)->name('privacy');
Route::get('/privacidad', [\App\Http\Controllers\LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/eliminar-cuenta', [\App\Http\Controllers\LegalController::class, 'accountDeletion'])->name('legal.account-deletion');
Route::get('/terminos-y-condiciones', [\App\Http\Controllers\LegalController::class, 'terms'])->name('terms');
Route::get('/devoluciones', [\App\Http\Controllers\LegalController::class, 'refunds'])->name('legal.refunds');
Route::get('/cookies', [\App\Http\Controllers\LegalController::class, 'cookies'])->name('legal.cookies');
Route::get('/descargar-app', [\App\Http\Controllers\AppDownloadController::class, 'index'])->name('app.download');
Route::get('/descargar-app/apk', [\App\Http\Controllers\AppDownloadController::class, 'download'])->name('app.download.apk');
Route::get('/preguntas-frecuentes', \App\Livewire\Faq::class)->name('faq');
