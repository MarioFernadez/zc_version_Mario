<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductComparison extends Component
{
    public $slug;
    public $product;
    public $offers = [];
    public $wishlist = [];

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->wishlist = session()->get('wishlist', []);
        
        $match = Product::with(['store.contact', 'store.category', 'store.zone', 'masterProduct'])
            ->where('slug', $slug)
            ->whereHas('store', function($q) {
                $q->where('status', 'approved')->where('is_suspended', false);
            })
            ->first();
            
        if (!$match) abort(404);
        
        $this->product = $match;
        
        // Fetch sibling offers with the same name OR same master product for comparison
        $offersQuery = Product::with(['store' => fn($q) => $q->with(['contact', 'zone'])])
            ->whereHas('store', function($q) {
                $q->where('status', 'approved')->where('is_suspended', false);
            });

        if ($match->master_product_id) {
            $offersQuery->where('master_product_id', $match->master_product_id);
        } else {
            $offersQuery->where('slug', $slug);
        }

        $this->offers = $offersQuery->orderBy('price', 'asc')
            ->get()
            ->unique('store_id')
            ->values()
            ->map(fn($p) => [
                'id' => $p->id,
                'store_name' => $p->store->name,
                'store_logo' => $p->store->logo ? asset('storage/' . $p->store->logo) : null,
                'store_slug' => $p->store->slug,
                'store_zone' => $p->store->zone->name ?? 'Encarnación',
                'price' => (int) round((float) $p->price),
                'whatsapp' => preg_replace('/[^0-9]/', '', $p->store->contact->whatsapp ?? ''),
            ])->toArray();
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

    public function render()
    {
        return view('livewire.product-comparison')->layout('layouts.guest');
    }
}
