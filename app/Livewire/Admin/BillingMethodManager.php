<?php

namespace App\Livewire\Admin;

use App\Models\BillingMethod;
use Livewire\Component;

class BillingMethodManager extends Component
{
    public $methods;
    public $name, $instructions, $is_active = true;
    public $editingMethodId = null;
    public $showModal = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'instructions' => 'required|string',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $this->loadMethods();
    }

    public function loadMethods()
    {
        $this->methods = BillingMethod::all();
    }

    public function createMethod()
    {
        $this->resetFields();
        $this->showModal = true;
    }

    public function editMethod($id)
    {
        $method = BillingMethod::findOrFail($id);
        $this->editingMethodId = $id;
        $this->name = $method->name;
        $this->instructions = $method->instructions;
        $this->is_active = $method->is_active;
        $this->showModal = true;
    }

    public function saveMethod()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'instructions' => $this->instructions,
            'is_active' => $this->is_active,
        ];

        if ($this->editingMethodId) {
            BillingMethod::findOrFail($this->editingMethodId)->update($data);
            session()->flash('message', 'Medio de pago actualizado.');
        } else {
            BillingMethod::create($data);
            session()->flash('message', 'Medio de pago creado.');
        }

        $this->closeModal();
        $this->loadMethods();
    }

    public function deleteMethod($id)
    {
        // Maybe check if it's used in any pending subscription_requests? 
        // For now, let's just delete or warn.
        $method = BillingMethod::findOrFail($id);
        $method->delete();
        $this->loadMethods();
        session()->flash('message', 'Medio de pago eliminado.');
    }

    public function resetFields()
    {
        $this->name = '';
        $this->instructions = '';
        $this->is_active = true;
        $this->editingMethodId = null;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.billing-method-manager')->layout('layouts.app');
    }
}
