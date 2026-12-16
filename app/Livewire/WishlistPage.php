<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\Title;

class WishlistPage extends Component
{
    public $wishlist = [];
    public $products = [];
    public $showModal = false;
    public $selectedProductData = null;

    public function mount()
    {
        $this->loadWishlist();
    }

    public function loadWishlist()
    {
        $this->wishlist = \App\Services\WishlistService::getIds();
        
        if (empty($this->wishlist)) {
            $this->products = [];
            return;
        }

        $this->products = Product::with(['store.contact'])
            ->whereIn('id', $this->wishlist)
            ->get();
    }

    public function toggleWishlist($productId)
    {
        $this->wishlist = \App\Services\WishlistService::toggle((int) $productId);
        $this->loadWishlist();
        $this->dispatch('wishlistUpdated');
    }

    public function openProduct($id)
    {
        $product = Product::with('store.contact')->find($id);
        if (!$product) return;

        $images = \App\Models\ProductImage::where('store_id', $product->store_id)
            ->where('product_name', $product->name)
            ->get()
            ->map(fn($img) => asset('storage/' . $img->image_path))
            ->toArray();

        if (empty($images)) {
             $url = $product->getImageUrl();
             if ($url) $images = [$url];
        }

        $this->selectedProductData = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float)$product->price,
            'description' => $product->description,
            'category' => $product->category,
            'store_name' => $product->store->name,
            'store_slug' => $product->store->slug,
            'whatsapp' => preg_replace('/[^0-9]/', '', $product->store->contact->whatsapp ?? ''),
            'images' => $images,
        ];
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedProductData = null;
    }

    #[Title('Mis Favoritos - ZonaCompras')]
    public function render()
    {
        $exchangeRates = \App\Models\ExchangeRate::all()->pluck('rate_to_pyg', 'currency_code');

        return view('livewire.wishlist-page', [
            'exchangeRates' => $exchangeRates
        ])->layout('layouts.guest');
    }
}
