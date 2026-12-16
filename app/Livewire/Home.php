<?php

namespace App\Livewire;

use App\Models\Store;
use Livewire\Component;

use App\Models\CarouselSlide;
use App\Models\Product;
use App\Models\SidebarBanner;

class Home extends Component
{
    public $search = '';
    public $sortBy = 'price_asc';
    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'price_asc'],
    ];
    public $searchResults = [];

    public $latestProducts = [];
    public $sidebarBanner;
    public $squareBanners = [];
    public $showModal = false;
    public $selectedProductData = null;
    public $selectedCategory = null;
    public $wishlist = [];

    public function mount()
    {
        $this->wishlist = \App\Services\WishlistService::getIds();
    }

    public function toggleWishlist($productId)
    {
        $this->wishlist = \App\Services\WishlistService::toggle((int) $productId);
        $this->dispatch('wishlistUpdated');
    }

    public function isInWishlist($productId)
    {
        return in_array($productId, $this->wishlist);
    }

    public function openProduct($id)
    {
        $product = Product::with(['store.contact', 'masterProduct'])->find($id);
        if (!$product) return;

        // Fetch all images for this product
        $images = \App\Models\ProductImage::where('store_id', $product->store_id)
            ->where('product_name', $product->name)
            ->get()
            ->map(fn($img) => asset('storage/' . $img->image_path))
            ->toArray();

        // If it's a normalized product, add the official image to the gallery
        if ($product->masterProduct && $product->masterProduct->image_path) {
            array_unshift($images, asset('storage/' . $product->masterProduct->image_path));
        }

        // If no specifically uploaded images, try the one from getImageUrl logic
        if (empty($images)) {
             $url = $product->getImageUrl();
             if ($url) $images = [$url];
        }

        // Fetch sibling offers with the same name OR same master product for comparison
        $offersQuery = Product::with('store.contact')
            ->whereHas('store', function($q) {
                $q->where('status', 'approved')->where('is_suspended', false);
            });

        if ($product->master_product_id) {
            $offersQuery->where('master_product_id', $product->master_product_id);
        } else {
            $offersQuery->where('name', $product->name);
        }

        $offers = $offersQuery->orderBy('price', 'asc')
            ->get()
            ->unique('store_id')
            ->values()
            ->map(fn($p) => [
                'id' => $p->id,
                'store_name' => $p->store->name,
                'store_logo' => $p->store->logo ? asset('storage/' . $p->store->logo) : null,
                'store_slug' => $p->store->slug,
                'price' => (int) round((float) $p->price),
                'whatsapp' => preg_replace('/[^0-9]/', '', $p->store->contact->whatsapp ?? ''),
            ])->toArray();

        $this->selectedProductData = [
            'id' => $product->id,
            'name' => $product->masterProduct ? $product->masterProduct->name : $product->name,
            'price' => (float)$product->price,
            'description' => $product->masterProduct ? $product->masterProduct->description : $product->description,
            'category' => $product->masterProduct ? $product->masterProduct->category : $product->category,
            'store_name' => $product->store->name,
            'store_slug' => $product->store->slug,
            'whatsapp' => preg_replace('/[^0-9]/', '', $product->store->contact->whatsapp ?? ''),
            'images' => array_unique($images),
            'offers' => $offers, // The key comparison data
            'offers_count' => count($offers),
        ];
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedProductData = null;
    }

    public function render()
    {
        $slides = \Illuminate\Support\Facades\Cache::remember('home_active_slides', now()->addMinutes(5), function () {
            return CarouselSlide::where('is_active', true)->orderBy('position')->get();
        });
        $query = Store::where('status', 'approved')
            ->where('is_suspended', false);

        $this->searchResults = [];

        if ($this->search) {
            $searchTerm = '%' . trim($this->search) . '%';
            
            // Compatible con PostgreSQL (ilike) y MySQL (like)
            $likeOp = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $resultsQuery = Product::where(function($q) use ($searchTerm, $likeOp) {
                    $q->where('name', $likeOp, $searchTerm)
                      ->orWhere('category', $likeOp, $searchTerm);
                })
                ->whereHas('store', function($q) {
                    $q->where('status', 'approved')->where('is_suspended', false);
                });

            if ($this->selectedCategory) {
                $resultsQuery->where('category', $this->selectedCategory);
            }

            $allResults = $resultsQuery->with(['store' => fn($q) => $q->select('id', 'name', 'slug', 'logo')->with('contact:id,store_id,whatsapp'), 'masterProduct'])
                ->orderBy('price', 'asc')
                ->limit(150)
                ->get();

            // Pre-cargar imágenes en 1 sola consulta (elimina N+1 de getImageUrl())
            $searchProductNames = $allResults->pluck('name')->unique()->values();
            $searchStoreIds = $allResults->pluck('store_id')->unique()->values();
            $prefetchedImages = \App\Models\ProductImage::whereIn('store_id', $searchStoreIds)
                ->whereIn('product_name', $searchProductNames)
                ->get()
                ->groupBy(fn($img) => $img->store_id . '|' . $img->product_name);

            // Group by MASTER PRODUCT ID if available, otherwise by Name Slug
            $grouped = $allResults->groupBy(function($p) {
                return $p->master_product_id ? 'master_' . $p->master_product_id : 'slug_' . \Illuminate\Support\Str::slug($p->name);
            });

            $mappedResults = $grouped->take(30)->map(function($group) use ($prefetchedImages) {
                $mainProduct = $group->first();
                
                // If it's a master product group, use the master info
                $name = $mainProduct->masterProduct ? $mainProduct->masterProduct->name : $mainProduct->name;
                $fallbackImg = $prefetchedImages->get($mainProduct->store_id . '|' . $mainProduct->name)?->first();
                $imageUrl = ($mainProduct->masterProduct && $mainProduct->masterProduct->image_path)
                    ? asset('storage/' . $mainProduct->masterProduct->image_path)
                    : ($fallbackImg ? asset('storage/' . $fallbackImg->image_path) : null);
                $category = $mainProduct->masterProduct ? $mainProduct->masterProduct->category : $mainProduct->category;

                return [
                    'name' => $name,
                    'count' => $group->unique('store_id')->count(),
                    'min_price' => (int) round((float) $group->min('price')),
                    'category' => $category,
                    'image_url' => $imageUrl,
                    'slug' => $mainProduct->slug,
                    'offers' => $group->unique('store_id')->take(10)->map(fn($p) => [
                        'id' => $p->id,
                        'store_name' => $p->store->name,
                        'price' => (int) round((float) $p->price),
                    ])->values()->toArray(),
                    'id' => $mainProduct->id, 
                ];
            });

            $this->searchResults = match ($this->sortBy) {
                'price_desc' => $mappedResults->sortByDesc('min_price')->values()->toArray(),
                'offers_desc' => $mappedResults->sortByDesc('count')->values()->toArray(),
                default => $mappedResults->sortBy('min_price')->values()->toArray(),
            };
            
            $matchingStoreIds = $allResults->pluck('store_id')->unique()->toArray();

            $query->whereIn('id', $matchingStoreIds);
        }

        // Fetch Latest 30 Products directamente en SQL con LIMIT 30 (evita cargar toda la tabla en RAM)
        $this->latestProducts = Product::with(['store.contact', 'masterProduct'])
            ->whereHas('store', function($q) {
                $q->where('status', 'approved')->where('is_suspended', false);
            })
            ->when($this->selectedCategory, fn($q) => $q->where('category', $this->selectedCategory))
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get();

        // Fetch active Vertical Sidebar Banner & Square Ad Banners
        $this->sidebarBanner = SidebarBanner::where('is_active', true)
            ->where('type', 'vertical')
            ->inRandomOrder()
            ->first();

        $this->squareBanners = \Illuminate\Support\Facades\Cache::remember('home_square_banners', now()->addMinutes(5), function () {
            return SidebarBanner::where('is_active', true)
                ->where('type', 'square')
                ->orderBy('order_index', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        });

        $contactWhatsapp = \Illuminate\Support\Facades\Cache::remember('home_contact_whatsapp', now()->addMinutes(10), function () {
            return preg_replace('/[^0-9]/', '', \App\Models\Setting::where('key', 'contact_whatsapp')->value('value') ?? '');
        });

        $featuredStores = (clone $query)->where('is_featured', true)->with(['category', 'zone'])->limit(24)->get();
        $otherStores = (clone $query)->where('is_featured', false)->with(['category', 'zone'])->limit(24)->get();
        
        // Fetch latest 5 registered stores (editorial 5-col grid)
        $latestStores = Store::where('status', 'approved')
            ->where('is_suspended', false)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->with(['category', 'zone'])
            ->get();

        $stats = \Illuminate\Support\Facades\Cache::remember('home_global_stats', now()->addMinutes(5), function () {
            return [
                'stores' => Store::where('status', 'approved')->where('is_suspended', false)->count(),
                'zones' => \App\Models\Zone::where('is_active', true)->count(),
                'products' => Product::whereHas('store', fn ($q) => $q->where('status', 'approved')->where('is_suspended', false))->count(),
            ];
        });

        $exchangeRates = \Illuminate\Support\Facades\Cache::remember('home_exchange_rates', now()->addMinutes(10), function () {
            return \App\Models\ExchangeRate::all()->pluck('rate_to_pyg', 'currency_code');
        });

        $categories = \Illuminate\Support\Facades\Cache::remember('home_product_categories', now()->addMinutes(10), function () {
            return Product::whereHas('store', fn ($q) => $q->where('status', 'approved')->where('is_suspended', false))
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->selectRaw('category, COUNT(*) as total')
                ->groupBy('category')
                ->orderByDesc('total')
                ->limit(12)
                ->pluck('category');
        });

        return view('livewire.home', [
            'categories' => $categories,
            'exchangeRates' => $exchangeRates,
            'featuredStores' => $featuredStores,
            'latestStores' => $latestStores,
            'otherStores' => $otherStores,
            'slides' => $slides,
            'matchingProducts' => $this->searchResults,
            'latestProducts' => $this->latestProducts,
            'squareBanners' => $this->squareBanners,
            'contactWhatsapp' => $contactWhatsapp,
            'totalStoresCount' => $stats['stores'],
            'totalZonesCount' => $stats['zones'],
            'totalProductsCount' => $stats['products'],
        ])->layout('layouts.guest');
    }

    public function selectCategory($cat)
    {
        $this->selectedCategory = ($this->selectedCategory === $cat) ? null : $cat;
    }

    // getMatchingProducts is now replaced by direct DB query above
}
