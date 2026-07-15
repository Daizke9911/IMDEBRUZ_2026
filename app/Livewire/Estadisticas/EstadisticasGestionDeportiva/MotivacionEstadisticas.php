<?php

namespace App\Livewire\Estadisticas\EstadisticasGestionDeportiva;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MotivacionEstadisticas extends Component
{
    public $atletaSeleccionado;

    // Escuchamos el parámetro 'atletaSeleccionado' directamente desde la URL
    protected $queryString = ['atletaSeleccionado'];

    public function mount(Request $request)
    {
        // Si venimos de la tabla, capturamos el nombre del atleta desde la URL
        $this->atletaSeleccionado = $request->query('atletaSeleccionado', $this->atletaSeleccionado);
    }

    public function render()
    {
        // 1. Obtenemos la lista de atletas únicos directos de la tabla de reportes de ánimo
        $atletas = DB::table('reporte_animos') 
            ->select('nombre_atleta')
            ->distinct()
            ->pluck('nombre_atleta');

        // 2. Si no hay atleta seleccionado, por defecto tomamos el primero de la lista
        if (!$this->atletaSeleccionado) {
            $this->atletaSeleccionado = $atletas->first();
        }

        // 3. Jalamos los últimos 7 registros de rendimiento de ese atleta específico
        $registros = DB::table('reporte_animos')
            ->where('nombre_atleta', $this->atletaSeleccionado)
            ->orderBy('created_at', 'asc')
            ->take(7)
            ->get();

        // 4. Preparamos los arrays de fechas (en formato día/mes) y niveles de energía para Chart.js
        $fechas = $registros->map(function($reg) {
            return date('d/m', strtotime($reg->created_at));
        })->toArray();

        $energias = $registros->pluck('nivel_id')->toArray();

        // Despachamos el evento a Livewire para avisarle a Chart.js que dibuje el gráfico
        $this->dispatch('crearGrafico');

        // 5. Enviamos todos los datos limpios a la vista de Blade
        return view('livewire.estadisticas.estadisticas-gestion-deportiva.motivacion-estadisticas', [
            'atletas' => $atletas,
            'atletaSeleccionado' => $this->atletaSeleccionado,
            'fechas' => $fechas,
            'energias' => $energias
        ]); 
    }
}