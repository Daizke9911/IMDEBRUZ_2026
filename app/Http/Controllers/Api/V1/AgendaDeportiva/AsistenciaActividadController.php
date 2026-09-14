<?php

namespace App\Http\Controllers\Api\V1\AgendaDeportiva;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Asistencia;
use App\Models\Atleta;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class AsistenciaActividadController extends Controller
{
    /**
     * Devuelve los datos necesarios para renderizar la planilla de asistencia:
     * información del evento, estado de la ventana temporal, atletas de la disciplina
     * del entrenador y si ya existe un registro previo de este entrenador.
     *
     * GET /api/v1/agenda-deportiva/actividades/{id}/asistencia-formulario
     */
    public function formulario(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user()->load(['persona.entrenador.disciplina']);
            $entrenador = $user->persona?->entrenador;

            if (!$entrenador) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario autenticado no tiene un perfil de entrenador asociado.',
                ], 403);
            }

            $actividad = Actividad::with(['disciplinas', 'agendaAnual'])->find($id);

            if (!$actividad) {
                return response()->json([
                    'success' => false,
                    'message' => 'Actividad no encontrada.',
                ], 404);
            }

            if (!$actividad->requiere_asistencia) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta actividad no tiene habilitado el control de asistencia.',
                ], 422);
            }

            // Validación de ventana de tiempo
            $hoy = Carbon::today();
            $fechaInicio = $actividad->fecha_inicio ? Carbon::parse($actividad->fecha_inicio)->startOfDay() : null;
            $fechaFin = $actividad->fecha_fin ? Carbon::parse($actividad->fecha_fin)->endOfDay() : ($fechaInicio ? $fechaInicio->copy()->endOfDay() : null);

            $estadoAsistencia = 'Programado';
            if (!$fechaInicio || $hoy->lt($fechaInicio)) {
                $estadoAsistencia = 'Programado';
            } elseif ($hoy->between($fechaInicio, $fechaFin)) {
                $estadoAsistencia = 'Abierto';
            } else {
                $estadoAsistencia = 'Cerrado';
            }

            // Verificar si la disciplina del entrenador está autorizada en la actividad
            $disciplinaId = $entrenador->disciplina_id;
            $disciplinasAutorizadas = $actividad->disciplinas->pluck('id')->toArray();

            if (!empty($disciplinasAutorizadas) && $disciplinaId && !in_array($disciplinaId, $disciplinasAutorizadas)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tu disciplina deportiva no está convocada para esta actividad.',
                ], 403);
            }

            // Buscar si este entrenador ya pasó lista anteriormente
            $asistenciaPrevia = Asistencia::with('detalles')
                ->where('actividad_id', $actividad->id)
                ->where('entrenador_id', $entrenador->id)
                ->first();

            // Atletas convocados según la disciplina del entrenador
            $atletas = Atleta::with('persona')
                ->whereHas('persona')
                ->whereHas('entrenadores', function ($q) use ($entrenador) {
                    $q->where('entrenadores.id', $entrenador->id);
                })
                ->when($disciplinaId, function ($query) use ($disciplinaId) {
                    $query->where(function ($q) use ($disciplinaId) {
                        if (Schema::hasColumn('atletas', 'disciplina_id')) {
                            $q->where('disciplina_id', $disciplinaId);
                        }
                        $q->orWhereHas('disciplinas', function ($sub) use ($disciplinaId) {
                            $sub->where('disciplinas.id', $disciplinaId);
                        });
                    });
                })
                ->get()
                ->sortBy(fn($a) => $a->persona->nombre ?? '')
                ->values()
                ->map(function ($atleta) use ($asistenciaPrevia) {
                    $detallePrevio = $asistenciaPrevia?->detalles->firstWhere('atleta_id', $atleta->id);

                    return [
                        'atleta_id'         => $atleta->id,
                        'nombre'            => $atleta->persona->nombre ?? '',
                        'apellido'          => $atleta->persona->apellido ?? '',
                        'cedula'            => $atleta->persona->cedula ?? 'S/C',
                        'foto_perfil_url'   => $atleta->persona->foto_perfil ? asset('storage/' . $atleta->persona->foto_perfil) : null,
                        'estatus'           => $detallePrevio ? $detallePrevio->estatus : 'Ausente',
                        'nota_justificacion'=> $detallePrevio ? $detallePrevio->nota_justificacion : null,
                    ];
                });

            return response()->json([
                'success' => true,
                'data'    => [
                    'actividad' => [
                        'id'               => $actividad->id,
                        'titulo'           => $actividad->titulo,
                        'fecha_inicio'     => $actividad->fecha_inicio?->format('Y-m-d'),
                        'fecha_fin'        => $actividad->fecha_fin?->format('Y-m-d'),
                        'estadoAsistencia' => $estadoAsistencia,
                    ],
                    'entrenador' => [
                        'id'         => $entrenador->id,
                        'nombre'     => trim(($user->persona->nombre ?? '') . ' ' . ($user->persona->apellido ?? '')),
                        'disciplina' => $entrenador->disciplina->nombre_disciplina ?? 'General',
                    ],
                    'ya_registrado'      => (bool) $asistenciaPrevia,
                    'cantidad_externos'  => $asistenciaPrevia?->cantidad_externos ?? 0,
                    'atletas'            => $atletas,
                ],
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar formulario de asistencia.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Guarda o actualiza la asistencia y los pases de lista de los atletas.
     *
     * POST /api/v1/agenda-deportiva/actividades/{id}/asistencia
     */
    public function guardar(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'cantidad_externos'             => 'required|integer|min:0',
            'atletas'                       => 'required|array|min:1',
            'atletas.*.atleta_id'           => 'required|integer|exists:atletas,id',
            'atletas.*.estatus'             => 'required|string|in:Presente,Ausente,Justificado',
            'atletas.*.nota_justificacion'  => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos en el formulario de asistencia.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = $request->user()->load(['persona.entrenador']);
            $entrenador = $user->persona?->entrenador;

            if (!$entrenador) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario autenticado no posee permisos de entrenador.',
                ], 403);
            }

            $actividad = Actividad::with('agendaAnual')->findOrFail($id);

            if (!$actividad->requiere_asistencia) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta actividad no admite toma de asistencia.',
                ], 422);
            }

            // Validar que el evento esté en fecha activa
            $hoy = Carbon::today();
            $fechaInicio = $actividad->fecha_inicio ? Carbon::parse($actividad->fecha_inicio)->startOfDay() : null;
            $fechaFin = $actividad->fecha_fin ? Carbon::parse($actividad->fecha_fin)->endOfDay() : ($fechaInicio ? $fechaInicio->copy()->endOfDay() : null);

            if ($fechaInicio && $hoy->lt($fechaInicio)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes registrar asistencia antes de la fecha de inicio del evento.',
                ], 422);
            }

            if ($fechaFin && $hoy->gt($fechaFin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El periodo para tomar asistencia en esta actividad ya ha culminado.',
                ], 422);
            }

            DB::beginTransaction();

            // 1. Cabecera de Asistencia (updateOrCreate por entrenador y actividad)
            $asistencia = Asistencia::updateOrCreate(
                [
                    'actividad_id'  => $actividad->id,
                    'entrenador_id' => $entrenador->id,
                ],
                [
                    'cantidad_externos' => $request->input('cantidad_externos', 0),
                ]
            );

            // 2. Reemplazo atómico de los detalles de atletas
            $asistencia->detalles()->delete();

            $detallesInsertar = [];
            foreach ($request->input('atletas') as $atletaData) {
                $detallesInsertar[] = [
                    'asistencia_id'     => $asistencia->id,
                    'atleta_id'         => $atletaData['atleta_id'],
                    'estatus'           => $atletaData['estatus'],
                    'nota_justificacion'=> $atletaData['estatus'] === 'Justificado' ? ($atletaData['nota_justificacion'] ?? null) : null,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
            }

            $asistencia->detalles()->createMany($detallesInsertar);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Asistencia guardada exitosamente.',
                'data'    => [
                    'asistencia_id'     => $asistencia->id,
                    'total_registrados' => count($detallesInsertar),
                    'cantidad_externos' => $asistencia->cantidad_externos,
                ],
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al guardar la asistencia.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}