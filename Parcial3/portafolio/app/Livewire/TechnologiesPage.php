<?php

namespace App\Livewire;

use Livewire\Component;

class TechnologiesPage extends Component
{
    public function render()
    {
        return view('livewire.technologies-page', [
            'technologies' => config('portfolio.technologies'),
        ])->layout('layouts.app', ['title' => 'Tecnologías | Herson']);
    }
}
