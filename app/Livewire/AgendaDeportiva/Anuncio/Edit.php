<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Services\AgendaDeportiva\AnuncioService;

class Edit extends Component
{
    use WithFileUploads;

    public $modalEdit = false;
    
    // Variables del formulario
    public $anuncioId;
    public $titulo;
    public $descripcion;
    public $imagen; 
    public $imagen_actual; 
    public $tipo;
    public $url_accion;
    public $esta_activo;
    public $expira_el;

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'descripcion' => 'required|string|max:1000',
        'imagen' => 'nullable|image|max:2048',
        'tipo' => 'required|in:info,advertencia,exito',
        'url_accion' => 'nullable|url|max:255',
        'esta_activo' => 'boolean',
        'expira_el' => 'nullable|date', 
    ];

    #[On('editar-anuncio')]
    public function cargarAnuncio($id, AnuncioService $anuncioService)
    {
        $this->resetErrorBag(); 
        $this->imagen = null;   

        $anuncio = $anuncioService->obtenerAnuncioPorId($id);

        $this->anuncioId = $anuncio->id;
        $this->titulo = $anuncio->titulo;
        $this->descripcion = $anuncio->descripcion;
        $this->imagen_actual = $anuncio->ruta_imagen;
        $this->tipo = $anuncio->tipo;
        $this->url_accion = $anuncio->url_accion;
        $this->esta_activo = $anuncio->esta_activo;
        
        $this->expira_el = $anuncio->expira_el ? $anuncio->expira_el->format('Y-m-d\TH:i') : null;

        $this->modalEdit = true;
    }

    public function actualizar(AnuncioService $anuncioService)
    {
        $this->validate();

        $datos = [
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'tipo' => $this->tipo,
            'url_accion' => $this->url_accion,
            'esta_activo' => $this->esta_activo,
            'expira_el' => $this->expira_el,
        ];

        $anuncioService->actualizarAnuncio($this->anuncioId, $datos, $this->imagen);

        $this->cerrarModal();

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Anuncio actualizado correctamente.');
        $this->dispatch('anuncio-actualizado');
    }

    public function cerrarModal()
    {
        $this->modalEdit = false;
        $this->resetValidation();
        $this->imagen = null;
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.anuncio.edit');
    }
}