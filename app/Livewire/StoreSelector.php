<?php

namespace App\Livewire;

use App\Models\Store;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class StoreSelector extends Component
{
    public $currentStoreId;

    public function mount($currentStoreId = null)
    {
        $this->currentStoreId = $currentStoreId;
    }

    public function selectStore($storeId)
    {
        $store = Store::where('owner_id', Auth::id())->where('id', $storeId)->first();
        
        if ($store) {
            $routeName = request()->route() ? request()->route()->getName() : 'dashboard';
            
            // List of management routes that should stay on the same page but change store
            $managementRoutes = [
                'stores.edit',
                'stores.subscription'
            ];

            if (in_array($routeName, $managementRoutes)) {
                return redirect()->route($routeName, $store->id);
            }

            return redirect()->route('dashboard');
        }
    }

    public function render()
    {
        $stores = Auth::user()->ownedStores;

        return view('livewire.store-selector', [
            'stores' => $stores
        ]);
    }
}
