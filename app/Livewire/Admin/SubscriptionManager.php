<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\Store;
use App\Models\SubscriptionRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class SubscriptionManager extends Component
{
    use WithPagination;

    public $statusFilter = ''; // Empty for 'All'

    public function mount()
    {
        $this->authorizeAdmin();
    }

    public function approveRequest($requestId)
    {
        $this->authorizeAdmin();

        $approved = DB::transaction(function () use ($requestId) {
            $request = SubscriptionRequest::with(['store', 'plan'])
                ->lockForUpdate()
                ->findOrFail($requestId);

            if ($request->status !== 'pending') {
                return false;
            }

            $store = Store::lockForUpdate()->findOrFail($request->store_id);

            $currentExpiry = $store->subscription_expires_at;
            $baseDate = ($currentExpiry && $currentExpiry->isFuture()) ? $currentExpiry->copy() : now();
            $newExpiry = $baseDate->addDays(30);

            $store->update([
                'plan_id' => $request->plan_id,
                'subscription_expires_at' => $newExpiry,
                'is_suspended' => false,
            ]);

            $request->update(['status' => 'approved']);

            ActivityLog::log(
                "Aprobó la suscripción de la tienda: {$store->name} al plan {$request->plan->name}",
                'success',
                $request
            );

            return true;
        });

        if (! $approved) {
            session()->flash('error', 'Esta solicitud ya fue procesada anteriormente.');
            return;
        }

        session()->flash('message', 'Suscripción aprobada y plan actualizado.');
    }

    public function rejectRequest($requestId, $notes = '')
    {
        $this->authorizeAdmin();

        $rejected = DB::transaction(function () use ($requestId, $notes) {
            $request = SubscriptionRequest::with('store')
                ->lockForUpdate()
                ->findOrFail($requestId);

            if ($request->status !== 'pending') {
                return false;
            }

            $request->update([
                'status' => 'rejected',
                'admin_notes' => trim((string) $notes),
            ]);

            ActivityLog::log(
                "Rechazó la suscripción de la tienda: {$request->store->name}",
                'warning',
                $request
            );

            return true;
        });

        if (! $rejected) {
            session()->flash('error', 'Esta solicitud ya fue procesada anteriormente.');
            return;
        }

        session()->flash('message', 'Suscripción rechazada.');
    }

    public function render()
    {
        $requests = SubscriptionRequest::with(['store.owner', 'plan', 'billingMethod'])
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.subscription-manager', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }

    private function authorizeAdmin(): void
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Acceso denegado.');
        }
    }
}
