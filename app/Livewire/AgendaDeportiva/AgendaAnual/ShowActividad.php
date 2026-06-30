<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\Actividad;
use Livewire\Attributes\On;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ShowActividad extends Component
{
    public $actividad = null;
    public $open = false;

    public $porcentajeGlobal = 0;
    public $totalExternos = 0;
    public $totalAtletasPresentes = 0;
    public $estadoAsistencia = 'Programado';

    #[On('abrir-modal-ver-actividad')]
    public function abrirModal($actividadId)
    {
        $this->actividad = Actividad::with([
            'nomenclatura', 
            'disciplinas', 
            'subActividades', 
            'agendaAnual',
            'asistencias.detalles', 
            'asistencias.entrenador'
        ])->findOrFail($actividadId);

        $this->calcularMetricas();
        $this->open = true;
    }

    private function calcularMetricas()
    {
        $hoy = Carbon::today();
        $fechaInicio = $this->actividad->fecha_inicio ? Carbon::parse($this->actividad->fecha_inicio)->startOfDay() : null;
        $fechaFin = $this->actividad->fecha_fin ? Carbon::parse($this->actividad->fecha_fin)->endOfDay() : null;

        if (!$fechaInicio || $hoy->lt($fechaInicio)) {
            $this->estadoAsistencia = 'Programado';
        } elseif ($hoy->between($fechaInicio, $fechaFin)) {
            $this->estadoAsistencia = 'Abierto';
        } else {
            $this->estadoAsistencia = 'Cerrado';
        }

        if ($this->actividad->requiere_asistencia) {
            $this->totalExternos = $this->actividad->asistencias->sum('cantidad_externos');
            
            $this->totalAtletasPresentes = 0;
            $totalAtletasRegistrados = 0;

            foreach ($this->actividad->asistencias as $asistencia) {
                $presentes = $asistencia->detalles->where('estatus', 'Presente')->count();
                $this->totalAtletasPresentes += $presentes;
                $totalAtletasRegistrados += $asistencia->detalles->count();
            }

            if ($totalAtletasRegistrados > 0) {
                $this->porcentajeGlobal = round(($this->totalAtletasPresentes / $totalAtletasRegistrados) * 100);
            } else {
                $this->porcentajeGlobal = 0;
            }
        }
    }

    public function exportarPDF()
    {
        $data = [
            'actividad' => $this->actividad,
            'porcentajeGlobal' => $this->porcentajeGlobal,
            'totalAtletasPresentes' => $this->totalAtletasPresentes,
            'totalExternos' => $this->totalExternos,
            'estadoAsistencia' => $this->estadoAsistencia,
        ];

        $pdf = Pdf::loadView('pdf.actividadCompletaPDF', $data)
                  ->setPaper('letter', 'portrait');

        $nombreArchivo = 'Planificacion_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $this->actividad->titulo) . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.show-actividad');
    }
}