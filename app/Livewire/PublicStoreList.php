<?php

namespace App\Livewire;

use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\Zone;
use Livewire\Component;
use Livewire\WithPagination;

class PublicStoreList extends Component
{
    use WithPagination;

    public $search = '';
    public $category_id = '';
    public $zone_id = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'category_id' => ['except' => ''],
        'zone_id' => ['except' => ''],
    ];

    public function updated()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Store::query()->where('status', 'approved');

        if ($this->search) {
            $likeOp = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where('name', $likeOp, '%' . $this->search . '%');
        }

        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        if ($this->zone_id) {
            $query->where('zone_id', $this->zone_id);
        }

        $stores = $query->with(['category', 'zone'])
                        ->orderBy('is_featured', 'desc')
                        ->latest()
                        ->paginate(12);

        $categories = StoreCategory::where('is_active', true)->orderBy('name')->get();
        $zones = Zone::where('is_active', true)->orderBy('name')->get();

        return view('livewire.public-store-list', [
            'stores' => $stores,
            'categories' => $categories,
            'zones' => $zones,
        ])->layout('layouts.guest');
    }
}
