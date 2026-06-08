<?php

namespace App\Livewire\Components\Modals;

use App\Models\Instalaciones;
use App\Models\Comunidad;
use Livewire\Component;
use Livewire\Attributes\On;

class CreateInstalaciones extends Component
{
    public $abierto = false;
    public $nombre_instalacion = '';
    public $comunidad_id = '';
    public $direccion = '';
    public $descripcion = '';
    public $searchComunidad = '';

    #[On('abrir-modal-instalacion')]
    public function abrir()
    {
        $this->reset(['nombre_instalacion', 'comunidad_id', 'direccion', 'descripcion', 'searchComunidad']);
        $this->resetErrorBag();
        $this->abierto = true;
    }

    // Escucha cuando se crea una comunidad desde el otro modal
    #[On('comunidad-creada')]
    public function comunidadCreada($id)
    {
        $this->comunidad_id = $id;
        $this->searchComunidad = ''; // Limpia búsqueda para que aparezca en el listado
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad seleccionada automáticamente.');
    }

    // Método que devuelve las comunidades filtradas
    public function comunidades()
    {
        return Comunidad::with('parroquia')
            ->when($this->searchComunidad, function ($query) {
                $query->whereRaw('LOWER(comunidad) LIKE ?', ['%' . strtolower($this->searchComunidad) . '%']);
            })
            ->orderBy('comunidad')
            ->get();
    }

    public function guardar()
    {
        $this->validate([
            'nombre_instalacion' => 'required|string|max:255',
            'comunidad_id'       => 'required|exists:comunidads,id',
            'direccion'          => 'nullable|string|max:255',
            'descripcion'        => 'nullable|string',
        ]);

        $instalacion = Instalaciones::create([
            'nombre_instalacion' => $this->nombre_instalacion,
            'comunidad_id'       => $this->comunidad_id,
            'direccion'          => $this->direccion,
            'descripcion'        => $this->descripcion,
        ]);

        $this->abierto = false;

        $this->dispatch('instalacion-creada', id: $instalacion->id);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Instalación registrada exitosamente.');
    }

    public function render()
    {
        return view('livewire.components.modals.create-instalaciones');
    }
}