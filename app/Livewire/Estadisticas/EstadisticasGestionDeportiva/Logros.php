<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\EscuelasClubes;
use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Logro;
use Carbon\Carbon;

class Logros extends Component
{
    public $anioSeleccionado;

    public function mount()
    {
        $this->anioSeleccionado = ''; 
    }

    #[Computed]
    public function aniosDisponibles()
    {
        return Logro::selectRaw('EXTRACT(YEAR FROM fecha_obtencion) as anio')
            ->distinct()
            ->orderByDesc('anio')
            ->pluck('anio');
    }

    #[Computed]
    public function totalLogrosHistoricos() 
    { 
        return Logro::count(); 
    }

    #[Computed]
    public function kpiCrecimiento()
    {
        if (empty($this->anioSeleccionado)) {
            return ['actual' => '-', 'texto' => 'Seleccione un año para comparar', 'color' => 'text-gray-500', 'icono' => 'bx-minus'];
        }

        $actual = Logro::whereYear('fecha_obtencion', $this->anioSeleccionado)->count();
        $anterior = Logro::whereYear('fecha_obtencion', $this->anioSeleccionado - 1)->count();

        if ($anterior == 0) return ['actual' => $actual, 'texto' => 'Sin datos del año previo', 'color' => 'text-gray-500', 'icono' => 'bx-minus'];

        $porcentaje = round((($actual - $anterior) / $anterior) * 100);

        if ($porcentaje > 0) return ['actual' => $actual, 'texto' => "+{$porcentaje}% vs año anterior", 'color' => 'text-emerald-600', 'icono' => 'bx-trending-up'];
        if ($porcentaje < 0) return ['actual' => $actual, 'texto' => "{$porcentaje}% vs año anterior", 'color' => 'text-red-500', 'icono' => 'bx-trending-down'];
        
        return ['actual' => $actual, 'texto' => "Igual al año anterior", 'color' => 'text-blue-500', 'icono' => 'bx-minus'];
    }

    #[Computed]
    public function kpiPlanificacion()
    {
        $logros = Logro::when($this->anioSeleccionado, function($q) {
            $q->whereYear('fecha_obtencion', $this->anioSeleccionado);
        })->get();
        
        $total = $logros->count();
        if ($total === 0) return 0;

        $planificados = $logros->whereNotNull('actividad_id')->count();
        return round(($planificados / $total) * 100);
    }

    // --- GRÁFICOS (ADAPTADOS A MANY-TO-MANY Y CLUBES) ---

    #[Computed]
    public function dataNaturaleza()
    {
        $logros = Logro::when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
        
        $individuales = $logros->where('tipo_logro', 'individual')->count();
        $clubes = $logros->where('tipo_logro', 'club')->count();

        return [
            'labels' => ['Logros Individuales', 'Logros Grupales / Club'],
            'data' => [$individuales, $clubes],
            'colors' => ['#14b8a6', '#6366f1'] // Teal y Indigo
        ];
    }

    #[Computed]
    public function dataNiveles()
    {
        $logros = Logro::with('nivel')
            ->when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
            
        $agrupados = $logros->groupBy('nivel_logro_id');

        $labels = []; $data = []; $colors = [];
        foreach($agrupados as $grupo) {
            $primer = $grupo->first();
            $labels[] = $primer->nivel ? $primer->nivel->nombre : 'Sin Categoría';
            $data[] = $grupo->count();
            $colors[] = $primer->nivel ? ($primer->nivel->color_hex ?? '#cbd5e1') : '#cbd5e1';
        }
        return ['labels' => $labels, 'data' => $data, 'colors' => $colors];
    }

    #[Computed]
    public function dataPosiciones()
    {
        $logros = Logro::with('posicion')
            ->when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
            
        $agrupados = $logros->groupBy('posicion_logro_id');

        $paleta = ['#fbbf24', '#94a3b8', '#b45309', '#38bdf8', '#818cf8', '#34d399', '#f87171', '#c084fc'];
        $labels = []; $data = []; $colors = [];
        $i = 0;

        foreach($agrupados as $grupo) {
            $primer = $grupo->first();
            $labels[] = $primer->posicion ? $primer->posicion->nombre : 'Desconocido';
            $data[] = $grupo->count();
            $colors[] = $paleta[$i % count($paleta)];
            $i++;
        }
        return ['labels' => $labels, 'data' => $data, 'colors' => $colors];
    }

    #[Computed]
    public function dataMensual()
    {
        $logros = Logro::when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
        $agrupados = $logros->groupBy(fn($l) => Carbon::parse($l->fecha_obtencion)->format('n')); 

        $data = [];
        for($i = 1; $i <= 12; $i++) {
            $data[] = $agrupados->has($i) ? $agrupados->get($i)->count() : 0;
        }

        return [
            'labels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'data' => $data
        ];
    }

    #[Computed]
    public function dataGenero()
    {
        $logros = Logro::with('atletas.persona.genero')
            ->when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
        
        $conteo = [];
        
        foreach($logros as $logro) {
            foreach($logro->atletas as $atleta) {
                $genero = $atleta->persona->genero->nombre_genero ?? $atleta->persona->genero->nombre ?? 'Desconocido';
                $conteo[$genero] = ($conteo[$genero] ?? 0) + 1;
            }
        }
        
        $labels = []; $data = []; $colors = ['#8b5cf6', '#10b981', '#f43f5e', '#64748b'];
        $i = 0;
        foreach($conteo as $genero => $total) {
            $labels[] = ucfirst($genero);
            $data[] = $total;
            $colorsAsignados[] = $colors[$i % count($colors)];
            $i++;
        }
        return ['labels' => $labels, 'data' => $data, 'colors' => $colorsAsignados ?? []];
    }

    #[Computed]
    public function dataEdades()
    {
        $logros = Logro::with('atletas.persona')
            ->when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
        
        $categorias = ['Infantil (Sub-14)' => 0, 'Juvenil (15-18)' => 0, 'Adulto (19-29)' => 0, 'Master (30+)' => 0];
        
        foreach($logros as $logro) {
            foreach($logro->atletas as $atleta) {
                $nacimiento = $atleta->persona->fecha_nacimiento;
                if (!$nacimiento) continue;
                
                $edad = Carbon::parse($nacimiento)->diffInYears(Carbon::parse($logro->fecha_obtencion));
                
                if ($edad <= 14) $categorias['Infantil (Sub-14)']++;
                elseif ($edad <= 18) $categorias['Juvenil (15-18)']++;
                elseif ($edad <= 29) $categorias['Adulto (19-29)']++;
                else $categorias['Master (30+)']++;
            }
        }
        
        return ['labels' => array_keys($categorias), 'data' => array_values($categorias)];
    }

    #[Computed]
    public function dataDisciplinas()
    {
        $logros = Logro::with(['atletas.disciplinas', 'disciplina'])
            ->when($this->anioSeleccionado, fn($q) => $q->whereYear('fecha_obtencion', $this->anioSeleccionado))->get();
        
        $conteo = [];
        
        foreach($logros as $logro) {
            if ($logro->tipo_logro === 'club' && $logro->disciplina) {
                $nombreDisp = $logro->disciplina->nombre ?? 'Deporte';
                $conteo[$nombreDisp] = ($conteo[$nombreDisp] ?? 0) + 1;
            } else {
                if ($logro->atletas->isEmpty()) {
                    $conteo['Premio Institucional'] = ($conteo['Premio Institucional'] ?? 0) + 1;
                } else {
                    foreach($logro->atletas as $atleta) {
                        if ($atleta->disciplinas->isEmpty()) {
                            $conteo['Sin Definir'] = ($conteo['Sin Definir'] ?? 0) + 1;
                        } else {
                            foreach($atleta->disciplinas as $d) {
                                $nombre = $d->nombre_disciplina ?? $d->nombre ?? 'Deporte';
                                $conteo[$nombre] = ($conteo[$nombre] ?? 0) + 1;
                            }
                        }
                    }
                }
            }
        }
        
        arsort($conteo);
        $top = array_slice($conteo, 0, 5, true);
        
        return ['labels' => array_keys($top), 'data' => array_values($top)];
    }

    // --- CUADROS DE HONOR ---

    #[Computed]
    public function topAtletas()
    {
        return Atleta::withTrashed()->with('persona.nacionalidad')
            ->whereHas('logros', fn($q) => $this->anioSeleccionado ? $q->whereYear('fecha_obtencion', $this->anioSeleccionado) : null)
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->anioSeleccionado) $q->whereYear('logros.fecha_obtencion', $this->anioSeleccionado);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')->take(5)->get();
    }

    #[Computed]
    public function topEntrenadores()
    {
        return Entrenador::withTrashed()->with('persona')
            ->whereHas('logros', fn($q) => $this->anioSeleccionado ? $q->whereYear('fecha_obtencion', $this->anioSeleccionado) : null)
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->anioSeleccionado) $q->whereYear('logros.fecha_obtencion', $this->anioSeleccionado);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')->take(5)->get();
    }

    #[Computed]
    public function topClubes()
    {
        return EscuelasClubes::withTrashed()
            ->whereHas('logros', fn($q) => $this->anioSeleccionado ? $q->whereYear('fecha_obtencion', $this->anioSeleccionado) : null)
            ->withSum(['logros as puntos_totales' => function ($q) {
                $q->join('posiciones_logro', 'logros.posicion_logro_id', '=', 'posiciones_logro.id');
                if ($this->anioSeleccionado) $q->whereYear('logros.fecha_obtencion', $this->anioSeleccionado);
            }], 'posiciones_logro.peso_estadistico')
            ->orderByDesc('puntos_totales')->take(5)->get();
    }

    public function updatedAnioSeleccionado()
    {
        $this->dispatch('actualizar-graficos', 
            naturaleza: $this->dataNaturaleza,
            niveles: $this->dataNiveles, 
            posiciones: $this->dataPosiciones, 
            mensual: $this->dataMensual,
            genero: $this->dataGenero,
            edades: $this->dataEdades,
            disciplinas: $this->dataDisciplinas
        );
    }

    public function render()
    {
        return view('livewire.estadisticas.estadisticas-gestion-deportiva.logros');
    }
}