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
    protected $queryString = ['search' => ['except' => '']];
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
        $this->wishlist = session()->get('wishlist', []);
    }

    public function toggleWishlist($productId)
    {
        if (in_array($productId, $this->wishlist)) {
            $this->wishlist = array_diff($this->wishlist, [$productId]);
        } else {
            $this->wishlist[] = $productId;
        }
        
        session()->put('wishlist', $this->wishlist);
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
            ->map(fn($p) => [
                'id' => $p->id,
                'store_name' => $p->store->name,
                'store_logo' => $p->store->logo ? asset('storage/' . $p->store->logo) : null,
                'store_slug' => $p->store->slug,
                'price' => (float)$p->price,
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
        $slides = CarouselSlide::where('is_active', true)->orderBy('position')->get();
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
                ->get();

            // Group by MASTER PRODUCT ID if available, otherwise by Name Slug
            $grouped = $allResults->groupBy(function($p) {
                return $p->master_product_id ? 'master_' . $p->master_product_id : 'slug_' . \Illuminate\Support\Str::slug($p->name);
            });

            $this->searchResults = $grouped->map(function($group) {
                $mainProduct = $group->first();
                
                // If it's a master product group, use the master info
                $name = $mainProduct->masterProduct ? $mainProduct->masterProduct->name : $mainProduct->name;
                $imageUrl = $mainProduct->masterProduct ? asset('storage/' . $mainProduct->masterProduct->image_path) : $mainProduct->getImageUrl();
                $category = $mainProduct->masterProduct ? $mainProduct->masterProduct->category : $mainProduct->category;

                return [
                    'name' => $name,
                    'count' => $group->count(),
                    'min_price' => (float)$group->min('price'),
                    'category' => $category,
                    'image_url' => $imageUrl,
                    'slug' => $mainProduct->slug,
                    'offers' => $group->take(10)->map(fn($p) => [
                        'id' => $p->id,
                        'store_name' => $p->store->name,
                        'price' => (float)$p->price,
                    ])->toArray(),
                    'id' => $mainProduct->id, 
                ];
            })->take(30)->toArray();
            
            $matchingStoreIds = $allResults->pluck('store_id')->unique()->toArray();

            $query->whereIn('id', $matchingStoreIds);
        }

        // Fetch Latest 30 Products
        $latestQuery = Product::with(['store' => function($q) {
                $q->where('status', 'approved')->where('is_suspended', false)->with('contact');
            }]);

        if ($this->selectedCategory) {
            $latestQuery->where('category', $this->selectedCategory);
        }

        $this->latestProducts = $latestQuery->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->filter(fn($p) => $p->store !== null)
            ->take(30);

        // Fetch active Vertical Sidebar Banner & Square Ad Banners
        $this->sidebarBanner = SidebarBanner::where('is_active', true)
            ->where('type', 'vertical')
            ->inRandomOrder()
            ->first();

        $this->squareBanners = SidebarBanner::where('is_active', true)
            ->where('type', 'square')
            ->orderBy('order_index', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $contactWhatsapp = preg_replace('/[^0-9]/', '', \App\Models\Setting::where('key', 'contact_whatsapp')->value('value') ?? '');

        $featuredStores = (clone $query)->where('is_featured', true)->with(['category', 'zone'])->get();
        $otherStores = (clone $query)->where('is_featured', false)->with(['category', 'zone'])->get();
        
        // Fetch latest 5 registered stores (editorial 5-col grid)
        $latestStores = Store::where('status', 'approved')
            ->where('is_suspended', false)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->with(['category', 'zone'])
            ->get();

        $totalStoresCount = Store::where('status', 'approved')->where('is_suspended', false)->count();
        $totalZonesCount = \App\Models\Zone::where('is_active', true)->count();
        $totalProductsCount = Product::whereHas('store', fn ($q) => $q->where('status', 'approved')->where('is_suspended', false))->count();

        // Fetch Exchange Rates
        $exchangeRates = \App\Models\ExchangeRate::all()->pluck('rate_to_pyg', 'currency_code');

        $categories = Product::distinct('category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category', 'asc')
            ->pluck('category');

        return view('livewire.home', [
            'categories' => $categories,
            'exchangeRates' => $exchangeRates,
            'featuredStores' => $featuredStores,
            'latestStores' => $latestStores,
            'otherStores' => $otherStores,
            'slides' => \App\Models\CarouselSlide::where('is_active', true)->orderBy('position')->get(),
            'matchingProducts' => $this->searchResults,
            'latestProducts' => $this->latestProducts,
            'squareBanners' => $this->squareBanners,
            'contactWhatsapp' => $contactWhatsapp,
            'totalStoresCount' => $totalStoresCount,
            'totalZonesCount' => $totalZonesCount,
            'totalProductsCount' => $totalProductsCount,
        ])->layout('layouts.guest');
    }

    public function selectCategory($cat)
    {
        $this->selectedCategory = ($this->selectedCategory === $cat) ? null : $cat;
    }

    // getMatchingProducts is now replaced by direct DB query above
}
