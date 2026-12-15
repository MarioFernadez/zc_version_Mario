<?php

namespace App\Livewire\StoreManager;

use App\Models\Store;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class StoreList extends Component
{
    public function render()
    {
        $stores = Store::where('owner_id', Auth::id())->get();
        return view('livewire.store-manager.store-list', [
            'stores' => $stores
        ])->layout('layouts.app');
    }
}
