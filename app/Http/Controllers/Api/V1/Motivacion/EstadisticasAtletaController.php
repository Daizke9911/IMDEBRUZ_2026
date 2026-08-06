<?php

namespace App\Http\Controllers\Api\V1\Motivacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReporteAnimo;
use Carbon\Carbon;

class EstadisticasAtletaController extends Controller
{
    public function index(Request $request)
    {
        $personaId = $request->query('persona_id'); 

        $historial = ReporteAnimo::where('persona_id', $personaId)
            ->orderBy('created_at', 'desc')
            ->get();

        // 1. Calcular el porcentaje de rendimiento general (últimos 7 reportes)
        $ultimosReportes = $historial->take(7);
        $promedioRendimiento = 0;

        if ($ultimosReportes->count() > 0) {
            $sumaValores = $ultimosReportes->sum(function ($item) {
                $nivel = $item->nivel_id ?? $item->nivel_animo ?? 3;
                return match((int)$nivel) {
                    5 => 100,
                    4 => 85,
                    3 => 60,
                    2 => 40,
                    1 => 20,
                    default => 0
                };
            });
            $promedioRendimiento = round($sumaValores / $ultimosReportes->count());
        }

        // 2. Calcular la racha de días consecutivos (Agrupando por días únicos para evitar duplicados)
        $racha = 0;
        if ($historial->count() > 0) {
            // Extraer solo fechas únicas ordenadas de más reciente a más antigua
            $diasUnicos = $historial->map(function ($item) {
                return Carbon::parse($item->created_at)->startOfDay();
            })->unique(function ($date) {
                return $date->toDateString();
            })->sortDesc()->values();

            $fechaEsperada = null;

            foreach ($diasUnicos as $index => $diaActual) {
                if ($index === 0) {
                    // Permitimos racha si el reporte es de hoy o de ayer
                    $hoy = Carbon::today();
                    if ($diaActual->equalTo($hoy) || $diaActual->equalTo($hoy->copy()->subDay())) {
                        $racha = 1;
                        $fechaEsperada = $diaActual->copy()->subDay();
                    } else {
                        break; // Si el último reporte fue hace más de 1 día, la racha se rompió
                    }
                } else {
                    if ($diaActual->equalTo($fechaEsperada)) {
                        $racha++;
                        $fechaEsperada = $diaActual->copy()->subDay();
                    } else {
                        break;
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'historial' => $historial,
            'resumen' => [
                'rendimiento_porcentaje' => $promedioRendimiento,
                'racha' => $racha
            ]
        ]);
    }
}