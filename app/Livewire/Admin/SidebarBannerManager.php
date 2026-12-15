<?php

namespace App\Livewire\Admin;

use App\Models\SidebarBanner;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class SidebarBannerManager extends Component
{
    use WithFileUploads;

    public $banners;
    public $image;
    public $title;
    public $link;
    public $type = 'square';
    public $order_index = 0;
    public $editingBannerId = null;

    public function mount()
    {
        $this->loadBanners();
    }

    public function loadBanners()
    {
        $this->banners = SidebarBanner::orderBy('type', 'desc')->orderBy('order_index', 'asc')->orderBy('id', 'asc')->get();
    }

    public function save()
    {
        $this->validate([
            'image' => $this->editingBannerId ? 'nullable|image|max:2048' : 'required|image|max:2048',
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url',
            'type' => 'required|in:vertical,square',
            'order_index' => 'nullable|integer|min:0',
        ]);

        $data = [
            'title' => $this->title,
            'link' => $this->link,
            'type' => $this->type,
            'order_index' => (int) ($this->order_index ?? 0),
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('banners', 'public');
        }

        if ($this->editingBannerId) {
            $banner = SidebarBanner::find($this->editingBannerId);
            if ($this->image && $banner->image_path) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $banner->update($data);
            session()->flash('message', 'Banner actualizado con éxito.');
        } else {
            SidebarBanner::create($data);
            session()->flash('message', 'Banner creado con éxito.');
        }

        $this->reset(['image', 'title', 'link', 'order_index', 'editingBannerId']);
        $this->type = 'square';
        $this->loadBanners();
    }

    public function edit($id)
    {
        $banner = SidebarBanner::find($id);
        $this->editingBannerId = $banner->id;
        $this->title = $banner->title;
        $this->link = $banner->link;
        $this->type = $banner->type ?? 'vertical';
        $this->order_index = $banner->order_index ?? 0;
    }

    public function delete($id)
    {
        $banner = SidebarBanner::find($id);
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();
        $this->loadBanners();
        session()->flash('message', 'Banner eliminado.');
    }

    public function toggleStatus($id)
    {
        $banner = SidebarBanner::find($id);
        $banner->update(['is_active' => !$banner->is_active]);
        $this->loadBanners();
    }

    public function cancelEdit()
    {
        $this->reset(['image', 'title', 'link', 'order_index', 'editingBannerId']);
        $this->type = 'square';
    }

    public function render()
    {
        return view('livewire.admin.sidebar-banner-manager')->layout('layouts.app');
    }
}
