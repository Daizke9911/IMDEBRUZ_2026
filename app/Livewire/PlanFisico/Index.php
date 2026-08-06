<?php

namespace App\Livewire\PlanFisico;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\PlanFisico;
use App\Models\Persona;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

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

    // ── Actualización Masiva ─────────────────────────────────────────────────
    public array  $seleccionados   = [];
    public string $estadoMasivo    = 'activo';
    public bool   $modalMasivo     = false;

    // ── Lifecycle ────────────────────────────────────────────────────────────
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedEstadoFiltro(): void
    {
        $this->resetPage();
    }

    // ── Selección Masiva ─────────────────────────────────────────────────────
    public function toggleSeleccion(int $id): void
    {
        if (in_array($id, $this->seleccionados)) {
            $this->seleccionados = array_values(array_diff($this->seleccionados, [$id]));
        } else {
            $this->seleccionados[] = $id;
        }
    }

    public function toggleTodos(array $ids): void
    {
        if (count($this->seleccionados) === count($ids)) {
            $this->seleccionados = [];
        } else {
            $this->seleccionados = $ids;
        }
    }

    public function abrirModalMasivo(): void
    {
        if (empty($this->seleccionados)) {
            $this->dispatch('mostrar-alerta', tipo: 'warning', mensaje: 'Seleccione al menos un plan para actualizar.');
            return;
        }
        $this->estadoMasivo = 'activo';
        $this->modalMasivo = true;
    }

    public function actualizarMasivo(): void
    {
        $this->authorize('editar-plan-fisico');

        $this->validate([
            'estadoMasivo' => 'required|in:activo,inactivo,completado',
            'seleccionados' => 'required|array|min:1',
        ]);

        $cantidad = PlanFisico::whereIn('id', $this->seleccionados)
            ->where('estado', '!=', 'finalizado')
            ->update(['estado' => $this->estadoMasivo]);

        $this->modalMasivo = false;
        $this->seleccionados = [];
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: "Estado actualizado en {$cantidad} plan(es) simultáneamente.");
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
        $this->authorize('eliminar-plan-fisico');

        PlanFisico::findOrFail($this->planAEliminar)->delete();
        $this->modalEliminar       = false;
        $this->planAEliminar       = null;
        $this->nombrePlanAEliminar = null;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Plan físico eliminado correctamente.');
    }

    // ── Reportes ─────────────────────────────────────────────────────────────
    public function generarReporte()
    {
        $planes = PlanFisico::query()
            ->with(['atleta.persona', 'entrenador.persona', 'pruebas'])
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
            ->get();

        $pdf = Pdf::loadView('pdf.planFisicoPDFGeneral', [
            'planes' => $planes,
            'fecha_reporte' => now()->format('d/m/Y h:i A'),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Directorio_Planes_Fisicos_' . now()->format('d_m_Y') . '.pdf');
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
