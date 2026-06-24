<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use App\Models\Anuncio;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;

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

    public function confirmarEliminacion($id)
    {
        $anuncio = Anuncio::findOrFail($id);

        $this->anuncioAEliminar = $anuncio->id;
        $this->tituloAnuncioAEliminar = $anuncio->titulo;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $anuncio = Anuncio::findOrFail($this->anuncioAEliminar);

        if ($anuncio->ruta_imagen) {
            Storage::delete($anuncio->ruta_imagen);
        }

        $anuncio->delete();

        $this->cerrarModalEliminar();
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'El anuncio ha sido eliminado permanentemente.');
    }

    public function cerrarModalEliminar()
    {
        $this->modalEliminar = false;
        $this->anuncioAEliminar = null;
        $this->tituloAnuncioAEliminar = null;
    }

    public function render()
    {
        $anuncios = Anuncio::latest()->paginate(9);

        return view('livewire.agenda-deportiva.anuncio.index', [
            'anuncios' => $anuncios
        ])->layout('layouts.app');
    }
}
