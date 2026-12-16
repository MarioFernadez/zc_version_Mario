<?php

namespace App\Livewire\StoreManager;

use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\StoreContact;
use App\Models\PaymentMethod;
use App\Models\ShippingDestination;
use App\Services\ProductSyncService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StoreEditor extends Component
{
    use WithFileUploads;

    public $store;
    public $isEditing = false;
    public $activeSection = 'info';

    public function hydrate()
    {
        foreach ($this->items as &$item) {
            if (!isset($item['image_url'])) {
                $item['image_url'] = null;
            }
        }
    }

    // Form fields
    public $name, $slug, $description, $category_id, $zone_id, $logo, $cover_image;
    public $address, $latitude, $longitude, $google_maps_url, $hours_text;
    public $contact_number, $contact_email, $website, $instagram, $facebook, $tiktok, $whatsapp;
    public $sync_mode, $api_token;

    public function updatedLogo() { $this->validateOnly('logo'); }
    public function updatedCoverImage() { $this->validateOnly('cover_image'); }
    
    public $items = [];
    public $tempImages = [];
    public $importFile;
    public $headers = ['Nombre', 'Precio', 'Categoría', 'Stock', 'Descripción'];

    // Stats
    public $visitCount = 0;
    public $contactCount = 0;
    public $popularProducts = [];

    // Modal state
    public $showProductModal = false;
    public $editingProductIndex = null;
    public $newProduct = [
        'name' => '',
        'price' => '',
        'category' => '',
        'stock' => 0,
        'description' => '',
        'image_urls' => [], // Changed to array
    ];
    public $modalImages = []; // Changed to array for multiple uploads

    public $selectedPaymentMethods = [];
    public $selectedShippingDestinations = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:stores,slug,' . ($this->store->id ?? 'NULL'),
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:1024',
            'cover_image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:store_categories,id',
            'zone_id' => 'required|exists:zones,id',
            'address' => 'nullable|string',
            'contact_number' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'whatsapp' => 'nullable|string',
            'website' => 'nullable|url',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'tiktok' => 'nullable|string',
            'google_maps_url' => 'nullable|string',
            'hours_text' => 'nullable|string',
            'sync_mode' => 'required|in:manual,api',
        ];
    }


    protected $messages = [
        'category_id.required' => 'Debes seleccionar una categoría.',
        'zone_id.required' => 'Debes seleccionar una zona.',
        'name.required' => 'El nombre de la tienda es obligatorio.',
        'logo.image' => 'El logo debe ser una imagen.',
        'logo.max' => 'El logo no puede pesar más de 1MB.',
        'cover_image.max' => 'La portada no puede pesar más de 2MB.',
        'website.url' => 'El sitio web debe ser una dirección URL válida (ej: https://tienda.com).',
    ];

    public function mount(Store $store = null)
    {
        if ($store && $store->exists) {
            // Authorization Check
            if ($store->owner_id !== Auth::id() && Auth::user()->role !== 'admin') {
                abort(403, 'No tienes permiso para editar esta tienda.');
            }

            $this->store = $store;
            $this->isEditing = true;
            $this->name = $store->name;
            $this->slug = $store->slug;
            $this->description = $store->description;
            $this->category_id = $store->category_id;
            $this->zone_id = $store->zone_id;
            
            $location = $store->location;
            if ($location) {
                $this->address = $location->address;
                $this->latitude = $location->latitude;
                $this->longitude = $location->longitude;
                $this->google_maps_url = $location->google_maps_url;
                $this->hours_text = $location->hours_text;
            }

            $contact = $store->contact;
            if ($contact) {
                $this->contact_number = $contact->contact_number;
                $this->contact_email = $contact->contact_email;
                $this->website = $contact->website;
                $this->instagram = $contact->instagram;
                $this->facebook = $contact->facebook;
                $this->tiktok = $contact->tiktok;
                $this->whatsapp = $contact->whatsapp;
            }

            $this->selectedPaymentMethods = $store->paymentMethods->pluck('id')->toArray();
            $this->selectedShippingDestinations = $store->shippingDestinations->pluck('id')->toArray();

            $this->sync_mode = $store->sync_mode ?? 'manual';
            $this->api_token = $store->api_token;

            $this->loadPriceList();
            $this->loadStats();
        } else {
            $this->store = new Store();
            $this->sync_mode = 'manual';
            $this->api_token = null;
            
            // Assign first available plan as default instead of null
            $defaultPlan = \App\Models\Plan::where('is_active', true)->orderBy('price', 'asc')->first();
            $this->store->plan_id = $defaultPlan ? $defaultPlan->id : null;
        }
    }

    public function updatedName($value)
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $logoPath = $this->store->logo;
            if ($this->logo) {
                $logoPath = $this->logo->store('logos', 'public');
            }

            $coverPath = $this->store->cover_image;
            if ($this->cover_image) {
                $coverPath = $this->cover_image->store('covers', 'public');
            }

            // Save Price List
            $oldFilename = $this->store->price_list_csv_path;
            $filename = $oldFilename;

            // Always update CSV if in manual mode to reflect deletions (even if empty)
            if ($this->sync_mode === 'manual') {
                $filename = 'price_lists/' . ($this->store->id ?: 'new') . '_' . time() . '.csv';
                $handle = fopen('php://temp', 'r+');
                fputcsv($handle, $this->headers, ';');
                
                if (!empty($this->items)) {
                    foreach ($this->items as $item) {
                        fputcsv($handle, [
                            $item['name'] ?? '', 
                            $item['price'] ?? 0, 
                            $item['category'] ?? '', 
                            $item['stock'] ?? 0,
                            $item['description'] ?? ''
                        ], ';');
                    }
                }
                
                rewind($handle);
                $csvContent = stream_get_contents($handle);
                fclose($handle);
                Storage::disk('public')->put($filename, $csvContent);
            }

            $storeData = [
                'name' => $this->name,
                'slug' => $this->slug,
                'description' => $this->description,
                'category_id' => $this->category_id,
                'zone_id' => $this->zone_id,
                'logo' => $logoPath,
                'cover_image' => $coverPath,
                'price_list_csv_path' => $filename,
                'api_token' => $this->api_token,
                'sync_mode' => $this->sync_mode,
                'owner_id' => $this->isEditing ? $this->store->owner_id : Auth::id(),
                'plan_id' => $this->store->plan_id,
            ];

            if ($this->isEditing) {
                $this->store->update($storeData);
            } else {
                $this->store = Store::create($storeData);
            }


            // Correctly update or create location
            $this->store->location()->updateOrCreate(
                ['store_id' => $this->store->id],
                [
                    'address' => $this->address,
                    'latitude' => $this->latitude,
                    'longitude' => $this->longitude,
                    'google_maps_url' => $this->google_maps_url,
                    'hours_text' => $this->hours_text,
                ]
            );

            // Correctly update or create contact
            $this->store->contact()->updateOrCreate(
                ['store_id' => $this->store->id],
                [
                    'contact_number' => $this->contact_number,
                    'contact_email' => $this->contact_email,
                    'website' => $this->website,
                    'instagram' => $this->instagram,
                    'facebook' => $this->facebook,
                    'tiktok' => $this->tiktok,
                    'whatsapp' => $this->whatsapp,
                ]
            );

            $this->store->paymentMethods()->sync($this->selectedPaymentMethods);
            $this->store->shippingDestinations()->sync($this->selectedShippingDestinations);
        });

        // Delete old file only after successful transaction
        if ($this->sync_mode === 'manual' && isset($oldFilename) && isset($filename)) {
            if ($oldFilename && $oldFilename !== $filename && Storage::disk('public')->exists($oldFilename)) {
                Storage::disk('public')->delete($oldFilename);
            }
        }

        // Sync products table (for home page/search) if in manual mode
        if ($this->sync_mode === 'manual') {
            ProductSyncService::sync($this->store);
        }

        session()->flash('message', 'Tienda guardada con éxito.');
        
        if (!$this->isEditing) {
            return redirect()->route('stores.edit', $this->store->id);
        }
    }

    // Logic for Price List
    public function loadPriceList()
    {
        $this->items = [];

        // Pre-fetch images and group them
        $imagesGroups = [];
        if ($this->isEditing && $this->store->id) {
            $imagesGroups = \App\Models\ProductImage::where('store_id', $this->store->id)
                ->get()
                ->groupBy('product_name')
                ->map(function($items) {
                    return $items->map(fn($i) => asset('storage/' . $i->image_path))->toArray();
                })
                ->toArray();
        }

        if ($this->store->price_list_csv_path && Storage::disk('public')->exists($this->store->price_list_csv_path)) {
            $content = Storage::disk('public')->get($this->store->price_list_csv_path);
            $lines = explode("\n", str_replace("\r", "", $content));
            $headerProcessed = false;

            foreach ($lines as $line) {
                if (empty(trim($line))) continue;
                $cols = str_getcsv($line, ";");
                if (count($cols) < 2) $cols = str_getcsv($line, ",");
                if (!$headerProcessed) { $headerProcessed = true; continue; }
                
                $cols = array_pad($cols, 5, '');
                
                $name = trim($cols[0] ?? '');
                $this->items[] = [
                    'name' => $name,
                    'price' => $cols[1] ?? '',
                    'category' => $cols[2] ?? '',
                    'stock' => $cols[3] ?? 0,
                    'description' => $cols[4] ?? '',
                    'image_urls' => $imagesGroups[$name] ?? [],
                ];
            }
            return;
        }

        // Fallback: cargar productos existentes directamente desde la tabla products si no hay CSV aún
        if ($this->isEditing && $this->store->id) {
            $dbProducts = \App\Models\Product::where('store_id', $this->store->id)
                ->orderBy('id', 'asc')
                ->get();

            foreach ($dbProducts as $p) {
                $this->items[] = [
                    'name' => $p->name,
                    'price' => (int) round((float) $p->price),
                    'category' => $p->category ?? '',
                    'stock' => (int) ($p->stock ?? 0),
                    'description' => $p->description ?? '',
                    'image_urls' => $imagesGroups[$p->name] ?? [],
                ];
            }
        }
    }

    public function getProductImageUrl($name)
    {
        if (!$this->isEditing || empty($this->store->id) || empty($name)) return null;
        
        try {
            $img = \App\Models\ProductImage::where('store_id', $this->store->id)
                ->where('product_name', $name)
                ->first();
            return $img ? asset('storage/' . $img->image_path) : null;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching product image: ' . $e->getMessage());
            return null;
        }
    }

    public function addItem()
    {
        if ($this->sync_mode === 'api') {
            session()->flash('message', 'La gestión manual está desactivada en modo automático (POS).');
            return;
        }

        // Check plan limits
        $limit = $this->store->plan->product_limit ?? 30;
        if ($limit > 0 && count($this->items) >= $limit) {
            session()->flash('message', "Has alcanzado el límite de productos de tu plan ({$limit}). Mejora tu plan para agregar más.");
            return;
        }

        $this->resetModal();
        $this->showProductModal = true;
    }

    public function editProduct($index)
    {
        if ($this->sync_mode === 'api') {
            session()->flash('message', 'La edición manual está desactivada en modo automático (POS).');
            return;
        }
        $this->editingProductIndex = $index;
        $this->newProduct = $this->items[$index];
        $this->showProductModal = true;
    }

    public function resetModal()
    {
        $this->newProduct = [
            'name' => '',
            'price' => '',
            'category' => '',
            'stock' => 0,
            'description' => '',
            'image_urls' => [],
        ];
        $this->modalImages = [];
        $this->editingProductIndex = null;
        $this->showProductModal = false;
    }

    public function saveProduct()
    {
        if ($this->sync_mode === 'api') return;

        // Check plan limits only for new products
        if ($this->editingProductIndex === null) {
            $limit = $this->store->plan->product_limit ?? 30;
            if ($limit > 0 && count($this->items) >= $limit) {
                session()->flash('message', "No puedes agregar más productos. Límite de plan alcanzado ({$limit}).");
                $this->showProductModal = false;
                return;
            }
        }

        // Normalizar precio en Guaraníes eliminando puntos de miles si llegan formateados
        if (isset($this->newProduct['price'])) {
            $cleanPrice = preg_replace('/\D/', '', (string) $this->newProduct['price']);
            $this->newProduct['price'] = $cleanPrice !== '' ? (int) $cleanPrice : '';
        }

        $this->validate([
            'newProduct.name' => 'required|string|max:255',
            'newProduct.price' => 'required|numeric|min:1',
            'modalImages.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'newProduct.name.required' => 'El nombre del producto es obligatorio.',
            'newProduct.price.required' => 'El precio en Guaraníes es obligatorio.',
            'newProduct.price.min' => 'El precio debe ser mayor a 0.',
            'modalImages.*.image' => 'El archivo seleccionado debe ser una imagen válida.',
            'modalImages.*.mimes' => 'Formatos permitidos: JPG, PNG o WEBP.',
            'modalImages.*.max' => 'La imagen no puede superar los 4 MB.',
        ]);

        if (!empty($this->modalImages)) {
            $limit = $this->store->plan->images_per_product ?? $this->store->plan->product_image_limit ?? 1;
            $uploadedFiles = array_values(array_filter($this->modalImages, fn($f) => is_object($f) && method_exists($f, 'store')));

            foreach (array_slice($uploadedFiles, 0, $limit) as $file) {
                $path = $file->store('products', 'public');
                $this->newProduct['image_urls'][] = asset('storage/' . $path);

                if ($this->isEditing) {
                    \App\Models\ProductImage::updateOrCreate(
                        ['store_id' => $this->store->id, 'product_name' => trim($this->newProduct['name'])],
                        ['image_path' => $path]
                    );
                }
            }
        }

        $this->newProduct['name'] = trim((string) ($this->newProduct['name'] ?? ''));
        $rawCategory = trim((string) ($this->newProduct['category'] ?? ''));
        $this->newProduct['category'] = $rawCategory !== '' ? \Illuminate\Support\Str::ucfirst($rawCategory) : 'General';

        if ($this->editingProductIndex !== null) {
            $this->items[$this->editingProductIndex] = $this->newProduct;
        } else {
            $this->items[] = $this->newProduct;
        }

        $this->persistPriceListNow();

        $this->resetModal();
        session()->flash('message', 'Producto guardado automáticamente.');
    }

    public function removeItem($index)
    {
        if ($this->sync_mode === 'api') {
            session()->flash('message', 'No se pueden eliminar productos en modo automático (POS).');
            return;
        }
        unset($this->items[$index]);
        $this->items = array_values($this->items);

        $this->persistPriceListNow();
        session()->flash('message', 'Producto eliminado.');
    }

    /**
     * Persiste inmediatamente la lista de productos (CSV + tabla products + limpia cachés)
     * para que el usuario no tenga que presionar el botón "Guardar" general tras cada cambio.
     */
    private function persistPriceListNow(): void
    {
        if (! $this->isEditing || ! $this->store || ! $this->store->exists || $this->sync_mode !== 'manual') {
            return;
        }

        $oldFilename = $this->store->price_list_csv_path;
        $filename = 'price_lists/' . $this->store->id . '_' . time() . '.csv';

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $this->headers, ';');
        foreach ($this->items as $item) {
            fputcsv($handle, [
                $item['name'] ?? '',
                (int) preg_replace('/\D/', '', (string) ($item['price'] ?? 0)),
                $item['category'] ?? 'General',
                max(0, (int) ($item['stock'] ?? 0)),
                $item['description'] ?? '',
            ], ';');
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        Storage::disk('public')->put($filename, $csvContent);
        $this->store->update(['price_list_csv_path' => $filename]);

        if ($oldFilename && $oldFilename !== $filename && Storage::disk('public')->exists($oldFilename)) {
            Storage::disk('public')->delete($oldFilename);
        }

        if (empty($this->items)) {
            \App\Models\Product::where('store_id', $this->store->id)->delete();
        } else {
            ProductSyncService::sync($this->store);
        }

        \Illuminate\Support\Facades\Cache::forget('home_product_categories');
        \Illuminate\Support\Facades\Cache::forget('home_global_stats');
    }

    public function uploadImage($index)
    {
        // Normalizar precio en Guaraníes eliminando puntos de miles si llegan formateados
        if (isset($this->newProduct['price'])) {
            $cleanPrice = preg_replace('/\D/', '', (string) $this->newProduct['price']);
            $this->newProduct['price'] = $cleanPrice !== '' ? (int) $cleanPrice : '';
        }

        $this->validate(["tempImages.{$index}" => 'image|max:1024']);
        $item = $this->items[$index];
        if (empty($item['name'])) {
            $this->addError("tempImages.{$index}", "Ingresa un nombre primero.");
            return;
        }

        $path = $this->tempImages[$index]->store('products', 'public');
        if ($this->isEditing) {
            \App\Models\ProductImage::updateOrCreate(
                ['store_id' => $this->store->id, 'product_name' => $item['name']],
                ['image_path' => $path]
            );
        }

        $this->items[$index]['image_url'] = asset('storage/' . $path);
        unset($this->tempImages[$index]);
    }

    public function removeModalImage($index)
    {
        unset($this->modalImages[$index]);
    }

    public function removeImageByIndex($index)
    {
        $imageUrl = $this->newProduct['image_urls'][$index] ?? null;
        if (!$imageUrl) return;

        if ($this->isEditing && !empty($this->newProduct['name'])) {
            // Find specific image by path
            $relativePath = str_replace(asset('storage/'), '', $imageUrl);
            $img = \App\Models\ProductImage::where('store_id', $this->store->id)
                ->where('product_name', $this->newProduct['name'])
                ->where('image_path', $relativePath)
                ->first();

            if ($img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
        }

        unset($this->newProduct['image_urls'][$index]);
        $this->newProduct['image_urls'] = array_values($this->newProduct['image_urls']);
    }

    public function removeImage($index)
    {
        $item = $this->items[$index];
        if (!$this->isEditing || empty($item['name'])) return;

        $imgs = \App\Models\ProductImage::where('store_id', $this->store->id)
            ->where('product_name', $item['name'])
            ->get();

        foreach ($imgs as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }
        $this->items[$index]['image_urls'] = [];
    }

    public function generateToken()
    {
        $this->api_token = Str::random(60);
    }

    public function downloadTemplate()
    {
        $headers = $this->headers;
        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nombre', 'Precio', 'Categoria', 'Stock'], ';');
            fputcsv($file, ['Producto Ejemplo', '50000', 'Bebidas', '100'], ';');
            fclose($file);
        };

        return response()->streamDownload($callback, 'plantilla_productos.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function updatedImportFile()
    {
        if ($this->sync_mode === 'api') {
            $this->importFile = null;
            session()->flash('message', 'La importación externa está desactivada en modo automático (POS).');
            return;
        }

        // Normalizar precio en Guaraníes eliminando puntos de miles si llegan formateados
        if (isset($this->newProduct['price'])) {
            $cleanPrice = preg_replace('/\D/', '', (string) $this->newProduct['price']);
            $this->newProduct['price'] = $cleanPrice !== '' ? (int) $cleanPrice : '';
        }

        $this->validate([
            'importFile' => 'required|mimes:csv,txt|max:2048',
        ]);

        $path = $this->importFile->getRealPath();
        $content = file_get_contents($path);
        
        $limit = $this->store->plan->product_limit ?? 30;
        $currentCount = count($this->items);

        $lines = explode("\n", str_replace("\r", "", $content));
        $newItems = [];
        $headerProcessed = false;

        // Pre-fetch images to avoid N+1 queries
        $images = [];
        if ($this->isEditing && $this->store->id) {
            $images = \App\Models\ProductImage::where('store_id', $this->store->id)
                ->pluck('image_path', 'product_name')
                ->toArray();
        }

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;

            // Check if adding this one exceeds limit
            if ($limit > 0 && ($currentCount + count($newItems)) >= $limit) {
                session()->flash('message', "Límite de plan alcanzado ({$limit}). Solo se importaron algunos productos.");
                break;
            }

            $cols = str_getcsv($line, ";");
            if (count($cols) < 2) $cols = str_getcsv($line, ",");
            if (!$headerProcessed) { $headerProcessed = true; continue; }
            
            $cols = array_pad($cols, 5, '');
            
            $name = trim($cols[0]);
            if (empty($name)) continue;

            $newItems[] = [
                'name' => $name,
                'price' => trim($cols[1] ?: '0'),
                'category' => trim($cols[2] ?: ''),
                'stock' => trim($cols[3] ?: '0'),
                'description' => trim($cols[4] ?: ''),
                'image_url' => isset($images[$name]) ? asset('storage/' . $images[$name]) : null,
            ];
        }

        if (!empty($newItems)) {
            $this->items = array_merge($this->items, $newItems);
            $this->persistPriceListNow();
            session()->flash('message', count($newItems) . ' productos importados y guardados automáticamente.');
        }

        $this->importFile = null;
    }

    public function loadStats()
    {
        if (!$this->isEditing || !$this->store->plan?->has_analytics) return;

        $this->visitCount = \App\Models\StoreAnalytics::where('store_id', $this->store->id)
            ->where('event_type', 'visit')
            ->count();

        $this->contactCount = \App\Models\StoreAnalytics::where('store_id', $this->store->id)
            ->where('event_type', 'whatsapp_click')
            ->count();

        $this->popularProducts = \App\Models\StoreAnalytics::where('store_id', $this->store->id)
            ->where('event_type', 'whatsapp_click')
            ->whereNotNull('product_name')
            ->select('product_name', \DB::raw('count(*) as total'))
            ->groupBy('product_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->toArray();
    }
    public function render()
    {
        $productCategories = \App\Models\Product::distinct('category')

            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category', 'asc')
            ->pluck('category')
            ->toArray();

        if (empty($productCategories)) {
            $productCategories = ['CELULARES', 'NOTEBOOKS', 'AUDIO', 'TELEVISORES', 'CONSOLAS', 'AURICULARES', 'BELLEZA'];
        }

        return view('livewire.store-manager.store-editor', [
            'paymentMethods' => PaymentMethod::where('is_active', true)->get(),
            'shippingDestinations' => ShippingDestination::where('is_active', true)->get(),
            'categories' => \App\Models\StoreCategory::where('is_active', true)->orderBy('name')->get(),
            'productCategories' => $productCategories,
            'zones' => \App\Models\Zone::where('is_active', true)->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
