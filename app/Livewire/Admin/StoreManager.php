<?php

namespace App\Livewire\Admin;

use App\Models\Store;
use App\Services\DemoDataService;
use Livewire\Component;
use Livewire\WithPagination;

class StoreManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $demoFilter = '';

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDemoFilter()
    {
        $this->resetPage();
    }

    public function seedDemoStores()
    {
        $stats = app(DemoDataService::class)->seed();
        session()->flash('message', "Muestra cargada: {$stats['total_demo_stores']} negocios de Encarnación y {$stats['products_seeded']} productos de demostración.");
    }

    public function clearDemoStores()
    {
        $stats = app(DemoDataService::class)->clear(false);
        session()->flash('message', "Se eliminaron {$stats['stores_deleted']} tiendas de muestra, {$stats['products_deleted']} productos demo y {$stats['files_deleted']} imágenes. Tus {$stats['real_stores_remaining']} tiendas reales siguen intactas.");
    }

    public function approveStore($storeId)
    {
        $store = Store::findOrFail($storeId);
        $store->update(['status' => 'approved']);
        session()->flash('message', 'Tienda aprobada con éxito.');
    }

    public function rejectStore($storeId)
    {
        $store = Store::findOrFail($storeId);
        $store->update(['status' => 'rejected']);
        session()->flash('message', 'Tienda rechazada.');
    }

    public function toggleFeatured($storeId)
    {
        $store = Store::findOrFail($storeId);
        $store->update(['is_featured' => !$store->is_featured]);
        $status = $store->is_featured ? 'destacada' : 'normal';
        session()->flash('message', "Tienda marcada como $status.");
    }

    public function toggleSuspension($storeId)
    {
        $store = Store::findOrFail($storeId);
        $store->update(['is_suspended' => !$store->is_suspended]);
        $status = $store->is_suspended ? 'suspendida' : 'reactivada';
        session()->flash('message', "Tienda $status.");
    }

    public function deleteStore($storeId)
    {
        Store::findOrFail($storeId)->delete();
        session()->flash('message', 'Tienda eliminada.');
    }

    public function render()
    {
        $query = Store::with('owner');
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'ilike', '%' . $this->search . '%')
                  ->orWhereHas('owner', function($uq) {
                      $uq->where('name', 'ilike', '%' . $this->search . '%')
                        ->orWhere('email', 'ilike', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->demoFilter === 'demo') {
            $query->where('is_demo', true);
        } elseif ($this->demoFilter === 'real') {
            $query->where('is_demo', false);
        }

        $stores = $query->latest()->paginate(10);

        $stats = [
            'total' => Store::count(),
            'pending' => Store::where('status', 'pending')->count(),
            'approved' => Store::where('status', 'approved')->count(),
            'rejected' => Store::where('status', 'rejected')->count(),
            'demo' => Store::where('is_demo', true)->count(),
        ];

        return view('livewire.admin.store-manager', [
            'stores' => $stores,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
