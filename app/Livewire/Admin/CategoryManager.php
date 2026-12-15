<?php

namespace App\Livewire\Admin;

use App\Models\StoreCategory;
use Livewire\Component;
use Illuminate\Support\Str;

class CategoryManager extends Component
{
    public $categories;
    public $name, $icon, $category_id;
    public $isEditing = false;

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $this->categories = StoreCategory::latest()->get();
    }

    public function resetFields()
    {
        $this->name = '';
        $this->icon = '';
        $this->category_id = null;
        $this->isEditing = false;
    }

    public function save()
    {
        $this->validate(['name' => 'required']);

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'icon' => $this->icon,
        ];

        if ($this->isEditing) {
            StoreCategory::find($this->category_id)->update($data);
            session()->flash('message', 'Categoría actualizada.');
        } else {
            StoreCategory::create($data);
            session()->flash('message', 'Categoría creada.');
        }

        $this->resetFields();
        $this->loadCategories();
    }

    public function edit($id)
    {
        $cat = StoreCategory::find($id);
        $this->category_id = $cat->id;
        $this->name = $cat->name;
        $this->icon = $cat->icon;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        StoreCategory::find($id)->delete();
        $this->loadCategories();
    }

    public function render()
    {
        return view('livewire.admin.category-manager')->layout('layouts.app');
    }
}
