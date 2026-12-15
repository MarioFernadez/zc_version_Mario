<?php

namespace App\Livewire\StoreManager;

use App\Models\Store;
use App\Models\Plan;
use App\Models\BillingMethod;
use App\Models\SubscriptionRequest;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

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
        // Authorization Check
        if ($store->owner_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permiso para gestionar esta tienda.');
        }

        $this->store = $store;
        $this->plans = Plan::where('is_active', true)->where('slug', '!=', 'gratis')->get();
        $this->billingMethods = BillingMethod::where('is_active', true)->get();
    }

    public function startUpgrade($planId)
    {
        $this->selectedPlanId = $planId;
        $this->isSubmitting = true;
    }

    public function submitRequest()
    {
        $this->validate([
            'selectedPlanId' => 'required|exists:plans,id',
            'selectedBillingMethodId' => 'required|exists:billing_methods,id',
            'proof' => 'required|image|max:2048',
        ]);

        $proofPath = $this->proof->store('subscription_proofs', 'public');

        $plan = Plan::find($this->selectedPlanId);

        SubscriptionRequest::create([
            'store_id' => $this->store->id,
            'plan_id' => $this->selectedPlanId,
            'billing_method_id' => $this->selectedBillingMethodId,
            'amount' => $plan->price,
            'proof_path' => $proofPath,
            'status' => 'pending',
        ]);

        $this->isSubmitting = false;
        $this->reset(['selectedPlanId', 'selectedBillingMethodId', 'proof']);
        
        session()->flash('message', 'Tu solicitud ha sido enviada con éxito. Un administrador la revisará pronto.');
    }

    public function render()
    {
        // Calculate current usage
        $productCount = 0;
        if ($this->store->price_list_csv_path && Storage::disk('public')->exists($this->store->price_list_csv_path)) {
            $content = Storage::disk('public')->get($this->store->price_list_csv_path);
            $lines = explode("\n", str_replace("\r", "", trim($content)));
            // Subtract 1 for header if any lines exist
            $productCount = max(0, count($lines) - 1);
        }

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
}
