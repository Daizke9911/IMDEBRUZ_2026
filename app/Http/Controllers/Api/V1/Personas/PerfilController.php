<?php

namespace App\Http\Controllers\Api\V1\Personas;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\Prefijo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $persona = Persona::with([
            'nacionalidad',
            'genero',
            'comunidad.parroquia',
            'telefono.prefijo',
            'atleta.disciplinas',
            'atleta.escuelasClubes',
            'atleta.entrenadores.persona',
            'atleta.academia.institucion',
            'atleta.morfologico',
            'atleta.representantes.persona.telefono.prefijo',
            'entrenador.disciplina',
            'entrenador.lugaresDeTrabajo',
        ])->find($user->persona_id);

        if (!$persona) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró la información de la persona asociada.',
            ], 404);
        }

        $relacionTelefono = $persona->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        $codigoOperadora = $telefonoPrincipal?->prefijo?->codigo_operadora ?? '';
        $roles = $user->getRoleNames()->map(fn($r) => strtolower($r));

        $nombreNacionalidad = strtoupper($persona->nacionalidad?->nombre_nacionalidad ?? 'V');
        $cedulaCompleta = $nombreNacionalidad . '-' . $persona->cedula;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $persona->id,
                'nombre' => $persona->nombre,
                'apellido' => $persona->apellido,
                'cedula' => $persona->cedula,
                'nombre_nacionalidad' => $nombreNacionalidad,
                'cedula_completa'     => $cedulaCompleta,
                'correo' => $persona->correo,
                'direccion' => $persona->direccion,
                'fecha_nacimiento' => $persona->fecha_nacimiento?->format('Y-m-d'),
                'genero' => $persona->genero->nombre_genero ?? null,
                'comunidad' => $persona->comunidad->comunidad ?? null,
                'parroquia' => $persona->comunidad->parroquia->parroquia ?? null,
                'foto_perfil' => $persona->foto_perfil,
                'foto_perfil_url' => $persona->foto_perfil ? asset('storage/' . $persona->foto_perfil) : null,
                'telefono' => [
                    'prefijo_id' => $telefonoPrincipal?->prefijo_id,
                    'prefijo' => $codigoOperadora,
                    'numero' => $telefonoPrincipal?->numero !== null ? (string) $telefonoPrincipal->numero : '',
                    'completo' => $telefonoPrincipal ? $codigoOperadora . $telefonoPrincipal->numero : null,
                ],
                'roles' => $roles,
                'es_atleta' => $roles->contains('atleta') || !is_null($persona->atleta),
                'es_entrenador' => $roles->contains('entrenador') || !is_null($persona->entrenador),
                
                'atleta' => $persona->atleta ? [
                    'id' => $persona->atleta->id,
                    'observaciones' => $persona->atleta->observaciones,
                    'disciplinas' => $persona->atleta->disciplinas->pluck('nombre_disciplina')->filter()->values(),
                    // Corrección del nombre de columna nombre_escuela
                    'clubes' => $persona->atleta->escuelasClubes->map(function ($club) {
                        return $club->nombre_escuela ?? $club->nombre_escuela_club;
                    })->filter()->values(),
                    'entrenadores' => $persona->atleta->entrenadores->map(function ($ent) {
                        return trim(($ent->persona->nombre ?? '') . ' ' . ($ent->persona->apellido ?? ''));
                    })->filter()->values(),
                    // Información Académica
                    'academia' => $persona->atleta->academia ? [
                        'institucion' => $persona->atleta->academia->institucion->nombre_escuela ?? 'No especificada',
                        'nivel_academico' => $persona->atleta->academia->nivel_academico ? ucfirst($persona->atleta->academia->nivel_academico) : null,
                        'grado' => $persona->atleta->academia->grado,
                        'turno' => $persona->atleta->academia->turno ? ucfirst($persona->atleta->academia->turno) : null,
                    ] : null,
                    // Morfología y Salud
                    'morfologico' => $persona->atleta->morfologico ? [
                        'tipo_sangre' => $persona->atleta->morfologico->tipo_sangre,
                        'lateralidad' => $persona->atleta->morfologico->lateralidad,
                        'talla_zapato' => $persona->atleta->morfologico->talla_zapato,
                        'talla_mono' => $persona->atleta->morfologico->talla_mono,
                        'talla_franela' => $persona->atleta->morfologico->talla_franela,
                        'talla_short' => $persona->atleta->morfologico->talla_short,
                        'talla_chaqueta' => $persona->atleta->morfologico->talla_chaqueta,
                        'alergico_medicamentos' => (bool) $persona->atleta->morfologico->alergico_medicamentos,
                        'especificacion_alergia' => $persona->atleta->morfologico->especificacion_alergia,
                    ] : null,
                    // Representantes y Familiares
                    'representantes' => $persona->atleta->representantes->map(function ($rep) {
                        $p = $rep->persona;
                        $tel = $p?->telefono;
                        $telPrinc = $tel instanceof \Illuminate\Support\Collection ? $tel->first() : $tel;
                        $telCompleto = ($telPrinc && $telPrinc->prefijo)
                            ? '0' . $telPrinc->prefijo->codigo_operadora . '-' . $telPrinc->numero
                            : ($telPrinc?->numero ? (string)$telPrinc->numero : null);

                        return [
                            'id' => $rep->id,
                            'nombre' => trim(($p?->nombre ?? '') . ' ' . ($p?->apellido ?? '')),
                            'cedula' => $p?->cedula ? 'V-' . $p->cedula : 'Sin cédula',
                            'parentesco' => $rep->pivot?->parentesco ?? 'Representante',
                            'es_representante_legal' => (bool) ($rep->pivot?->es_representante_legal ?? false),
                            'telefono' => $telCompleto ?? 'No registrado',
                            'profesion_oficio' => $rep->profesion_oficio,
                        ];
                    })->values(),
                ] : null,

                'entrenador' => $persona->entrenador ? [
                    'id' => $persona->entrenador->id,
                    'experiencia_anios' => $persona->entrenador->experiencia_anios,
                    'fecha_ingreso' => $persona->entrenador->fecha_ingreso?->format('Y-m-d'),
                    'certificaciones' => $persona->entrenador->certificaciones,
                    'disciplina' => $persona->entrenador->disciplina->nombre_disciplina ?? 'No asignada',
                    'sedes' => $persona->entrenador->lugaresDeTrabajo->map(function ($sede) {
                        return $sede->nombre_escuela ?? $sede->nombre_escuela_club;
                    })->filter()->values(),
                ] : null,
            ],
            'prefijos_disponibles' => Prefijo::select('id', 'codigo_operadora', 'nombre_operadora')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'prefijo' => $item->codigo_operadora,
                    'operadora' => $item->nombre_operadora,
                ];
            }),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $persona = Persona::findOrFail($user->persona_id);

        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'email',
                Rule::unique('personas', 'correo')->ignore($persona->id)->withoutTrashed(),
            ],
            'direccion' => ['nullable', 'string', 'max:150'],
            'prefijo_id' => ['nullable', 'exists:prefijos,id'],
            'telefono' => ['nullable', 'numeric', 'digits_between:6,8'],
            'foto_perfil' => ['nullable', 'image', 'max:3072'], // Máximo 3MB
            'observaciones_atleta' => ['nullable', 'string', 'max:500'],
            'experiencia_anios' => ['nullable', 'integer', 'min:0', 'max:60'],
            'certificaciones' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($persona, $request) {
            // Guardar nueva foto de perfil si se envía
            if ($request->hasFile('foto_perfil')) {
                if ($persona->foto_perfil && Storage::disk('public')->exists($persona->foto_perfil)) {
                    Storage::disk('public')->delete($persona->foto_perfil);
                }
                $rutaFoto = $request->file('foto_perfil')->store('fotos_perfil', 'public');
                $persona->foto_perfil = $rutaFoto;
            }

            $persona->update([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'correo' => $request->correo,
                'direccion' => $request->direccion,
            ]);

            if ($request->filled('telefono') && $request->filled('prefijo_id')) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id],
                    [
                        'prefijo_id' => $request->prefijo_id,
                        'numero' => $request->telefono,
                    ]
                );
            } elseif (!$request->filled('telefono')) {
                $persona->telefono()->delete();
            }

            if ($persona->atleta && $request->has('observaciones_atleta')) {
                $persona->atleta->update([
                    'observaciones' => $request->observaciones_atleta,
                ]);
            }

            if ($persona->entrenador && ($request->has('experiencia_anios') || $request->has('certificaciones'))) {
                $persona->entrenador->update([
                    'experiencia_anios' => $request->experiencia_anios ?? $persona->entrenador->experiencia_anios,
                    'certificaciones' => $request->certificaciones ?? $persona->entrenador->certificaciones,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Perfil actualizado correctamente.',
        ]);
    }
}