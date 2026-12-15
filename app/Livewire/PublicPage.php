<?php

namespace App\Livewire;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class PublicPage extends Component
{
    public $page;

    public function mount($slug)
    {
        $this->page = Cache::remember('page_sanitized_' . $slug, 3600, function () use ($slug) {
            $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

            // Sanitización anti-XSS usando HTMLPurifier antes de renderizar {!! $page->content !!}
            if (class_exists(\HTMLPurifier::class) && is_string($page->content)) {
                $config = \HTMLPurifier_Config::createDefault();
                $config->set('Cache.DefinitionImpl', null);
                $purifier = new \HTMLPurifier($config);
                $page->content = $purifier->purify($page->content);
            }

            return $page;
        });
    }

    public function render()
    {
        return view('livewire.public-page')->layout('layouts.guest');
    }
}
