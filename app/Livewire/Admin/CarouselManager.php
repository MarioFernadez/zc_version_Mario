<?php

namespace App\Livewire\Admin;

use App\Models\CarouselSlide;
use Livewire\Component;
use Livewire\WithFileUploads;

class CarouselManager extends Component
{
    use WithFileUploads;

    public $slides;
    public $slide_id, $title, $description, $image, $image_url, $position, $link, $is_active = true;
    public $isEditing = false;

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $this->loadSlides();
    }

    public function loadSlides()
    {
        $this->slides = CarouselSlide::orderBy('position')->get();
    }

    public function resetFields()
    {
        $this->title = '';
        $this->description = '';
        $this->image = null;
        $this->image_url = '';
        $this->position = CarouselSlide::count() + 1;
        $this->link = '';
        $this->is_active = true;
        $this->isEditing = false;
        $this->slide_id = null;
    }

    public function save()
    {
        $this->validate([
            'title' => 'nullable',
            'position' => 'required|integer',
            'image' => $this->isEditing ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ]);

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'position' => $this->position,
            'link' => $this->link,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $path = $this->image->store('carousel', 'public');
            $data['image_url'] = '/storage/' . $path;
        }

        if ($this->isEditing) {
            CarouselSlide::find($this->slide_id)->update($data);
            session()->flash('message', 'Slide actualizado.');
        } else {
            CarouselSlide::create($data);
            session()->flash('message', 'Slide creado.');
        }

        \Illuminate\Support\Facades\Cache::forget('home_active_slides');
        $this->resetFields();
        $this->loadSlides();
    }

    public function edit($id)
    {
        $slide = CarouselSlide::find($id);
        $this->slide_id = $slide->id;
        $this->title = $slide->title;
        $this->description = $slide->description;
        $this->position = $slide->position;
        $this->link = $slide->link;
        $this->is_active = $slide->is_active;
        $this->image_url = $slide->image_url;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        CarouselSlide::find($id)->delete();
        \Illuminate\Support\Facades\Cache::forget('home_active_slides');
        $this->loadSlides();
        session()->flash('message', 'Slide eliminado.');
    }

    public function render()
    {
        return view('livewire.admin.carousel-manager')->layout('layouts.app');
    }
}
