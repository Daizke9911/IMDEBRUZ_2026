<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use Livewire\Component;
use App\Models\Persona;
use App\Models\ReporteAnimo;
use Carbon\Carbon;

class MotivacionEstadisticas extends Component
{
    public $atletaSeleccionado;
    public $filtroTemporal = 'semana'; // 'semana' o 'mes'

    protected $queryString = ['atletaSeleccionado', 'filtroTemporal'];

    public function mount()
    {
        // Si no viene atleta seleccionado por URL, buscamos el primero por defecto
        if (!$this->atletaSeleccionado) {
            $primerAtleta = Persona::has('reportesAnimo')->orderBy('nombre')->first();
            if ($primerAtleta) {
                $this->atletaSeleccionado = $primerAtleta->id;
            }
        }
    }

    public function cambiarFiltro($filtro)
    {
        $this->filtroTemporal = $filtro;
    }

    public function render()
    {
        // 1. Obtenemos los atletas con reportes de ánimo
        $atletas = Persona::has('reportesAnimo')
            ->orderBy('nombre')
            ->get();

        // Seguridad por si el atleta seleccionado ya no existe o cambió
        if (!$this->atletaSeleccionado && $atletas->isNotEmpty()) {
            $this->atletaSeleccionado = $atletas->first()->id;
        }

        // Historial completo para calcular racha y rendimiento general como en la app
        $historialCompleto = collect();
        if ($this->atletaSeleccionado) {
            $historialCompleto = ReporteAnimo::where('persona_id', $this->atletaSeleccionado)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // 2. Filtrado para el gráfico según la opción elegida (Semana o Mes)
        $queryGrafico = ReporteAnimo::where('persona_id', $this->atletaSeleccionado)
            ->orderBy('created_at', 'asc');

        if ($this->filtroTemporal === 'semana') {
            $queryGrafico->where('created_at', '>=', Carbon::now()->subDays(7));
        } else {
            $queryGrafico->where('created_at', '>=', Carbon::now()->subDays(30));
        }

        $registrosGrafico = $queryGrafico->get();

        // 3. Preparamos fechas y energías para Chart.js
        $fechas = $registrosGrafico->map(function($reg) {
            return $reg->created_at ? $reg->created_at->format('d/m') : '';
        })->toArray();

        $energias = $registrosGrafico->pluck('nivel_id')->toArray();

        // 4. Cálculo exacto del Porcentaje de Rendimiento igual que en la app
        $ultimosReportes = $historialCompleto->take(7);
        $rendimientoPorcentaje = 0;
        $promedioVitalidad = 0;

        if ($ultimosReportes->count() > 0) {
            $sumaValores = $ultimosReportes->sum(function ($item) {
                $nivel = $item->nivel_id ?? 3;
                return match((int)$nivel) {
                    5 => 100,
                    4 => 85,
                    3 => 60,
                    2 => 40,
                    1 => 20,
                    default => 0
                };
            });
            $rendimientoPorcentaje = round($sumaValores / $ultimosReportes->count());
            
            // Forzar también el promedio de vitalidad basado en el porcentaje de la app para que no desentone
            $promedioVitalidad = round(1 + (($rendimientoPorcentaje / 100) * 4), 1);
        }

        // 5. Cálculo exacto de la Racha de días (Misma lógica de la app)
        $rachaDias = 0;
        if ($historialCompleto->count() > 0) {
            $ordenados = $historialCompleto->sortByDesc('created_at')->values();
            $fechaAnterior = null;

            foreach ($ordenados as $index => $item) {
                $actual = Carbon::parse($item->created_at)->startOfDay();
                
                if ($index === 0) {
                    $rachaDias = 1;
                    $fechaAnterior = $actual;
                } else {
                    $diferenciaDias = $fechaAnterior->diffInDays($actual, false);
                    
                    if (abs($diferenciaDias) === 1) {
                        $rachaDias++;
                        $fechaAnterior = $actual;
                    } elseif (abs($diferenciaDias) === 0) {
                        continue;
                    } else {
                        break;
                    }
                }
            }
        }

        // Nombre del atleta seleccionado para mostrarlo en pantalla
        $atletaSeleccionadoNombre = '';
        if ($this->atletaSeleccionado) {
            $atletaObj = $atletas->where('id', $this->atletaSeleccionado)->first();
            if ($atletaObj) {
                $atletaSeleccionadoNombre = trim($atletaObj->nombre . ' ' . ($atletaObj->apellido ?? ''));
            }
        }

        // Disparamos evento para redibujar Chart.js
        $this->dispatch('crearGrafico', fechas: $fechas, energias: $energias);

        return view('livewire.estadisticas.estadisticas-gestion-deportiva.motivacion-estadisticas', [
            'atletas' => $atletas,
            'atletaSeleccionado' => $this->atletaSeleccionado,
            'atletaSeleccionadoNombre' => $atletaSeleccionadoNombre,
            'fechas' => $fechas,
            'energias' => $energias,
            'rendimientoPorcentaje' => $rendimientoPorcentaje,
            'promedioVitalidad' => $promedioVitalidad,
            'rachaDias' => $rachaDias,
            'filtroTemporal' => $this->filtroTemporal,
        ]);
    }
}