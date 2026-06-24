<?php

namespace App\Livewire\AgendaDeportiva\Anuncio;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Anuncio;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $modalEdit = false;
    
    // Variables del formulario
    public $anuncioId;
    public $titulo;
    public $descripcion;
    public $imagen; // Para la nueva imagen si deciden cambiarla
    public $imagen_actual; // Para mostrar la que ya está en la base de datos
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

    // Escuchamos el evento desde el Index
    #[On('editar-anuncio')]
    public function cargarAnuncio($id)
    {
        $this->resetErrorBag(); // Limpiamos errores previos
        $this->imagen = null;   // Limpiamos cualquier imagen temporal subida antes

        $anuncio = Anuncio::findOrFail($id);

        $this->anuncioId = $anuncio->id;
        $this->titulo = $anuncio->titulo;
        $this->descripcion = $anuncio->descripcion;
        $this->imagen_actual = $anuncio->ruta_imagen;
        $this->tipo = $anuncio->tipo;
        $this->url_accion = $anuncio->url_accion;
        $this->esta_activo = $anuncio->esta_activo;
        
        // Formatear la fecha para que el input type="datetime-local" la entienda
        $this->expira_el = $anuncio->expira_el ? $anuncio->expira_el->format('Y-m-d\TH:i') : null;

        $this->modalEdit = true;
    }

    public function actualizar()
    {
        $this->validate();

        $anuncio = Anuncio::findOrFail($this->anuncioId);

        // Si subieron una imagen nueva
        if ($this->imagen) {
            // Eliminamos la vieja del storage si existe
            if ($anuncio->ruta_imagen) {
                Storage::disk('public')->delete($anuncio->ruta_imagen);
            }
            // Guardamos la nueva
            $rutaImagen = $this->imagen->store('anuncios', 'public');
            $anuncio->ruta_imagen = $rutaImagen;
        }

        $anuncio->update([
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'tipo' => $this->tipo,
            'url_accion' => $this->url_accion,
            'esta_activo' => $this->esta_activo,
            'expira_el' => $this->expira_el ?: null,
        ]);

        $this->cerrarModal();

        // Alerta de éxito
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Anuncio actualizado correctamente.');
        
        // Disparamos evento para recargar la tabla del Index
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