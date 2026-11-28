<?php

namespace App\Livewire;

use Livewire\Component;

class ExperiencePage extends Component
{
    public function render()
    {
        return view('livewire.experience-page', [
            'experience' => config('portfolio.experience'),
        ])->layout('layouts.app', ['title' => 'Experiencia | Herson']);
    }
}
