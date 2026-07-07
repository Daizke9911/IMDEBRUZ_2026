<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\AgendaAnual;
use App\Models\Logro;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\AgendaDeportiva\AgendaAnualService;

class Calendario extends Component
{
    public AgendaAnual $agenda;
    public $actividadesPorDia = [];
    public $actividades;

    public $modalReutilizar = false;
    public $nuevoAnio;

    public $modalVerLogros = false;
    public $logrosDeActividad = [];
    public $tituloActividadLogros = '';

    public function mount(AgendaAnual $agenda)
    {
        $this->agenda = $agenda;
        $this->nuevoAnio = $this->agenda->anio + 1;

        $servicio = app(AgendaAnualService::class);
        $datos = $servicio->getDatosCalendario($this->agenda->id);

        $this->actividades = $datos['actividades'];
        $this->actividadesPorDia = $datos['actividadesPorDia'];
    }

    public function verLogrosActividad($actividadId)
    {
        $actividad = \App\Models\Actividad::find($actividadId);
        
        if ($actividad) {
            $this->tituloActividadLogros = $actividad->titulo;
            
            $this->logrosDeActividad = Logro::with([
                'posicion', 
                'nivel', 
                'escuelaClub', 
                'atletas.persona.nacionalidad'
            ])
            ->where('actividad_id', $actividadId)
            ->orderByDesc('fecha_obtencion')
            ->get();
            
            $this->modalVerLogros = true;
        }
    }

    public function getMesesProperty()
    {
        $meses = [];
        $year = $this->agenda->anio;
        $nombresMeses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        for ($m = 1; $m <= 12; $m++) {
            $date = Carbon::createFromDate($year, $m, 1);
            $startOffset = ($date->dayOfWeek + 6) % 7; 

            $meses[] = [
                'numero' => $m,
                'nombre' => $nombresMeses[$m - 1],
                'dias'   => $date->daysInMonth,
                'offset' => $startOffset,
            ];
        }
        return $meses;
    }

    public function confirmarReutilizacion()
    {
        $this->modalReutilizar = true;
    }

    public function reutilizarAgenda(AgendaAnualService $servicio)
    {
        $this->validate([
            'nuevoAnio' => 'required|integer|min:2020|max:2200'
        ]);

        $resultado = $servicio->clonarAgenda($this->agenda->id, $this->nuevoAnio);

        if (!$resultado['success']) {
            $this->addError('nuevoAnio', $resultado['message']);
            return;
        }

        $this->modalReutilizar = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Agenda Anual Clonada');
        return redirect()->route('agenda-deportiva.agenda-anual.index'); 
    }

    public function exportarPDF()
    {
        $data = [
            'agenda' => $this->agenda,
            'actividades' => $this->actividades, 
        ];

        $pdf = Pdf::loadView('pdf.agendaAnualPDF', $data)->setPaper('letter', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Planificacion_Anual_' . $this->agenda->anio . '.pdf');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.calendario')->layout('layouts.app');
    }
}