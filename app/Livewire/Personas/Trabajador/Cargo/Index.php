<?php

namespace App\Livewire\Personas\Trabajador\Cargo;

use Livewire\Component;
use App\Models\Cargo;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class Index extends Component
{
    use WithPagination;

    // Variables del Formulario
    public $cargo_id;
    public $nombre_cargo;
    public $descripcion;

    // Control de Interfaz
    public $search = '';
    public $modoEdicion = false;

    // Variables del Modal de Eliminación
    public $modalEliminar = false;
    public $cargoAEliminar = null;
    public $nombreCargoAEliminar = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    protected function reglas()
    {
        return [
            'nombre_cargo' => [
                'required',
                'string',
                'max:100',
                Rule::unique('cargos', 'nombre_cargo')->ignore($this->cargo_id)
            ],
            'descripcion' => 'nullable|string|max:255',
        ];
    }

    public function guardar()
    {
        $this->validate($this->reglas());

        if ($this->modoEdicion) {
            $cargo = Cargo::findOrFail($this->cargo_id);
            $cargo->update([
                'nombre_cargo' => strtolower($this->nombre_cargo),
                'descripcion' => $this->descripcion,
            ]);
            $mensaje = 'Cargo actualizado exitosamente.';
        } else {
            Cargo::create([
                'nombre_cargo' => strtolower($this->nombre_cargo),
                'descripcion' => $this->descripcion,
            ]);
            $mensaje = 'Nuevo cargo registrado exitosamente.';
        }

        $this->cancelarEdicion();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: $mensaje);
    }

    public function editar($id)
    {
        $cargo = Cargo::findOrFail($id);
        
        $this->cargo_id = $cargo->id;
        $this->nombre_cargo = $cargo->nombre_cargo;
        $this->descripcion = $cargo->descripcion;
        
        $this->modoEdicion = true;
        $this->resetErrorBag();
    }

    public function cancelarEdicion()
    {
        $this->reset(['cargo_id', 'nombre_cargo', 'descripcion', 'modoEdicion']);
        $this->resetErrorBag();
    }

    public function confirmarEliminacion($id)
    {
        // Traemos el cargo contando cuántos trabajadores lo tienen asignado
        $cargo = Cargo::withCount('trabajadores')->findOrFail($id);

        // 1. Protección del Presidente
        if ($cargo->id === 1) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'El cargo de Presidente/a es fundamental para el sistema y no puede ser eliminado.');
            return;
        }

        // 2. Protección de Integridad Referencial
        if ($cargo->trabajadores_count > 0) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar este cargo porque hay {$cargo->trabajadores_count} trabajador(es) usándolo.");
            return;
        }

        $this->cargoAEliminar = $cargo->id;
        $this->nombreCargoAEliminar = $cargo->nombre_cargo;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $cargo = Cargo::findOrFail($this->cargoAEliminar);
        $cargo->delete();

        $this->modalEliminar = false;
        
        // Si justo estaba editando el cargo que eliminó, reseteamos el formulario
        if ($this->cargo_id === $this->cargoAEliminar) {
            $this->cancelarEdicion();
        }

        $this->reset(['cargoAEliminar', 'nombreCargoAEliminar']);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Cargo eliminado correctamente.');
    }

    public function render()
    {
        $cargos = Cargo::withCount('trabajadores')
            ->when($this->search, function ($query) {
                $query->whereRaw('LOWER(nombre_cargo) LIKE ?', ['%' . strtolower($this->search) . '%']);
            })
            ->orderBy('id', 'asc') // El presidente siempre saldrá de primero
            ->paginate(8);

        return view('livewire.personas.trabajador.cargo.index', [
            'cargos' => $cargos
        ])->layout('layouts.app');
    }
}
