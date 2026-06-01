<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Escuelas_Clubes;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    use ManejaUrlAnterior;

    public $escuelaId;

    public function mount($id)
    {
        $this->escuelaId = $id;
    }

    // Escuchamos si editan la escuela desde este mismo perfil para recargar los datos
    #[On('escuela-actualizada')]
    public function renderizarPerfil()
    {
        // Al escuchar el evento, Livewire vuelve a ejecutar render() automáticamente
    }

    public function render()
    {
        // Cargamos las relaciones actualizadas (ahora pasa por Instalación)
        $escuela = Escuelas_Clubes::with([
            'instalacion.comunidad.parroquia', // <-- CAMBIO APLICADO AQUÍ
            'encargado.persona',
            'disciplinas',
            'entrenadores.persona',
            'entrenadores.disciplina'
        ])
        ->withCount('atletas')
        ->findOrFail($this->escuelaId);

        return view('livewire.actividades.escuelas-clubes.show', compact('escuela'))
            ->layout('layouts.app');
    }
}
