<?php

namespace App\Livewire;

use Livewire\Component;

class PublicTermsAndConditions extends Component
{
    public function render()
    {
        return view('livewire.public-terms-and-conditions')->layout('layouts.guest');
    }
}
