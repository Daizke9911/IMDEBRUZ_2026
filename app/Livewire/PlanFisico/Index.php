<?php

namespace App\Livewire\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    // ── UI State ─────────────────────────────────────────────────────────────
    public string $search          = '';
    public string $estadoFiltro    = '';
    public bool   $modalEliminar   = false;
    // ── Seleccionados ────────────────────────────────────────────────────────
    public ?int   $planAEliminar  = null;
    public ?string $nombrePlanAEliminar = null;

    // ── Lifecycle ────────────────────────────────────────────────────────────
    public function updatedSearch(): void
    {
        $this->resetPage();
    }


    public function confirmarEliminacion(int $id): void
    {
        $plan = PlanFisico::findOrFail($id);
        $this->planAEliminar        = $id;
        $this->nombrePlanAEliminar  = $plan->nombre_plan;
        $this->modalEliminar        = true;
    }

    public function eliminar(): void
    {
        PlanFisico::findOrFail($this->planAEliminar)->delete();
        $this->modalEliminar       = false;
        $this->planAEliminar       = null;
        $this->nombrePlanAEliminar = null;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico eliminado correctamente.');
    }

    // ── Reportes ─────────────────────────────────────────────────────────────
    public function generarReporte()
    {
        $this->dispatch('mostrar-alerta', tipo: 'info', mensaje: 'Generación de reporte PDF en desarrollo para planes físicos.');
    }

    // ── Render ───────────────────────────────────────────────────────────────
    public function render()
    {
        $planes = PlanFisico::query()
            ->with(['atleta.persona', 'entrenador.persona'])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('nombre_plan', 'ilike', '%' . $this->search . '%')
                          ->orWhereHas('atleta.persona', function ($qPersona) {
                              $qPersona->where('nombre', 'ilike', '%' . $this->search . '%')
                                       ->orWhere('apellido', 'ilike', '%' . $this->search . '%')
                                       ->orWhere('cedula', 'ilike', '%' . $this->search . '%');
                          });
                });
            })
            ->when($this->estadoFiltro, function ($q) {
                $q->where('estado', $this->estadoFiltro);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->onEachSide(0);

        $atletas      = Atleta::with('persona')->get();
        $entrenadores = Entrenador::with('persona')->get();

        return view('livewire.plan-fisico.index', compact('planes', 'atletas', 'entrenadores'))
            ->layout('layouts.app');
    }
}
