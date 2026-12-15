<?php

namespace App\Livewire;

use App\Models\Page;
use Livewire\Component;

class PublicPage extends Component
{
    public $page;

    public function mount($slug)
    {
        $this->page = \Illuminate\Support\Facades\Cache::remember('page_' . $slug, 3600, function () use ($slug) {
            return Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        });
    }

    public function render()
    {
        return view('livewire.public-page')->layout('layouts.guest');
    }
}
