<?php

namespace App\Livewire\Admin;

use App\Models\Menu;
use App\Models\Page;
use Livewire\Component;

class MenuManager extends Component
{
    public $menus;
    public $pages;
    public $label, $url, $location = 'header', $order_index = 0, $menu_id;
    public $isEditing = false;

    public function mount()
    {
        $this->loadMenus();
        $this->pages = Page::where('is_active', true)->get();
    }

    public function loadMenus()
    {
        $this->menus = Menu::orderBy('location')->orderBy('order_index')->get();
    }

    public function resetFields()
    {
        $this->label = '';
        $this->url = '';
        $this->location = 'header';
        $this->order_index = 0;
        $this->menu_id = null;
        $this->isEditing = false;
    }

    public function save()
    {
        $this->validate([
            'label' => 'required|min:2',
            'url' => 'required',
            'location' => 'required|in:header,footer',
            'order_index' => 'integer',
        ]);

        $data = [
            'label' => $this->label,
            'url' => $this->url,
            'location' => $this->location,
            'order_index' => $this->order_index,
        ];

        if ($this->isEditing) {
            Menu::find($this->menu_id)->update($data);
            session()->flash('message', 'Enlace de menú actualizado.');
        } else {
            Menu::create($data);
            session()->flash('message', 'Nuevo enlace agregado.');
        }

        \Illuminate\Support\Facades\Cache::forget('global_menus');

        $this->resetFields();
        $this->loadMenus();
    }

    public function setUrlFromPage($slug)
    {
        $this->url = '/' . $slug; // Or use route name logic if preferred, but slug is more direct for CMS
    }

    public function edit($id)
    {
        $menu = Menu::find($id);
        $this->menu_id = $menu->id;
        $this->label = $menu->label;
        $this->url = $menu->url;
        $this->location = $menu->location;
        $this->order_index = $menu->order_index;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        Menu::find($id)->delete();
        \Illuminate\Support\Facades\Cache::forget('global_menus');
        $this->loadMenus();
        session()->flash('message', 'Enlace eliminado.');
    }

    public function render()
    {
        return view('livewire.admin.menu-manager')->layout('layouts.app');
    }
}
