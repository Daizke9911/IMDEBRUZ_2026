<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use Livewire\Attributes\On;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\AgendaDeportiva\AgendaAnualService;

class ShowActividad extends Component
{
    public $actividad = null;
    public $open = false;

    public $porcentajeGlobal = 0;
    public $totalExternos = 0;
    public $totalAtletasPresentes = 0;
    public $estadoAsistencia = 'Programado';

    #[On('abrir-modal-ver-actividad')]
    public function abrirModal($actividadId, AgendaAnualService $servicio)
    {
        $datos = $servicio->getDetallesYMetricasActividad($actividadId);

        $this->actividad = $datos['actividad'];
        $this->estadoAsistencia = $datos['estadoAsistencia'];
        $this->totalExternos = $datos['totalExternos'];
        $this->totalAtletasPresentes = $datos['totalAtletasPresentes'];
        $this->porcentajeGlobal = $datos['porcentajeGlobal'];

        $this->open = true;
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