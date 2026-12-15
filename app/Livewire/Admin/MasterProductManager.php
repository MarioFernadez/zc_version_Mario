<?php

namespace App\Livewire\Admin;

use App\Models\MasterProduct;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MasterProductManager extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $showModal = false;
    public $editingId = null;

    // Form fields
    public $name, $category, $brand, $description, $image;
    public $existingImage;

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetFields();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetFields();
        $master = MasterProduct::findOrFail($id);
        $this->editingId = $master->id;
        $this->name = $master->name;
        $this->category = $master->category;
        $this->brand = $master->brand;
        $this->description = $master->description;
        $this->existingImage = $master->image_path;
        $this->showModal = true;
    }

    public function resetFields()
    {
        $this->editingId = null;
        $this->name = '';
        $this->category = '';
        $this->brand = '';
        $this->description = '';
        $this->image = null;
        $this->existingImage = null;
    }

    public function save()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('master_products')->ignore($this->editingId)
            ],
            'category' => 'nullable|string',
            'image' => 'nullable|image|max:1024',
        ]);

        $data = [
            'name' => $this->name,
            'category' => $this->category,
            'brand' => $this->brand,
            'description' => $this->description,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('master_products', 'public');
        }

        if ($this->editingId) {
            $master = MasterProduct::find($this->editingId);
            $master->update($data);
            session()->flash('message', 'Producto maestro actualizado.');
        } else {
            $master = MasterProduct::create($data);
            session()->flash('message', 'Producto maestro creado.');
        }

        // AUTO-LINK existing store products with this name
        \App\Models\Product::where('name', $master->name)
            ->update(['master_product_id' => $master->id]);

        $this->showModal = false;
        $this->resetFields();
    }

    public function delete($id)
    {
        MasterProduct::findOrFail($id)->delete();
        session()->flash('message', 'Producto maestro eliminado.');
    }

    public function render()
    {
        $query = MasterProduct::query();

        if ($this->search) {
            $query->where('name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('brand', 'ilike', '%' . $this->search . '%')
                  ->orWhere('category', 'ilike', '%' . $this->search . '%');
        }

        return view('livewire.admin.master-product-manager', [
            'masterProducts' => $query->withCount('products')->latest()->paginate(10)
        ])->layout('layouts.app');
    }
}
