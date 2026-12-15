<?php

namespace App\Livewire\Admin;

use App\Models\Plan;
use App\Models\ActivityLog;
use Livewire\Component;
use Illuminate\Support\Str;

class PlanManager extends Component
{
    public $plans;
    public $name, $description, $price = 0, $product_limit = 30, $product_image_limit = 1, $has_analytics = false, $has_api_sync = false, $is_active = true;
    public $editingPlanId = null;
    public $showModal = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'product_limit' => 'required|integer|min:0',
        'product_image_limit' => 'required|integer|min:1|max:10',
        'has_analytics' => 'boolean',
        'has_api_sync' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $this->loadPlans();
    }

    public function loadPlans()
    {
        $this->plans = Plan::all();
    }

    public function createPlan()
    {
        $this->resetFields();
        $this->showModal = true;
    }

    public function editPlan($id)
    {
        $plan = Plan::findOrFail($id);
        $this->editingPlanId = $id;
        $this->name = $plan->name;
        $this->description = $plan->description;
        $this->price = $plan->price;
        $this->product_limit = $plan->product_limit;
        $this->product_image_limit = $plan->product_image_limit;
        $this->has_analytics = $plan->has_analytics;
        $this->has_api_sync = $plan->has_api_sync;
        $this->is_active = $plan->is_active;
        $this->showModal = true;
    }

    public function savePlan()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'price' => $this->price,
            'product_limit' => $this->product_limit,
            'product_image_limit' => $this->product_image_limit,
            'has_analytics' => $this->has_analytics,
            'has_api_sync' => $this->has_api_sync,
            'is_active' => $this->is_active,
        ];

        if ($this->editingPlanId) {
            $plan = Plan::findOrFail($this->editingPlanId);
            $plan->update($data);
            ActivityLog::log("Actualizó el plan: " . $plan->name, 'info', $plan);
            session()->flash('message', 'Plan actualizado con éxito.');
        } else {
            $plan = Plan::create($data);
            ActivityLog::log("Creó un nuevo plan: " . $plan->name, 'success', $plan);
            session()->flash('message', 'Plan creado con éxito.');
        }

        $this->closeModal();
        $this->loadPlans();
    }

    public function deletePlan($id)
    {
        $plan = Plan::findOrFail($id);
        if ($plan->stores()->count() > 0) {
            session()->flash('error', 'No puedes eliminar un plan que tiene tiendas asociadas.');
            return;
        }
        $planName = $plan->name;
        $plan->delete();
        ActivityLog::log("Eliminó el plan: " . $planName, 'error');
        $this->loadPlans();
        session()->flash('message', 'Plan eliminado.');
    }

    public function resetFields()
    {
        $this->name = '';
        $this->description = '';
        $this->price = 0;
        $this->product_limit = 30;
        $this->product_image_limit = 1;
        $this->has_analytics = false;
        $this->has_api_sync = false;
        $this->is_active = true;
        $this->editingPlanId = null;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.plan-manager')->layout('layouts.app');
    }
}
