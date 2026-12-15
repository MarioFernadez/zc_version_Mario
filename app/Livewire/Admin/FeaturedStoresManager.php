<?php

namespace App\Livewire\Admin;

use App\Models\Store;
use Livewire\Component;

class FeaturedStoresManager extends Component
{
    public $search = '';

    public function toggleFeatured($storeId)
    {
        $store = Store::findOrFail($storeId);
        $store->is_featured = !$store->is_featured;
        $store->save();

        session()->flash('message', 'Estado de la tienda "' . $store->name . '" actualizado.');
    }

    public function render()
    {
        $stores = Store::where('status', 'approved')
            ->when($this->search, function($query) {
                $query->where('name', 'ilike', '%' . $this->search . '%');
            })
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        return view('livewire.admin.featured-stores-manager', [
            'stores' => $stores
        ]);
    }
}
