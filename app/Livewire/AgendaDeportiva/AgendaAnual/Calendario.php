<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\AgendaAnual;
use App\Models\Actividad;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class Calendario extends Component
{
    public AgendaAnual $agenda;
    public $actividadesPorDia = [];
    public $actividades;

    // Variables para el modal de reutilización
    public $modalReutilizar = false;
    public $nuevoAnio;

    public function mount(AgendaAnual $agenda)
    {
        $this->agenda = $agenda;
        
        // Sugerir por defecto el año siguiente
        $this->nuevoAnio = $this->agenda->anio + 1;

        $this->actividades = $this->agenda->actividades()
            ->with(['nomenclatura', 'subActividades', 'padre', 'disciplinas'])
            ->orderBy('fecha_inicio', 'asc')
            ->get();

        foreach ($this->actividades as $actividad) {
            if (!$actividad->fecha_inicio) continue;

            $inicio = $actividad->fecha_inicio->copy()->startOfDay();
            $fin = $actividad->fecha_fin ? $actividad->fecha_fin->copy()->startOfDay() : $inicio;

            if ($fin->lt($inicio)) {
                $fin = $inicio;
            }

            $diasDuracion = min($inicio->diffInDays($fin), 366);

            for ($i = 0; $i <= $diasDuracion; $i++) {
                $fechaActual = $inicio->copy()->addDays($i);
                $dateString = $fechaActual->format('Y-m-d');
                
                if ($fechaActual->year == $this->agenda->anio) {
                    if (!isset($this->actividadesPorDia[$dateString])) {
                        $this->actividadesPorDia[$dateString] = [];
                    }
                    
                    $this->actividadesPorDia[$dateString][] = [
                        'id'     => $actividad->id,
                        'titulo' => $actividad->titulo,
                        'color'  => $actividad->nomenclatura ? $actividad->nomenclatura->color_hex : '#3b82f6',
                    ];
                }
            }
        }
    }

    public function getMesesProperty()
    {
        $meses = [];
        $year = $this->agenda->anio;
        $nombresMeses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        for ($m = 1; $m <= 12; $m++) {
            $date = Carbon::createFromDate($year, $m, 1);
            $daysInMonth = $date->daysInMonth;
            
            $startOffset = ($date->dayOfWeek + 6) % 7; 

            $meses[] = [
                'numero' => $m,
                'nombre' => $nombresMeses[$m - 1],
                'dias'   => $daysInMonth,
                'offset' => $startOffset,
            ];
        }

        return $meses;
    }

    // --- LÓGICA DE CLONACIÓN --- //

    public function confirmarReutilizacion()
    {
        $this->modalReutilizar = true;
    }

    private function ajustarAnioFecha($fecha, $nuevoAnio)
    {
        if (!$fecha) return null;
        $d = Carbon::parse($fecha);
        
        // Manejo de años bisiestos (ej. si era 29 de feb y el nuevo año no es bisiesto, lo pasa a 28 de feb)
        if ($d->month == 2 && $d->day == 29 && !Carbon::create($nuevoAnio)->isLeapYear()) {
            return Carbon::create($nuevoAnio, 2, 28);
        }
        
        return $d->year($nuevoAnio);
    }

    public function reutilizarAgenda()
    {
        $this->validate([
            'nuevoAnio' => 'required|integer|min:2020|max:2100'
        ]);

        // Verificamos si el año ya existe
        if (AgendaAnual::where('anio', $this->nuevoAnio)->exists()) {
            $this->addError('nuevoAnio', 'Ya existe una agenda (borrador o publicada) para el año ' . $this->nuevoAnio);
            return;
        }

        // 1. Creamos la nueva Agenda
        $nuevaAgenda = AgendaAnual::create([
            'anio' => $this->nuevoAnio,
            'estatus' => 'Borrador',
        ]);

        // 2. Extraemos solo los Padres de la agenda actual (para copiar en cascada)
        $padres = $this->agenda->actividades()->whereNull('actividad_padre_id')->with(['subActividades', 'disciplinas'])->get();

        foreach ($padres as $padre) {
            // Clonamos el padre
            $nuevoPadre = $padre->replicate();
            $nuevoPadre->agenda_anual_id = $nuevaAgenda->id;
            $nuevoPadre->fecha_inicio = $this->ajustarAnioFecha($padre->fecha_inicio, $this->nuevoAnio);
            $nuevoPadre->fecha_fin = $this->ajustarAnioFecha($padre->fecha_fin, $this->nuevoAnio);
            $nuevoPadre->save();

            // Sincronizamos las disciplinas
            if ($padre->requiere_asistencia) {
                $nuevoPadre->disciplinas()->sync($padre->disciplinas->pluck('id'));
            }

            // Clonamos sus fases (hijos)
            foreach ($padre->subActividades as $hijo) {
                $nuevoHijo = $hijo->replicate();
                $nuevoHijo->agenda_anual_id = $nuevaAgenda->id;
                $nuevoHijo->actividad_padre_id = $nuevoPadre->id; // Lo atamos al nuevo padre
                $nuevoHijo->fecha_inicio = $this->ajustarAnioFecha($hijo->fecha_inicio, $this->nuevoAnio);
                $nuevoHijo->fecha_fin = $this->ajustarAnioFecha($hijo->fecha_fin, $this->nuevoAnio);
                $nuevoHijo->save();

                if ($hijo->requiere_asistencia) {
                    $nuevoHijo->disciplinas()->sync($hijo->disciplinas->pluck('id'));
                }
            }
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

        $pdf = Pdf::loadView('pdf.agendaAnualPDF', $data)
                  ->setPaper('letter', 'portrait');

        $nombreArchivo = 'Planificacion_Anual_' . $this->agenda->anio . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $nombreArchivo);
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.calendario')->layout('layouts.app');
    }
}