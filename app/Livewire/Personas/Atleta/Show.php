<?php

namespace App\Livewire\Personas\Atleta;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Services\Personas\AtletaService;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    use ManejaUrlAnterior;

    protected $atletaService;
    public $atletaId;

    public function boot(AtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

    public function mount($id)
    {
        $this->atletaId = $id;
    }

    #[On('atleta-actualizado')]
    public function render()
    {
        $atleta = $this->atletaService->obtenerAtleta($this->atletaId);
        return view('livewire.personas.atleta.show', compact('atleta'))->layout('layouts.app');
    }
}