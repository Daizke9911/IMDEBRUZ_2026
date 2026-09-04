<?php

namespace App\Http\Controllers\Api\V1\AgendaDeportiva;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\AgendaAnual;
use App\Models\Asistencia;
use App\Models\Atleta;
use App\Models\Entrenador;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EstadisticasAgendaEntrenadorController extends Controller
{
    /**
     * Retorna las métricas de rendimiento y asistencia del entrenador.
     *
     * GET /api/v1/agenda-deportiva/entrenador/estadisticas
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            // 1. Localizar el entrenador asociado
            $entrenador = null;
            if ($user->persona_id) {
                $entrenador = Entrenador::with('disciplina')
                    ->where('persona_id', $user->persona_id)
                    ->first();
            }

            if (!$entrenador && $user->persona) {
                $entrenador = $user->persona->entrenador?->load('disciplina');
            }

            if (!$entrenador) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario autenticado no posee un perfil de entrenador activo.',
                ], 403);
            }

            $disciplinaId = $entrenador->disciplina_id;
            $nombreDisciplina = $entrenador->disciplina?->nombre_disciplina ?? 'General';

            // 2. Obtener la agenda anual publicada vigente
            $anioActual = Carbon::now()->year;
            $agenda = AgendaAnual::where('estatus', 'Publicada')
                ->where('anio', $anioActual)
                ->first()
                ?? AgendaAnual::where('estatus', 'Publicada')
                    ->orderBy('anio', 'desc')
                    ->first();

            if (!$agenda) {
                return response()->json([
                    'success' => true,
                    'data'    => [
                        'resumen'              => null,
                        'top_atletas'          => [],
                        'alertas_inasistencia' => [],
                        'asistencia_mensual'   => [],
                    ],
                    'message' => 'No hay una agenda anual publicada actualmente.',
                ], 200);
            }

            // 3. Actividades convocadas para la disciplina (filtradas en memoria para evitar colisiones SQL)
            $actividades = Actividad::with('disciplinas')
                ->where('agenda_anual_id', $agenda->id)
                ->where('requiere_asistencia', true)
                ->get();

            $actividadesConvocadas = $actividades->filter(function ($act) use ($disciplinaId) {
                if (!$disciplinaId || $act->disciplinas->isEmpty()) {
                    return true;
                }
                return $act->disciplinas->contains('id', $disciplinaId);
            });

            $actividadesIds = $actividadesConvocadas->pluck('id')->toArray();
            $totalEventosConvocados = count($actividadesIds);

            // 4. Obtener nómina base de atletas de forma segura
            $atletasNomina = collect();
            try {
                if ($disciplinaId) {
                    $atletasNomina = Atleta::with('persona')
                        ->whereHas('disciplinas', function ($q) use ($disciplinaId) {
                            $q->where('disciplina_id', $disciplinaId);
                        })
                        ->get();
                }
                if ($atletasNomina->isEmpty()) {
                    $atletasNomina = Atleta::with('persona')->take(40)->get();
                }
            } catch (\Throwable $e) {
                $atletasNomina = collect();
            }

            // 5. Asistencias pasadas por el entrenador en las actividades convocadas
            $asistencias = Asistencia::with([
                'actividad',
                'detalles.atleta.persona',
            ])
            ->where('entrenador_id', $entrenador->id)
            ->whereIn('actividad_id', $actividadesIds)
            ->get();

            $eventosAsistidos = $asistencias->count();
            $totalComunidadExterna = (int) $asistencias->sum('cantidad_externos');

            // 6. Consolidación de atletas con nullsafe en todas las propiedades
            $historialAtletas = [];
            foreach ($atletasNomina as $atleta) {
                $p = $atleta->persona;
                $historialAtletas[$atleta->id] = [
                    'atleta_id'       => $atleta->id,
                    'nombre'          => trim(($p?->nombre ?? 'Atleta') . ' ' . ($p?->apellido ?? '')),
                    'cedula'          => $p?->cedula ?? 'S/C',
                    'foto_perfil_url' => !empty($p?->foto_perfil) ? asset('storage/' . $p->foto_perfil) : null,
                    'presentes'       => 0,
                    'ausentes'        => 0,
                    'justificados'    => 0,
                    'total_eventos'   => 0,
                    'porcentaje'      => 0,
                    'ultima_nota'     => null,
                ];
            }

            // Estructura de 12 meses para tendencias
            $mesesNombres = [
                1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
                7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
            ];
            $asistenciaPorMes = [];
            for ($m = 1; $m <= 12; $m++) {
                $asistenciaPorMes[$m] = [
                    'mes_numero' => $m,
                    'mes'        => $mesesNombres[$m],
                    'presentes'  => 0,
                    'total'      => 0,
                    'porcentaje' => 0,
                ];
            }

            $totalPasesRegistrados = 0;
            $totalPasesPresente = 0;

            foreach ($asistencias as $asistencia) {
                $fechaRef = $asistencia->actividad?->fecha_inicio ?? $asistencia->created_at;
                $mesNum = $fechaRef ? Carbon::parse($fechaRef)->month : Carbon::now()->month;

                if ($asistencia->detalles) {
                    foreach ($asistencia->detalles as $detalle) {
                        $atletaId = $detalle->atleta_id;
                        $persona = $detalle->atleta?->persona;

                        $esPresente = ($detalle->estatus === 'Presente');
                        $esAusente = ($detalle->estatus === 'Ausente');
                        $esJustificado = ($detalle->estatus === 'Justificado');

                        $totalPasesRegistrados++;
                        if ($esPresente) {
                            $totalPasesPresente++;
                        }

                        if (isset($asistenciaPorMes[$mesNum])) {
                            $asistenciaPorMes[$mesNum]['total']++;
                            if ($esPresente) {
                                $asistenciaPorMes[$mesNum]['presentes']++;
                            }
                        }

                        if (!isset($historialAtletas[$atletaId])) {
                            $historialAtletas[$atletaId] = [
                                'atleta_id'       => $atletaId,
                                'nombre'          => trim(($persona?->nombre ?? 'Atleta') . ' ' . ($persona?->apellido ?? '')),
                                'cedula'          => $persona?->cedula ?? 'S/C',
                                'foto_perfil_url' => !empty($persona?->foto_perfil) ? asset('storage/' . $persona->foto_perfil) : null,
                                'presentes'       => 0,
                                'ausentes'        => 0,
                                'justificados'    => 0,
                                'total_eventos'   => 0,
                                'porcentaje'      => 0,
                                'ultima_nota'     => null,
                            ];
                        }

                        $historialAtletas[$atletaId]['total_eventos']++;
                        if ($esPresente) {
                            $historialAtletas[$atletaId]['presentes']++;
                        } elseif ($esAusente) {
                            $historialAtletas[$atletaId]['ausentes']++;
                        } elseif ($esJustificado) {
                            $historialAtletas[$atletaId]['justificados']++;
                            if (!empty($detalle->nota_justificacion)) {
                                $historialAtletas[$atletaId]['ultima_nota'] = $detalle->nota_justificacion;
                            }
                        }
                    }
                }
            }

            foreach ($historialAtletas as &$item) {
                $item['porcentaje'] = $item['total_eventos'] > 0
                    ? round(($item['presentes'] / $item['total_eventos']) * 100, 1)
                    : 0;
            }
            unset($item);

            foreach ($asistenciaPorMes as &$mesData) {
                $mesData['porcentaje'] = $mesData['total'] > 0
                    ? round(($mesData['presentes'] / $mesData['total']) * 100, 1)
                    : 0;
            }
            unset($mesData);

            // 7. Rankings y métricas finales
            $topAtletas = collect($historialAtletas)
                ->where('total_eventos', '>', 0)
                ->sortByDesc(function ($a) {
                    return ($a['porcentaje'] * 1000) + $a['presentes'];
                })
                ->values()
                ->take(10)
                ->toArray();

            $alertasInasistencia = collect($historialAtletas)
                ->filter(function ($a) {
                    return ($a['ausentes'] + $a['justificados']) > 0;
                })
                ->sortByDesc('ausentes')
                ->values()
                ->take(10)
                ->toArray();

            $cumplimientoEntrenador = $totalEventosConvocados > 0
                ? round(($eventosAsistidos / $totalEventosConvocados) * 100, 1)
                : 0;

            $tasaAsistenciaGlobal = $totalPasesRegistrados > 0
                ? round(($totalPasesPresente / $totalPasesRegistrados) * 100, 1)
                : 0;

            return response()->json([
                'success' => true,
                'data'    => [
                    'agenda' => [
                        'id'   => $agenda->id,
                        'anio' => $agenda->anio,
                    ],
                    'entrenador' => [
                        'id'         => $entrenador->id,
                        'disciplina' => $nombreDisciplina,
                    ],
                    'resumen' => [
                        'total_eventos_convocados' => $totalEventosConvocados,
                        'eventos_asistidos'        => $eventosAsistidos,
                        'cumplimiento_entrenador'  => $cumplimientoEntrenador,
                        'total_atletas_nomina'     => count($historialAtletas),
                        'tasa_asistencia_global'   => $tasaAsistenciaGlobal,
                        'total_comunidad_externa'  => $totalComunidadExterna,
                    ],
                    'top_atletas'          => $topAtletas,
                    'alertas_inasistencia' => $alertasInasistencia,
                    'asistencia_mensual'   => array_values($asistenciaPorMes),
                ],
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Error en EstadisticasAgendaEntrenadorController: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al calcular las estadísticas: ' . $e->getMessage(),
                'error'   => $e->getMessage(),
                'file'    => basename($e->getFile()),
                'line'    => $e->getLine(),
            ], 500);
        }
    }
}