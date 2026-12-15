<?php

namespace App\Livewire;

use Livewire\Component;

class PublicFaq extends Component
{
    public function render()
    {
        return view('livewire.public-faq')->layout('layouts.guest');
    }
}
