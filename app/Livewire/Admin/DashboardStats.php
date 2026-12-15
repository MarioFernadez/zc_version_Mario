<?php

namespace App\Livewire\Admin;

use App\Models\Store;
use App\Models\SubscriptionRequest;
use App\Models\User;
use Livewire\Component;

class DashboardStats extends Component
{
    public $pendingStoresCount = 0;
    public $pendingSubsCount = 0;
    public $totalUsersCount = 0;
    public $activeStoresCount = 0;
    public $monthlyRevenue = 0;
    public $totalEarnings = 0;

    public function mount()
    {
        if (auth()->user()->role === 'admin') {
            $this->loadStats();
        }
    }

    public function loadStats()
    {
        $this->pendingStoresCount = Store::where('status', 'pending')->count();
        $this->pendingSubsCount = SubscriptionRequest::where('status', 'pending')->count();
        $this->activeStoresCount = Store::where('status', 'approved')->count();

        // Financial Metrics (Pillar 2)
        $this->monthlyRevenue = SubscriptionRequest::where('subscription_requests.status', 'approved')
            ->whereMonth('subscription_requests.created_at', now()->month)
            ->whereYear('subscription_requests.created_at', now()->year)
            ->join('plans', 'subscription_requests.plan_id', '=', 'plans.id')
            ->sum('plans.price');

        $this->totalEarnings = SubscriptionRequest::where('subscription_requests.status', 'approved')
            ->join('plans', 'subscription_requests.plan_id', '=', 'plans.id')
            ->sum('plans.price');
    }

    public function render()
    {
        return view('livewire.admin.dashboard-stats');
    }
}
