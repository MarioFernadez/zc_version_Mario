<?php

namespace App\Livewire\Admin;

use App\Models\SubscriptionRequest;
use App\Models\Plan;
use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class SubscriptionManager extends Component
{
    use WithPagination;

    public $statusFilter = ''; // Empty for 'All'

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function approveRequest($requestId)
    {
        $request = SubscriptionRequest::findOrFail($requestId);
        
        // Calculate Expiration (current expiry + 30 days, or now + 30 days)
        $currentExpiry = $request->store->subscription_expires_at;
        $baseDate = ($currentExpiry && $currentExpiry->isFuture()) ? $currentExpiry : now();
        $newExpiry = $baseDate->addDays(30);

        // Update Store
        $request->store->update([
            'plan_id' => $request->plan_id,
            'subscription_expires_at' => $newExpiry,
            'is_suspended' => false, // Reactive if suspended
        ]);
        
        // Mark request as approved
        $request->update(['status' => 'approved']);

        ActivityLog::log("Aprobó la suscripción de la tienda: " . $request->store->name . " al plan " . $request->plan->name, 'success', $request);
        
        session()->flash('message', 'Suscripción aprobada y plan actualizado.');
    }

    public function rejectRequest($requestId, $notes = '')
    {
        $request = SubscriptionRequest::findOrFail($requestId);
        $request->update([
            'status' => 'rejected',
            'admin_notes' => $notes,
        ]);

        ActivityLog::log("Rechazó la suscripción de la tienda: " . $request->store->name, 'warning', $request);
        
        session()->flash('message', 'Suscripción rechazada.');
    }

    public function render()
    {
        $requests = SubscriptionRequest::with(['store', 'plan', 'billingMethod'])
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.subscription-manager', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}
