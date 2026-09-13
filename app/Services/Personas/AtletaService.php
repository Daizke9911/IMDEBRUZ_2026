<?php

namespace App\Services\Personas;

use App\Models\Atleta;
use App\Models\Persona;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Representante;
use App\Models\AtletaAcademia;
use App\Models\AtletaMorfologico;
use App\Models\EscuelasClubes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AtletaService
{
    /**
     * Obtener listado paginado de atletas con filtros, ordenamiento y transformaciones.
     *
     * @param array $filtros
     * @return LengthAwarePaginator
     */

    public function listarAtletas(array $filtros = []): LengthAwarePaginator
    {
        $query = Persona::with([
                'telefono.prefijo',
                'nacionalidad',
                'genero',
                'atleta.disciplinas',
                'atleta.escuelasClubes:id,nombre_escuela',
                'user' => fn($q) => $q->withTrashed()
            ])
            ->has('atleta');

        $entrenadorId = $filtros['entrenador_id'] ?? null;

        if (!empty($entrenadorId)) {
            $query->whereHas('atleta.entrenadores', function ($q) use ($entrenadorId) {
                $q->where('entrenadores.id', $entrenadorId);
            });
        }

        if (!empty($filtros['search'])) {
            $termino = $filtros['search'];
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'ILIKE', "%{$termino}%")
                ->orWhere('apellido', 'ILIKE', "%{$termino}%")
                ->orWhere('cedula', 'ILIKE', "%{$termino}%")
                ->orWhereHas('atleta.disciplinas', fn($dq) => $dq->where('nombre_disciplina', 'ILIKE', "%{$termino}%"));
            });
        }

        $sortField = $filtros['sortField'] ?? 'id';
        $sortDirection = $filtros['sortDirection'] ?? 'desc';

        if ($sortField === 'disciplinas') {
            $query->orderBy(
                DB::table('disciplina_atletas')
                    ->join('atletas', 'disciplina_atletas.atleta_id', '=', 'atletas.id')
                    ->whereColumn('atletas.persona_id', 'personas.id')
                    ->selectRaw('count(*)'),
                $sortDirection
            );
        } elseif ($sortField !== 'edad') {
            $query->orderBy($sortField, $sortDirection);
        }

        $atletas = $query->get();

        $clubEntrenador = $this->obtenerClubEntrenador($entrenadorId);

        $atletas->transform(function ($persona) use ($clubEntrenador) {
            $edad = $persona->fecha_nacimiento ? Carbon::parse($persona->fecha_nacimiento)->age : 0;
            $persona->es_mayor_12 = $edad > 12;
            $persona->edad = $edad;

            $user = $persona->user;
            $persona->estado_sin_usuario = !$user || $user->trashed() || !$user->hasAnyRole('atleta');
            $persona->estado_en_espera = $user && !$user->trashed() && $user->hasAnyRole('atleta')
                                        && !$user->cambiar_contrasena
                                        && $user->created_at->diffInDays(now()) <= 2;
            $persona->estado_expirado = $user && !$user->trashed() && $user->hasAnyRole('atleta')
                                        && !$user->cambiar_contrasena
                                        && $user->created_at->diffInDays(now()) > 2;
            $persona->estado_activo = !$persona->estado_sin_usuario && !$persona->estado_en_espera && !$persona->estado_expirado;

            $telefonoPrincipal = $persona->telefono->first();
            $persona->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
                ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero
                : 'No registrado';

            $clubVinculado = null;
            if ($clubEntrenador && $persona->atleta && $persona->atleta->escuelasClubes) {
                $enClub = $persona->atleta->escuelasClubes->firstWhere('id', $clubEntrenador->id);
                if ($enClub) {
                    $clubVinculado = [
                        'id' => $enClub->id,
                        'nombre' => $enClub->nombre_escuela,
                    ];
                }
            }
            $persona->club_vinculado = $clubVinculado;

            return $persona;
        });

        if ($sortField === 'edad') {
            $atletas = $sortDirection === 'asc'
                ? $atletas->sortBy('edad')
                : $atletas->sortByDesc('edad');
            $atletas = $atletas->values();
        }

        if (!empty($filtros['estatus'])) {
            $estatus = $filtros['estatus'];
            $atletas = $atletas->filter(function ($persona) use ($estatus) {
                if (!$persona->es_mayor_12) return false;
                return match ($estatus) {
                    'activo'     => $persona->estado_activo,
                    'en_espera'  => $persona->estado_en_espera,
                    'sin_usuario'=> $persona->estado_sin_usuario,
                    'expirado'   => $persona->estado_expirado,
                    default      => true,
                };
            });
        }

        $perPage = $filtros['perPage'] ?? 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = $atletas->forPage($page, $perPage);
        return (new LengthAwarePaginator(
            $items,
            $atletas->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        ))->onEachSide(0);
    }

    /**
     * Obtener un atleta completo con todas sus relaciones y atributos calculados.
     *
     * @param int $id ID de la persona (atleta)
     * @return Persona
     */
    public function obtenerAtleta(int $id): Persona
    {
        $atleta = Persona::with([
                'telefono.prefijo',
                'nacionalidad',
                'genero',
                'comunidad.parroquia',
                'atleta.disciplinas',
                'atleta.escuelasClubes',
                'atleta.entrenadores.persona',
                'atleta.entrenadores.disciplina',
                'atleta.academia.institucion',
                'atleta.morfologico',
                'atleta.representantes.persona.telefono.prefijo',
                'user' => fn($q) => $q->withTrashed()
            ])
            ->whereHas('atleta')
            ->findOrFail($id);

        // Edad
        $edad = $atleta->fecha_nacimiento ? Carbon::parse($atleta->fecha_nacimiento)->age : 0;
        $atleta->es_mayor_12 = $edad > 12;
        $atleta->edad = $edad;

        // Estado del usuario
        $user = $atleta->user;
        $atleta->sin_cuenta = $user === null;
        $atleta->cuenta_suspendida = $user && $user->trashed();
        $atleta->sin_rol_atleta = $user && !$user->trashed() && !$user->hasRole('atleta');
        $atleta->primer_inicio = $user && !$user->trashed() && $user->hasRole('atleta') && !$user->cambiar_contrasena;

        // Teléfono formateado
        $telefonoPrincipal = $atleta->telefono instanceof Collection ? $atleta->telefono->first() : $atleta->telefono;
        $atleta->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero
            : 'No registrado';

        return $atleta;
    }

    /**
     * Registrar un nuevo atleta en el sistema.
     * 
     * @param array $data Datos del atleta (estructura similar a la del formulario, ya validados)
     * @return Atleta
     * @throws \Exception
     */
    public function registrarAtleta(array $data): Atleta
    {
        // Normalizar clave personaId -> persona_id (para compatibilidad con Livewire)
        if (isset($data['personaId']) && !isset($data['persona_id'])) {
            $data['persona_id'] = $data['personaId'];
        }

        return DB::transaction(function () use ($data) {
            // 1. Crear o actualizar Persona
            $personaAtleta = $this->crearOActualizarPersona($data);

            // 2. Guardar teléfono del atleta
            $this->guardarTelefonoAtleta($personaAtleta, $data);

            // 3. Crear cuenta de usuario (si aplica)
            $this->crearCuentaUsuario($personaAtleta, $data);

            // 4. Crear registro de Atleta
            $atleta = Atleta::create([
                'persona_id' => $personaAtleta->id,
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            // 5. Asignar club (relación muchos a muchos)
            if (!empty($data['escuela_club_id'])) {
                $atleta->escuelasClubes()->sync([$data['escuela_club_id']]);
            }

            // 6. Sincronizar disciplinas
            if (!empty($data['disciplinas_atleta'])) {
                $atleta->disciplinas()->sync($data['disciplinas_atleta']);
            }

            // 7. Sincronizar entrenadores con sus roles
            if (!empty($data['entrenadores_atleta'])) {
                $entrenadoresSync = [];
                foreach ($data['entrenadores_atleta'] as $ent) {
                    if (!empty($ent['entrenador_id'])) {
                        $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Principal'];
                    }
                }
                $atleta->entrenadores()->sync($entrenadoresSync);
            }

            // 8. Datos académicos
            if (empty($data['omitir_academia']) && !empty($data['institucion_id'])) {
                AtletaAcademia::create([
                    'atleta_id' => $atleta->id,
                    'nivel_academico' => $data['nivel_academico'] ?? null,
                    'institucion_id' => $data['institucion_id'],
                    'grado' => $data['grado'] ?? null,
                    'turno' => $data['turno'] ?? null,
                ]);
            }

            // 9. Representantes
            if (empty($data['omitir_socioeconomico']) && !empty($data['representantes_atleta'])) {
                foreach ($data['representantes_atleta'] as $repInput) {
                    
                    // Si la fila del representante está vacía, la ignoramos.
                    if (empty($repInput['nombre'])) {
                        continue;
                    }

                    $repPersona = $this->crearOActualizarRepresentante($repInput);
                    $this->guardarTelefonoRepresentante($repPersona, $repInput);

                    $representante = Representante::firstOrCreate(
                        ['persona_id' => $repPersona->id],
                        ['profesion_oficio' => $repInput['profesion_oficio'] ?? null]
                    );

                    $atleta->representantes()->attach($representante->id, [
                        'parentesco' => $repInput['parentesco'],
                        'es_representante_legal' => $repInput['es_representante_legal'] ?? false,
                    ]);
                }
            }

            // 10. Datos morfológicos
            if (empty($data['omitir_morfologia'])) {
                AtletaMorfologico::create([
                    'atleta_id' => $atleta->id,
                    'tipo_sangre' => $data['tipo_sangre'] ?? null,
                    'lateralidad' => $data['lateralidad'] ?? null,
                    'talla_zapato' => $data['talla_zapato'] ?? null,
                    'talla_mono' => $data['talla_mono'] ?? null,
                    'talla_franela' => $data['talla_franela'] ?? null,
                    'talla_short' => $data['talla_short'] ?? null,
                    'talla_chaqueta' => $data['talla_chaqueta'] ?? null,
                    'alergico_medicamentos' => $data['alergico_medicamentos'] ?? false,
                    'especificacion_alergia' => $data['alergico_medicamentos'] ? ($data['especificacion_alergia'] ?? null) : null,
                ]);
            }

            return $atleta;
        });
    }

    /**
     * Actualizar un atleta existente con todas sus relaciones.
     *
     * @param int $personaId (ID de la persona)
     * @param array $data Datos a actualizar (validados)
     * @return Persona
     * @throws \Exception
     */
    public function actualizarAtleta(int $personaId, array $data): Persona
    {
        return DB::transaction(function () use ($personaId, $data) {
            $persona = Persona::with([
                'atleta.escuelasClubes',
                'atleta.disciplinas',
                'atleta.entrenadores',
                'atleta.academia',
                'atleta.morfologico',
                'atleta.representantes'
            ])->findOrFail($personaId);

            // 1. Actualizar datos básicos de la persona
            $datosPersona = [
                'nacionalidad_id' => $data['nacionalidad_id'] ?? null,
                'cedula'          => $data['cedula'] ?? null,
                'nombre'          => $data['nombre'],
                'apellido'        => $data['apellido'],
                'correo'          => $data['correo'] ?? null,
                'fecha_nacimiento'=> $data['fecha_nacimiento'],
                'genero_id'       => $data['genero_id'] ?? null,
                'comunidad_id'    => $data['comunidad_id'] ?? null,
                'direccion'       => $data['direccion'] ?? null,
            ];

            $foto = $data['foto_perfil_nueva'] ?? $data['foto_perfil'] ?? null;
            if ($foto instanceof \Illuminate\Http\UploadedFile) {
                $rutaFoto = $foto->store('fotos_perfil', 'public');
                $datosPersona['foto_perfil'] = $rutaFoto;
            }

            if (isset($data['foto_perfil_nueva']) && $data['foto_perfil_nueva'] instanceof \Illuminate\Http\UploadedFile) {
                $rutaFoto = $data['foto_perfil_nueva']->store('fotos_perfil', 'public');
                $datosPersona['foto_perfil'] = $rutaFoto;
            }
            $persona->update($datosPersona);

            // Teléfono
            if (!empty($data['telefono']) && !empty($data['prefijo_id'])) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id],
                    ['prefijo_id' => $data['prefijo_id'], 'numero' => $data['telefono']]
                );
            } else {
                $persona->telefono()->delete();
            }

            // 2. Datos deportivos
            $persona->atleta->update([
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            // Club: solo sincronizar si vino explícitamente en el payload
            if (array_key_exists('escuela_club_id', $data)) {
                $persona->atleta->escuelasClubes()->sync(
                    !empty($data['escuela_club_id']) ? [$data['escuela_club_id']] : []
                );
            }

            // Disciplinas: solo sincronizar si vino en el payload
            if (array_key_exists('disciplinas_atleta', $data)) {
                $persona->atleta->disciplinas()->sync($data['disciplinas_atleta'] ?? []);
            }

            // Entrenadores: evita desvincular al entrenador si el formulario móvil no envió la relación
            if (array_key_exists('entrenadores_atleta', $data)) {
                $entrenadoresSync = [];
                foreach ($data['entrenadores_atleta'] ?? [] as $ent) {
                    if (!empty($ent['entrenador_id'])) {
                        $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Principal'];
                    }
                }
                $persona->atleta->entrenadores()->sync($entrenadoresSync);
            }

            // 3. Academia
            if (!empty($data['nivel_academico'])) {
                $persona->atleta->academia()->updateOrCreate(
                    ['atleta_id' => $persona->atleta->id],
                    [
                        'nivel_academico' => $data['nivel_academico'],
                        'institucion_id'  => $data['institucion_id'] ?? null,
                        'grado'           => $data['grado'] ?? null,
                        'turno'           => $data['turno'] ?? null,
                    ]
                );
            } elseif (array_key_exists('omitir_academia', $data) && $data['omitir_academia']) {
                $persona->atleta->academia()->delete();
            }

            // 4. Representantes (único bloque protegido)
            if (array_key_exists('representantes_atleta', $data)) {
                $representantesSync = [];
                foreach ($data['representantes_atleta'] ?? [] as $repInput) {
                    if (!empty($repInput['nombre'])) {
                        $repPersona = null;

                        if (!empty($repInput['cedula'])) {
                            $repPersona = Persona::withTrashed()->where('cedula', $repInput['cedula'])->first();
                        }
                        if (!$repPersona && !empty($repInput['personaId'])) {
                            $repPersona = Persona::withTrashed()->find($repInput['personaId']);
                        }

                        if (!$repPersona) {
                            $repPersona = new Persona();
                        } elseif ($repPersona->trashed()) {
                            $repPersona->restore();
                        }

                        $repPersona->fill([
                            'nacionalidad_id' => $repInput['nacionalidad_id'] ?? null,
                            'cedula'          => $repInput['cedula'] ?? null,
                            'nombre'          => $repInput['nombre'],
                            'apellido'        => $repInput['apellido'],
                        ]);
                        $repPersona->save();

                        if (!empty($repInput['telefono']) && !empty($repInput['prefijo_id'])) {
                            $repPersona->telefono()->updateOrCreate(
                                ['persona_id' => $repPersona->id],
                                ['prefijo_id' => $repInput['prefijo_id'], 'numero' => $repInput['telefono']]
                            );
                        } else {
                            $repPersona->telefono()->delete();
                        }

                        $representante = Representante::firstOrCreate(
                            ['persona_id' => $repPersona->id],
                            ['profesion_oficio' => $repInput['profesion_oficio'] ?? '']
                        );
                        if ($representante->profesion_oficio !== ($repInput['profesion_oficio'] ?? '')) {
                            $representante->update(['profesion_oficio' => $repInput['profesion_oficio'] ?? '']);
                        }

                        $representantesSync[$representante->id] = [
                            'parentesco'             => $repInput['parentesco'],
                            'es_representante_legal' => !empty($repInput['es_representante_legal']),
                        ];
                    }
                }
                $persona->atleta->representantes()->sync($representantesSync);
            }

            // 5. Morfología
            if (array_key_exists('tipo_sangre', $data) || array_key_exists('talla_zapato', $data)) {
                $persona->atleta->morfologico()->updateOrCreate(
                    ['atleta_id' => $persona->atleta->id],
                    [
                        'tipo_sangre'            => $data['tipo_sangre'] ?? null,
                        'lateralidad'            => $data['lateralidad'] ?? null,
                        'talla_zapato'           => $data['talla_zapato'] ?? null,
                        'talla_mono'             => $data['talla_mono'] ?? null,
                        'talla_franela'          => $data['talla_franela'] ?? null,
                        'talla_short'            => $data['talla_short'] ?? null,
                        'talla_chaqueta'         => $data['talla_chaqueta'] ?? null,
                        'alergico_medicamentos'  => $data['alergico_medicamentos'] ?? false,
                        'especificacion_alergia' => ($data['alergico_medicamentos'] ?? false) ? ($data['especificacion_alergia'] ?? null) : null,
                    ]
                );
            }

            return $persona;
        });
    }

    /**
     * Eliminar un atleta completo y opcionalmente desvincularlo del club.
     */
    public function eliminarAtleta(int $personaId, bool $removerClub = false, ?int $entrenadorId = null): array
    {
        $persona = Persona::with(['user.roles', 'atleta.escuelasClubes'])->findOrFail($personaId);
        $mensaje = '';

        DB::transaction(function () use ($persona, $removerClub, $entrenadorId, &$mensaje) {
            if ($persona->atleta) {
                // Si se solicitó remover del club del entrenador
                if ($removerClub && $entrenadorId) {
                    $club = $this->obtenerClubEntrenador($entrenadorId);
                    if ($club) {
                        $persona->atleta->escuelasClubes()->detach($club->id);
                    }
                }

                $persona->atleta->delete();
            }

            if ($persona->user) {
                $persona->user->removeRole('atleta');
                if ($persona->user->roles()->count() === 0) {
                    $persona->user->delete();
                    $persona->telefono()->delete();
                    $persona->delete();
                    $mensaje = 'Atleta y todos sus accesos han sido eliminados por completo.';
                } else {
                    $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
                    $mensaje = "Perfil de atleta eliminado. El usuario sigue activo con el rol de: {$rolesRestantes}.";
                }
            } else {
                $persona->delete();
                $mensaje = 'Atleta eliminado correctamente del sistema.';
            }

            if ($removerClub) {
                $mensaje .= ' Además, fue desvinculado de su club deportivo.';
            }
        });

        return ['message' => $mensaje];
    }

    protected function crearOActualizarPersona(array $data): Persona
    {
        $rutaFoto = null;
        if (isset($data['foto_perfil']) && $data['foto_perfil'] instanceof \Illuminate\Http\UploadedFile) {
            $rutaFoto = $data['foto_perfil']->store('fotos_perfil', 'public');
        }

        $datosPersona = [
            'nacionalidad_id' => !empty($data['nacionalidad_id']) ? $data['nacionalidad_id'] : null,
            'cedula' => !empty($data['cedula']) ? $data['cedula'] : null,
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'correo' => !empty($data['correo']) ? $data['correo'] : null,
            'fecha_nacimiento' => $data['fecha_nacimiento'],
            'genero_id' => !empty($data['genero_id']) ? $data['genero_id'] : null,
            'comunidad_id' => !empty($data['comunidad_id']) ? $data['comunidad_id'] : null,
            'direccion' => !empty($data['direccion']) ? $data['direccion'] : null,
        ];

        if ($rutaFoto) {
            $datosPersona['foto_perfil'] = $rutaFoto;
        }

        // Si existe persona_id (desde Livewire) o personaId, actualizamos
        $personaId = $data['persona_id'] ?? null;
        if ($personaId) {
            $persona = Persona::withTrashed()->findOrFail($personaId);
            if ($persona->trashed()) {
                $persona->restore();
            }
            $persona->update($datosPersona);
            return $persona;
        }

        return Persona::create($datosPersona);
    }

    protected function guardarTelefonoAtleta(Persona $persona, array $data): void
    {
        if (!empty($data['telefono']) && !empty($data['prefijo_id'])) {
            $persona->telefono()->updateOrCreate(
                ['persona_id' => $persona->id],
                ['prefijo_id' => $data['prefijo_id'], 'numero' => $data['telefono']]
            );
        } elseif (empty($data['telefono']) && empty($data['prefijo_id'])) {
            $persona->telefono()->delete();
        }
    }

    protected function crearCuentaUsuario(Persona $persona, array $data): void
    {
        $crearUsuario = $data['crearUsuario'] ?? false;
        $edad = Carbon::parse($persona->fecha_nacimiento)->age;
        $tieneEdad = $edad > 12;
        $tieneCedula = !empty($persona->cedula);

        if ($crearUsuario && $tieneEdad && $tieneCedula) {
            $user = User::withTrashed()->where('persona_id', $persona->id)->first();
            if (!$user) {
                $user = User::create([
                    'persona_id' => $persona->id,
                    'password' => Hash::make($persona->cedula),
                    'primera_sesion' => false,
                    'cambiar_contrasena' => false,
                ]);
                $user->assignRole('atleta');
            } elseif ($user->trashed()) {
                $user->restore();
                $user->update([
                    'password' => Hash::make($persona->cedula),
                    'cambiar_contrasena' => false,
                    'created_at' => now(),
                ]);
                if (!$user->hasRole('atleta')) {
                    $user->assignRole('atleta');
                }
            } elseif (!$user->hasRole('atleta')) {
                $user->assignRole('atleta');
            }
        }
    }

    protected function crearOActualizarRepresentante(array $repInput): Persona
    {
        $datosRep = [
            'nacionalidad_id' => !empty($repInput['nacionalidad_id']) ? $repInput['nacionalidad_id'] : null,
            'cedula' => !empty($repInput['cedula']) ? $repInput['cedula'] : null,
            'nombre' => $repInput['nombre'],
            'apellido' => $repInput['apellido'],
        ];

        $personaId = $repInput['persona_id'] ?? $repInput['personaId'] ?? null;
        if ($personaId) {
            $persona = Persona::withTrashed()->findOrFail($personaId);
            if ($persona->trashed()) {
                $persona->restore();
            }
            $persona->update($datosRep);
            return $persona;
        }

        return Persona::create($datosRep);
    }

    protected function guardarTelefonoRepresentante(Persona $persona, array $repInput): void
    {
        if (!empty($repInput['telefono']) && !empty($repInput['prefijo_id'])) {
            $persona->telefono()->updateOrCreate(
                ['persona_id' => $persona->id],
                ['prefijo_id' => $repInput['prefijo_id'], 'numero' => $repInput['telefono']]
            );
        } elseif (empty($repInput['telefono']) && empty($repInput['prefijo_id'])) {
            $persona->telefono()->delete();
        }
    }

    /**
     * Revocar el acceso web (rol atleta) de una persona, manteniendo su expediente.
     */
    public function revocarAccesoAtleta(int $personaId): array
    {
        $persona = Persona::with('user.roles')->findOrFail($personaId);
        
        if (!$persona->user) {
            throw new \Exception('Este atleta no tiene cuenta activa.');
        }

        $persona->user->removeRole('atleta');
        $mensaje = 'Acceso revocado. El expediente del atleta se mantiene intacto.';

        if ($persona->user->roles()->count() === 0) {
            $persona->user->delete();
            $mensaje = 'Acceso revocado. La cuenta de usuario ha sido eliminada por completo (no tenía otros roles).';
        } else {
            $rolesRestantes = $persona->user->roles->pluck('name')->implode(', ');
            $mensaje .= " El usuario sigue activo con el rol de: {$rolesRestantes}.";
        }

        return ['message' => $mensaje];
    }

    /**
     * Regenerar o crear acceso de atleta (solo si es mayor de 12 años y tiene cédula).
     */
    public function regenerarAccesoAtleta(int $personaId): array
    {
        $persona = Persona::findOrFail($personaId);
        $edad = Carbon::parse($persona->fecha_nacimiento)->age;
        
        if ($edad <= 12) {
            throw new \Exception("Acción denegada: El atleta tiene {$edad} años. Solo los mayores de 12 años pueden tener cuenta de usuario.");
        }
        if (empty($persona->cedula)) {
            throw new \Exception('El atleta debe tener una cédula registrada para generar acceso.');
        }

        $user = User::withTrashed()->where('persona_id', $personaId)->first();
        $mensaje = '';

        if (!$user) {
            $user = User::create([
                'persona_id' => $persona->id,
                'password' => Hash::make($persona->cedula),
                'primera_sesion' => false,
                'cambiar_contrasena' => false,
            ]);
            $user->assignRole('atleta');
            $mensaje = 'Acceso creado exitosamente. La contraseña temporal es la cédula del atleta.';
        } elseif ($user->trashed()) {
            $user->restore();
            $user->created_at = now();
            $user->cambiar_contrasena = false;
            if (!Hash::check($persona->cedula, $user->password)) {
                $user->password = Hash::make($persona->cedula);
                $mensaje = 'Acceso restaurado. Se reseteó la contraseña a su número de cédula.';
            } else {
                $mensaje = 'Acceso restaurado exitosamente. La contraseña sigue siendo su cédula.';
            }
            $user->save();
            if (!$user->hasRole('atleta')) {
                $user->assignRole('atleta');
            }
        } else {
            if (!$user->hasRole('atleta')) {
                $user->assignRole('atleta');
                $mensaje = 'Se ha otorgado el rol de atleta a este usuario.';
            } else {
                $mensaje = 'El atleta ya tiene su acceso activo en el sistema.';
            }
        }

        return ['message' => $mensaje, 'user' => $user];
    }

    /**
     * Obtener el club principal al que pertenece o administra el entrenador.
     */
    public function obtenerClubEntrenador(?int $entrenadorId): ?EscuelasClubes
    {
        if (!$entrenadorId) {
            return null;
        }

        return EscuelasClubes::where('encargado_id', $entrenadorId)->first()
            ?? EscuelasClubes::whereHas('entrenadores', function ($q) use ($entrenadorId) {
                $q->where('entrenadores.id', $entrenadorId);
            })->first();
    }
}