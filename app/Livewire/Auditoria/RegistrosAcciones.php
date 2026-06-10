<?php

namespace App\Livewire\Auditoria;

use Livewire\Component;
use Livewire\WithPagination;
use OwenIt\Auditing\Models\Audit;

class RegistrosAcciones extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroEvento = '';
    public $filtroModulo = '';

    // Resetea la paginación a la página 1 cuando se usan los filtros o el buscador
    public function updatingSearch() { $this->resetPage(); }
    public function updatingFiltroEvento() { $this->resetPage(); }
    public function updatingFiltroModulo() { $this->resetPage(); }

    public function render()
    {
        // Iniciamos la consulta base
        $query = Audit::with('user')->latest();

        // 1. Aplicar Buscador General (Agrupado para no chocar con los filtros)
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('event', 'like', '%' . $this->search . '%')
                  ->orWhere('auditable_type', 'like', '%' . $this->search . '%')
                  // Permite buscar por ID de registro o dirección IP
                  ->orWhere('id', 'like', '%' . $this->search . '%')
                  ->orWhere('ip_address', 'like', '%' . $this->search . '%');
            });
        }

        // 2. Aplicar Filtro de Evento (Creación, Edición, Eliminación...)
        if (!empty($this->filtroEvento)) {
            $query->where('event', $this->filtroEvento);
        }

        // 3. Aplicar Filtro de Módulo Afectado
        if (!empty($this->filtroModulo)) {
            // Como auditable_type guarda la ruta completa (ej: App\Models\Persona), usamos LIKE al final
            $query->where('auditable_type', 'like', '%' . $this->filtroModulo);
        }

        return view('livewire.auditoria.registros-acciones', [
            'auditorias' => $query->paginate(15)
        ])->layout('layouts.app');
    }
}