<?php

namespace App\Livewire\StoreManager;

use App\Models\BillingMethod;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Store;
use App\Models\SubscriptionRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class SubscriptionSettings extends Component
{
    use WithFileUploads;

    public Store $store;
    public $plans;
    public $billingMethods;

    public $selectedPlanId;
    public $selectedBillingMethodId;
    public $proof;
    public $isSubmitting = false;

    public function mount(Store $store)
    {
        $this->authorizeStore($store);

        $this->store = $store;
        $this->plans = Plan::where('is_active', true)->where('slug', '!=', 'gratis')->get();
        $this->billingMethods = BillingMethod::where('is_active', true)->get();
    }

    public function startUpgrade($planId)
    {
        $this->authorizeStore($this->store);

        $this->selectedPlanId = $planId;
        $this->isSubmitting = true;
    }

    public function submitRequest()
    {
        $this->authorizeStore($this->store);

        $this->validate([
            'selectedPlanId' => 'required|exists:plans,id',
            'selectedBillingMethodId' => 'required|exists:billing_methods,id',
            'proof' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Guardar comprobante bancario en disco privado ('local'), NO público
        $proofPath = $this->proof->store('subscription_proofs', 'local');

        $created = DB::transaction(function () use ($proofPath) {
            $alreadyPending = SubscriptionRequest::where('store_id', $this->store->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->exists();

            if ($alreadyPending) {
                return false;
            }

            $plan = Plan::findOrFail($this->selectedPlanId);

            SubscriptionRequest::create([
                'store_id' => $this->store->id,
                'plan_id' => $plan->id,
                'billing_method_id' => $this->selectedBillingMethodId,
                'amount' => (int) round((float) $plan->price),
                'proof_path' => $proofPath,
                'status' => 'pending',
            ]);

            return true;
        });

        $this->isSubmitting = false;
        $this->reset(['selectedPlanId', 'selectedBillingMethodId', 'proof']);

        if (! $created) {
            session()->flash('message', 'Ya tienes una solicitud pendiente en revisión.');
            return;
        }

        session()->flash('message', 'Tu solicitud ha sido enviada con éxito. Un administrador la revisará pronto.');
    }

    public function render()
    {
        // Cuenta real de productos desde la base de datos (evita leer CSV completo en cada render)
        $productCount = Product::where('store_id', $this->store->id)->count();

        $pendingRequest = SubscriptionRequest::where('store_id', $this->store->id)
            ->where('status', 'pending')
            ->first();

        $history = SubscriptionRequest::with(['plan', 'billingMethod'])
            ->where('store_id', $this->store->id)
            ->latest()
            ->get();

        return view('livewire.store-manager.subscription-settings', [
            'productCount' => $productCount,
            'pendingRequest' => $pendingRequest,
            'history' => $history,
        ])->layout('layouts.app');
    }

    private function authorizeStore(Store $store): void
    {
        if ($store->owner_id !== auth()->id() && auth()->user()?->role !== 'admin') {
            abort(403, 'No tienes permiso para gestionar esta tienda.');
        }
    }
}
