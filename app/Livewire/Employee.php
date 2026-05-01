<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Haren Page')]
class Employee extends Component
{

    public $value = 'Haren Value';

    public function render()
    {
        return view('livewire.employee');
    }
}
