<?php

namespace App\Livewire;

use App\Models\Store;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class PublicStoreView extends Component
{
    use WithPagination;

    public Store $store;
    public $search = '';
    public $selectedCurrency = 'PYG';
    public $wishlist = [];

    public function mount($slug)
    {
        $this->selectedCurrency = session('selected_currency', 'PYG');
        $this->wishlist = session('wishlist', []);
        $this->store = Store::where('slug', $slug)->firstOrFail();
        
        // 1. Basic Status Check
        if ($this->store->status !== 'approved' && $this->store->owner_id !== auth()->id()) {
            abort(403, 'Esta tienda aún no está aprobada.');
        }

        // 2. Suspension Check
        if ($this->store->is_suspended && $this->store->owner_id !== auth()->id()) {
            abort(403, 'Esta tienda se encuentra temporalmente suspendida.');
        }

        // 3. Expiration Check (Only for paid plans)
        $plan = $this->store->plan;
        if ($plan && $plan->price > 0 && $this->store->subscription_expires_at && $this->store->subscription_expires_at->isPast()) {
            if ($this->store->owner_id !== auth()->id()) {
                abort(403, 'La suscripción de esta tienda ha expirado.');
            }
        }

        $this->logVisit();
    }

    private function logVisit()
    {
        if ($this->store->plan?->has_analytics) {
            \App\Models\StoreAnalytics::create([
                'store_id' => $this->store->id,
                'event_type' => 'visit',
                'created_at' => now(),
            ]);
        }
    }

    public function logWhatsAppClick($productName = null)
    {
        if ($this->store->plan?->has_analytics) {
            \App\Models\StoreAnalytics::create([
                'store_id' => $this->store->id,
                'event_type' => 'whatsapp_click',
                'product_name' => $productName,
                'created_at' => now(),
            ]);
        }
    }

    public function updatedSelectedCurrency($value)
    {
        session(['selected_currency' => $value]);
    }

    public function getCurrenciesProperty()
    {
        return \App\Models\ExchangeRate::orderBy('currency_code')->get();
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
        $query = \App\Models\Product::with(['masterProduct'])
            ->where('store_id', $this->store->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc');

        if ($this->search) {
            $likeOp = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function($q) use ($likeOp) {
                $q->where('name', $likeOp, '%' . $this->search . '%')
                  ->orWhere('category', $likeOp, '%' . $this->search . '%');
            });
        }

        $paginatedItems = $query->paginate(20);

        // Fetch images ONLY for the items visible on this page
        $itemNames = $paginatedItems->pluck('name')->toArray();
        $imagesGroups = \App\Models\ProductImage::where('store_id', $this->store->id)
            ->whereIn('product_name', $itemNames)
            ->get()
            ->groupBy('product_name')
            ->map(fn($items) => $items->map(fn($i) => asset('storage/' . $i->image_path))->toArray());

        return view('livewire.public-store-view', [
            'filteredItems' => $paginatedItems, // Now using pagination
            'imagesGroups' => $imagesGroups,
            'currencies' => $this->currencies,
            'activeRate' => $this->currencies->where('currency_code', $this->selectedCurrency)->first()
        ])->layout('layouts.guest');
    }

}
