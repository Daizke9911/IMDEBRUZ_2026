<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.agenda-deportiva.anuncio.index')->layout('layouts.app');
    }
}
