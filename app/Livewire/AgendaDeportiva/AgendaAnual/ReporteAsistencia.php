<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\Actividad;
use Livewire\Attributes\On;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReporteAsistencia extends Component
{
    public $open = false;
    public $actividad = null;
    public $disciplinaActiva = null;
    public $entrenadorActivo = 'todos'; 
    public $reporteData = [];

    #[On('abrir-modal-reporte-asistencia')]
    public function abrirModal($actividadId)
    {
        $this->actividad = Actividad::with([
            'disciplinas',
            'asistencias.entrenador.persona',
            'asistencias.entrenador.disciplina', 
            'asistencias.detalles.atleta.persona'
        ])->findOrFail($actividadId);

        if ($this->actividad->disciplinas->isNotEmpty()) {
            $this->disciplinaActiva = $this->actividad->disciplinas->first()->id;
        }

        $this->entrenadorActivo = 'todos'; 
        $this->generarReporte();
        
        $this->open = true;
    }

    private function generarReporte()
    {
        $this->reporteData = [];

        foreach ($this->actividad->disciplinas as $disciplina) {
            $this->reporteData[$disciplina->id] = [
                'nombre' => $disciplina->nombre_disciplina,
                'entregas' => [],
                'entrenadores' => [] 
            ];
        }

        // 2. Llenamos con los datos reales
        foreach ($this->actividad->asistencias as $asistencia) {
            $entrenador = $asistencia->entrenador;
            
            $discId = $entrenador->disciplina_id;
            
            if ($discId && isset($this->reporteData[$discId])) {
                
                $nombreEntrenador = $entrenador->persona->nombre . ' ' . $entrenador->persona->apellido;
                
                $this->reporteData[$discId]['entregas'][] = [
                    'asistencia_id' => $asistencia->id,
                    'entrenador_id' => $entrenador->id,
                    'entrenador_nombre' => $nombreEntrenador,
                    'fecha_registro' => $asistencia->created_at->format('d/m/Y h:i A'),
                    'cantidad_externos' => $asistencia->cantidad_externos,
                    'detalles' => $asistencia->detalles
                ];

                $this->reporteData[$discId]['entrenadores'][$entrenador->id] = $nombreEntrenador;
            }
        }
    }

    public function setDisciplina($id)
    {
        $this->disciplinaActiva = $id;
        $this->entrenadorActivo = 'todos';
    }

    public function setEntrenador($id)
    {
        $this->entrenadorActivo = $id;
    }

    public function exportarPDF($tipoFiltro, $nombreColumna = 'Tiempo')
    {
        $registros = [];
        $disciplinaNombre = '';
        $entrenadorNombre = '';

        if ($tipoFiltro === 'general') {
            foreach ($this->reporteData as $discId => $data) {
                foreach ($data['entregas'] as $entrega) {
                    $this->procesarDetallesParaPDF($entrega['detalles'], $registros);
                }
            }
        } 
        elseif ($tipoFiltro === 'disciplina' && $this->disciplinaActiva) {
            $disciplinaNombre = $this->reporteData[$this->disciplinaActiva]['nombre'];
            foreach ($this->reporteData[$this->disciplinaActiva]['entregas'] as $entrega) {
                $this->procesarDetallesParaPDF($entrega['detalles'], $registros);
            }
        } 
        elseif ($tipoFiltro === 'entrenador' && $this->disciplinaActiva && $this->entrenadorActivo !== 'todos') {
            $disciplinaNombre = $this->reporteData[$this->disciplinaActiva]['nombre'];
            $entrenadorNombre = $this->reporteData[$this->disciplinaActiva]['entrenadores'][$this->entrenadorActivo] ?? '';
            
            foreach ($this->reporteData[$this->disciplinaActiva]['entregas'] as $entrega) {
                if ($entrega['entrenador_id'] == $this->entrenadorActivo) {
                    $this->procesarDetallesParaPDF($entrega['detalles'], $registros);
                }
            }
        }
        elseif (str_starts_with($tipoFiltro, 'entrenador_') && $this->disciplinaActiva) {
            $entrenadorId = str_replace('entrenador_', '', $tipoFiltro);
            
            $disciplinaNombre = $this->reporteData[$this->disciplinaActiva]['nombre'];
            $entrenadorNombre = $this->reporteData[$this->disciplinaActiva]['entrenadores'][$entrenadorId] ?? '';
            
            foreach ($this->reporteData[$this->disciplinaActiva]['entregas'] as $entrega) {
                if ($entrega['entrenador_id'] == $entrenadorId) {
                    $this->procesarDetallesParaPDF($entrega['detalles'], $registros);
                }
            }
        }

        usort($registros, function($a, $b) {
            return strcmp($a['nombre_completo'], $b['nombre_completo']);
        });

        $filtroReal = str_starts_with($tipoFiltro, 'entrenador_') ? 'entrenador' : $tipoFiltro;

        $data = [
            'actividad' => $this->actividad,
            'filtro_tipo' => $tipoFiltro,
            'disciplina_nombre' => $disciplinaNombre,
            'entrenador_nombre' => $entrenadorNombre,
            'nombre_columna' => $nombreColumna ?: 'Observación',
            'registros' => $registros,
        ];

        $pdf = Pdf::loadView('pdf.formatoAsistenciaPDF', $data)
                  ->setPaper('letter', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Planilla_IMDEBRUZ_' . now()->format('dmY_His') . '.pdf');
    }

    private function procesarDetallesParaPDF($detalles, &$registros)
    {
        foreach ($detalles as $detalle) {
            $persona = $detalle->atleta->persona;
            
            $edad = $persona->fecha_nacimiento ? Carbon::parse($persona->fecha_nacimiento)->age : 'N/A';
            
            $comunidad = 'N/A';
            if ($detalle->atleta->escuelasClubes && $detalle->atleta->escuelasClubes->isNotEmpty()) {
                $comunidad = $detalle->atleta->escuelasClubes->first()->nombre_escuela;
            } elseif ($persona->comunidad) {
                $comunidad = $persona->comunidad->comunidad;
            }

            $existe = collect($registros)->contains('cedula', $persona->cedula);
            
            if (!$existe) {
                $registros[] = [
                    'nombre_completo' => $persona->nombre . ' ' . $persona->apellido,
                    'cedula' => $persona->cedula ?? 'S/C',
                    'comunidad' => $comunidad,
                    'edad' => $edad,
                    'estatus_asistencia' => $detalle->estatus
                ];
            }
        }
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.reporte-asistencia');
    }
}