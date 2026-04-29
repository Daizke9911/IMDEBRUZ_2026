<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Models\Escuelas_Clubes;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    // Modal de Eliminación
    public $modalEliminar = false;
    public $escuelaAEliminar = null;
    public $nombreEscuelaAEliminar = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Escucha el evento cuando el modal de Edición termina de guardar
    #[On('escuela-actualizada')]
    public function renderizarTabla()
    {
        // Al escuchar el evento, el render se ejecuta automáticamente y refresca la tabla
    }

    public function confirmarEliminacion($id)
    {
        $escuela = Escuelas_Clubes::withCount('atletas')->findOrFail($id);

        // Validación de Integridad (Evita borrar escuelas con atletas)
        if ($escuela->atletas_count > 0) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: "No puedes eliminar esta institución porque tiene {$escuela->atletas_count} atleta(s) inscrito(s).");
            return;
        }

        $this->escuelaAEliminar = $escuela->id;
        $this->nombreEscuelaAEliminar = $escuela->nombre_escuela;
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $escuela = Escuelas_Clubes::findOrFail($this->escuelaAEliminar);
        $escuela->delete();

        $this->modalEliminar = false;
        $this->reset(['escuelaAEliminar', 'nombreEscuelaAEliminar']);
        
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Institución eliminada correctamente.');
    }

    public function render()
    {
        $escuelas = Escuelas_Clubes::with(['encargado.persona', 'instalacion'])
            ->withCount('atletas')
            ->when($this->search, function ($query) {
                $termino = strtolower($this->search);
                $query->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(identificador_legal) LIKE ?', ['%' . $termino . '%'])
                      ->orWhereRaw('LOWER(tipo) LIKE ?', ['%' . $termino . '%']);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);
            
        return view('livewire.actividades.escuelas-clubes.index', compact('escuelas'))
            ->layout('layouts.app');
    }
}
