<?php

namespace App\Livewire;

use App\Models\StoreCategory;
use App\Models\Zone;
use Livewire\Attributes\On;
use Livewire\Component;

class PublicNavigation extends Component
{
    public $wishlistCount = 0;
    public $search = '';
    public $suggestions = [];

    public function mount()
    {
        $this->updateWishlistCount();
        $this->search = request('search', '');
    }

    #[On('wishlistUpdated')]
    public function updateWishlistCount()
    {
        $this->wishlistCount = \App\Services\WishlistService::count();
    }

    public function updatedSearch()
    {
        if (strlen($this->search) < 2) {
            $this->suggestions = [];
            return;
        }

        $likeOp = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $this->suggestions = \App\Models\Product::where('name', $likeOp, '%' . $this->search . '%')
            ->whereHas('store', function ($q) {
                $q->where('status', 'approved')->where('is_suspended', false);
            })
            ->select('name')
            ->distinct()
            ->take(8)
            ->pluck('name')
            ->toArray();
    }

    public function render()
    {
        $storeCategories = StoreCategory::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

        $zonesNav = Zone::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

        return view('livewire.public-navigation', [
            'storeCategories' => $storeCategories,
            'zonesNav' => $zonesNav,
        ]);
    }
}
