<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use App\Models\ClubVerificacion;
use Livewire\Component;
use Livewire\WithPagination;
use Barryvdh\DomPDF\Facade\Pdf;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'fecha_visita';
    public $sortDirection = 'desc';
    
    public $modalEliminar = false;
    public $actaAEliminarId = null;
    public $nombreClubAEliminar = '';
    public $fechaActaAEliminar = '';

    public function updatedSearch()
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

    public function generarPDF()
    {
        $verificaciones = ClubVerificacion::with(['escuelaClub', 'registradoPor.persona', 'comunidad', 'disciplina'])
            ->when($this->search, function ($query) {
                $termino = strtolower($this->search);
                $query->where(function ($q) use ($termino) {
                    $q->whereHas('comunidad', function ($comQuery) use ($termino) {
                        $comQuery->whereRaw('LOWER(comunidad) LIKE ?', ['%' . $termino . '%']);
                    })
                    ->orWhereRaw('LOWER(visitador_nombre) LIKE ?', ['%' . $termino . '%'])
                    ->orWhereHas('escuelaClub', function ($clubQuery) use ($termino) {
                        $clubQuery->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%']);
                    })
                    ->orWhereHas('disciplina', function ($discQuery) use ($termino) {
                        $discQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                    });
                });
            })
            ->orderBy($this->sortField === 'comunidad' ? 'comunidad_id' : $this->sortField, $this->sortDirection)
            ->get();

        $pdf = Pdf::loadView('pdf.verificacionClubesPDFGeneral', [
            'verificaciones' => $verificaciones,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Reporte_Verificaciones_IMDEBRUZ_' . now()->format('Ymd') . '.pdf');
    }

    public function confirmarEliminacion($id)
    {
        $acta = ClubVerificacion::with('escuelaClub')->findOrFail($id);
        $this->actaAEliminarId = $acta->id;
        $this->nombreClubAEliminar = $acta->escuelaClub->nombre_escuela ?? 'Club Desconocido';
        $this->fechaActaAEliminar = \Carbon\Carbon::parse($acta->fecha_visita)->format('d/m/Y');
        $this->modalEliminar = true;
    }

    public function eliminar()
    {
        $acta = ClubVerificacion::findOrFail($this->actaAEliminarId);
        $acta->delete();
        $this->cerrarModalEliminar();
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'El acta de verificación ha sido eliminada del sistema.');
    }

    public function cerrarModalEliminar()
    {
        $this->modalEliminar = false;
        $this->actaAEliminarId = null;
        $this->nombreClubAEliminar = '';
        $this->fechaActaAEliminar = '';
    }

    public function render()
    {
        $verificaciones = ClubVerificacion::with(['escuelaClub', 'registradoPor.persona', 'comunidad', 'disciplina'])
            ->when($this->search, function ($query) {
                $termino = strtolower($this->search);
                $query->where(function ($q) use ($termino) {
                    $q->whereHas('comunidad', function ($comQuery) use ($termino) {
                        $comQuery->whereRaw('LOWER(comunidad) LIKE ?', ['%' . $termino . '%']);
                    })
                    ->orWhereRaw('LOWER(visitador_nombre) LIKE ?', ['%' . $termino . '%'])
                    ->orWhereHas('escuelaClub', function ($clubQuery) use ($termino) {
                        $clubQuery->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%']);
                    })
                    ->orWhereHas('disciplina', function ($discQuery) use ($termino) {
                        $discQuery->whereRaw('LOWER(nombre_disciplina) LIKE ?', ['%' . $termino . '%']);
                    });
                });
            })
            ->orderBy($this->sortField === 'comunidad' ? 'comunidad_id' : $this->sortField, $this->sortDirection)
            ->paginate(10)->onEachSide(-2);

        return view('livewire.actividades.verificaciones-club.index', [
            'verificaciones' => $verificaciones
        ])->layout('layouts.app');
    }
}