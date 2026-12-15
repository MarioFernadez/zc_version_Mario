<?php

namespace App\Livewire;

use Livewire\Component;

class PublicPrivacyPolicy extends Component
{
    public function render()
    {
        return view('livewire.public-privacy-policy')->layout('layouts.guest');
    }
}
