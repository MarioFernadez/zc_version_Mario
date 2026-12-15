<?php

namespace App\Livewire;

use Livewire\Component;

class PublicAboutUs extends Component
{
    public function render()
    {
        return view('livewire.public-about-us')->layout('layouts.guest');
    }
}
