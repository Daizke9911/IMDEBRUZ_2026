<?php

namespace App\Livewire\Motivacion\Logros;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Logro;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Carbon\Carbon;

class Index extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';
    public $filtroNivel = '';

    public $sortField = 'fecha_obtencion';
    public $sortDirection = 'desc';

    public $modalEliminar = false;
    public $logroIdAEliminar;
    public $tituloLogroAEliminar = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFiltroNivel()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortField = $field;
        }
    }

    public function confirmarEliminacion($id)
    {
        $logro = Logro::findOrFail($id);
        $this->logroIdAEliminar = $logro->id;
        $this->tituloLogroAEliminar = $logro->titulo ?? 'Logro sin título específico';
        $this->modalEliminar = true;
    }

    public function eliminarRedirect()
    {
        if ($this->logroIdAEliminar) {
            $logro = Logro::find($this->logroIdAEliminar);
            if ($logro) {
                $logro->delete();
            }
        }

        $user = Auth::user();
        $actorName = $user?->persona?->nombre ?? ($user?->name ?? 'Usuario');

        NotificationService::notifyAdmins(
            title: 'Logro Eliminado',
            detailedMessage: "{$actorName} eliminó el logro '{$this->tituloLogroAEliminar}'.",
        );

        if ($user) {
            $user->notify(new SystemAlert(
                '¡Logro Eliminado!',
                "Se eliminó el logro '{$this->tituloLogroAEliminar}'."
            ));
        }

        $this->modalEliminar = false;
        $this->reset(['logroIdAEliminar', 'tituloLogroAEliminar']);
        
        $this->dispatch('notificacion', [
            'tipo' => 'success',
            'mensaje' => 'El logro ha sido eliminado de los registros.'
        ]);
    }

    public function generarReporte($tipo)
    {
        $query = Logro::with(['atletas.persona.nacionalidad', 'escuelaClub', 'actividad', 'nivel', 'posicion']);

        $query->where('tipo_logro', $tipo);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('titulo', 'ilike', '%' . $this->search . '%')
                  ->orWhereHas('atletas.persona', function ($qPersona) {
                      $qPersona->where('nombre', 'ilike', '%' . $this->search . '%')
                               ->orWhere('apellido', 'ilike', '%' . $this->search . '%')
                               ->orWhere('cedula', 'ilike', '%' . $this->search . '%');
                  })
                  ->orWhereHas('escuelaClub', function ($qClub) {
                      $qClub->where('nombre_escuela', 'ilike', '%' . $this->search . '%');
                  })
                  ->orWhereHas('actividad', function ($qActividad) {
                      $qActividad->where('titulo', 'ilike', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filtroNivel) {
            $query->whereHas('nivel', function($q) {
                $q->where('nombre', 'ilike', $this->filtroNivel);
            });
        }

        $sortField = $this->sortField ?? 'fecha_obtencion';
        $sortDirection = $this->sortDirection ?? 'desc';
        if ($sortField !== 'atleta') {
            $query->orderBy($sortField, $sortDirection);
        }

        $logros = $query->get();

        $pdf = Pdf::loadView('pdf.logrosPDFGeneral', [
            'logros' => $logros,
            'fechaImpresion' => Carbon::now()->format('d/m/Y h:i A'),
            'filtroBusqueda' => $this->search,
            'filtroNivel' => $this->filtroNivel,
            'tipoReporte' => $tipo
        ]);

        $pdf->setPaper('A4', 'landscape');

        $nombreArchivo = $tipo === 'club' ? 'Logros_Clubes' : 'Logros_Atletas';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo . '_IMDEBRUZ_' . date('Ymd_Hi') . '.pdf');
    }

    public function render()
    {
        $query = Logro::query()
            ->with(['atletas.persona.nacionalidad', 'posicion', 'nivel', 'actividad', 'escuelaClub']);

        if (!empty($this->search)) {
            $query->where(function (Builder $q) {
                $q->where('titulo', 'ilike', '%' . $this->search . '%')
                  ->orWhereHas('actividad', function (Builder $qa) {
                      $qa->where('titulo', 'ilike', '%' . $this->search . '%');
                  })
                  ->orWhereHas('atletas.persona', function (Builder $qp) {
                      $qp->where('nombre', 'ilike', '%' . $this->search . '%')
                         ->orWhere('apellido', 'ilike', '%' . $this->search . '%');
                  })
                  ->orWhereHas('escuelaClub', function (Builder $qc) { // 4. Buscador por Club
                      $qc->where('nombre_escuela', 'ilike', '%' . $this->search . '%');
                  });
            });
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        if ($this->sortField === 'atleta') {
            $query->join('atleta_logro', 'logros.id', '=', 'atleta_logro.logro_id')
                ->join('atletas', 'atleta_logro.atleta_id', '=', 'atletas.id')
                ->join('personas', 'atletas.persona_id', '=', 'personas.id')
                ->orderBy('personas.nombre', $this->sortDirection)
                ->select('logros.*')
                ->distinct();
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        if (!empty($this->filtroNivel)) {
            $query->whereHas('nivel', function (Builder $q) {
                $q->where('nombre', 'ilike', '%' . $this->filtroNivel . '%');
            });
        }

        $logros = $query->paginate(10)->onEachSide(-2);

        return view('livewire.motivacion.logros.index', [
            'logros' => $logros
        ])->layout('layouts.app');
    }
}