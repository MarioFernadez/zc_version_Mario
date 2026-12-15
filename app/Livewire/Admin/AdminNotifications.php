<?php

namespace App\Livewire\Admin;

use App\Models\Store;
use App\Models\SubscriptionRequest;
use Livewire\Component;

class AdminNotifications extends Component
{
    public function render()
    {
        $pendingStores = Store::where('status', 'pending')->count();
        $pendingSubs = SubscriptionRequest::where('status', 'pending')->count();
        $totalPending = $pendingStores + $pendingSubs;

        return view('livewire.admin.admin-notifications', [
            'pendingStores' => $pendingStores,
            'pendingSubs' => $pendingSubs,
            'totalPending' => $totalPending,
        ]);
    }
}
