<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\AgendaDeportiva\AnuncioService;

class Create extends Component
{
    use WithFileUploads;

    public $titulo = '';
    public $descripcion = '';
    public $imagen;
    public $tipo = 'info'; 
    public $url_accion = '';
    public $esta_activo = true;
    public $expira_el;

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'descripcion' => 'required|string|max:1000',
        'imagen' => 'nullable|image|max:2048',
        'tipo' => 'required|in:info,advertencia,exito',
        'url_accion' => 'nullable|url|max:255',
        'esta_activo' => 'boolean',
        'expira_el' => 'nullable|date|after_or_equal:today',
    ];

    protected $messages = [
        'titulo.required' => 'El título es obligatorio.',
        'descripcion.required' => 'La descripción es obligatoria.',
        'imagen.image' => 'El archivo debe ser una imagen válida.',
        'imagen.max' => 'La imagen no debe pesar más de 2MB.',
        'tipo.in' => 'Selecciona un tipo válido.',
        'url_accion.url' => 'Debe ser un enlace válido.',
        'expira_el.after_or_equal' => 'La fecha no puede ser en el pasado.',
    ];

    public function guardar(AnuncioService $anuncioService)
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

        $anuncioService->crearAnuncio($datos, $this->imagen);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Anuncio creado con un diseño increíble.');
        
        return $this->redirectRoute('agenda-deportiva.anuncio.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.anuncio.create')->layout('layouts.app');
    }
}