<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Services\AgendaDeportiva\AnuncioService;

class Index extends Component
{
    use WithPagination;

    public $modalEliminar = false;
    public $anuncioAEliminar = null;
    public $tituloAnuncioAEliminar = null;

    #[On('anuncio-actualizado')]
    public function recargarTabla()
    {
        // :)
    }

    public function confirmarEliminacion($id, AnuncioService $anuncioService)
    {
        $anuncio = $anuncioService->obtenerAnuncioPorId($id);

        $this->anuncioAEliminar = $anuncio->id;
        $this->tituloAnuncioAEliminar = $anuncio->titulo;
        $this->modalEliminar = true;
    }

    public function eliminar(AnuncioService $anuncioService)
    {
        $anuncioService->eliminarAnuncio($this->anuncioAEliminar);

        $this->cerrarModalEliminar();
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'El anuncio ha sido eliminado permanentemente.');
    }

    public function cerrarModalEliminar()
    {
        $this->modalEliminar = false;
        $this->anuncioAEliminar = null;
        $this->tituloAnuncioAEliminar = null;
    }

    public function render(AnuncioService $anuncioService)
    {
        return view('livewire.agenda-deportiva.anuncio.index', [
            'anuncios' => $anuncioService->obtenerAnunciosPaginados(9)
        ])->layout('layouts.app');
    }
}