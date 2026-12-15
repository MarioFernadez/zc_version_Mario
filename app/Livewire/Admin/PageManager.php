<?php

namespace App\Livewire\Admin;

use App\Models\Page;
use Livewire\Component;
use Illuminate\Support\Str;

class PageManager extends Component
{
    public $pages;
    public $title, $slug, $content, $meta_description, $meta_title, $page_id;
    public $is_active = true;
    public $isEditing = false;
    public $showForm = false;

    protected $listeners = ['contentUpdated'];

    public function mount()
    {
        $this->loadPages();
    }

    public function loadPages()
    {
        $this->pages = Page::latest()->get();
    }

    public function resetFields()
    {
        $this->title = '';
        $this->slug = '';
        $this->content = '';
        $this->meta_description = '';
        $this->meta_title = '';
        $this->is_active = true;
        $this->page_id = null;
        $this->isEditing = false;
        $this->showForm = false;
        $this->dispatch('trix-reset');
    }

    public function createNew()
    {
        $this->resetFields();
        $this->showForm = true;
    }

    public function save()
    {
        $slugRule = $this->page_id ? 'unique:pages,slug,' . $this->page_id : 'unique:pages,slug';

        $this->validate([
            'title' => 'required|min:3',
            'slug' => 'required|' . $slugRule,
            'content' => 'required',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'meta_description' => $this->meta_description,
            'meta_title' => $this->meta_title,
            'is_active' => $this->is_active,
        ];

        if ($this->isEditing) {
            Page::find($this->page_id)->update($data);
            session()->flash('message', 'Página actualizada correctamente.');
        } else {
            Page::create($data);
            session()->flash('message', 'Página creada correctamente.');
        }

        \Illuminate\Support\Facades\Cache::forget('page_' . $this->slug);

        $this->resetFields();
        $this->loadPages();
    }

    public function edit($id)
    {
        $this->resetFields();
        $page = Page::find($id);
        $this->page_id = $page->id;
        $this->title = $page->title;
        $this->slug = $page->slug;
        $this->content = $page->content;
        $this->meta_description = $page->meta_description;
        $this->meta_title = $page->meta_title;
        $this->is_active = $page->is_active;
        $this->isEditing = true;
        $this->showForm = true;
        
        $this->dispatch('trix-initialize', content: $this->content);
    }

    public function delete($id)
    {
        $page = Page::find($id);
        if ($page) {
            \Illuminate\Support\Facades\Cache::forget('page_' . $page->slug);
            $page->delete();
        }
        $this->loadPages();
        session()->flash('message', 'Página eliminada.');
    }

    public function updatedTitle($value)
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function render()
    {
        return view('livewire.admin.page-manager')->layout('layouts.app');
    }
}
