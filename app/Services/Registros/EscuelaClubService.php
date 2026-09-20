<?php

namespace App\Services\Registros;

use App\Models\EscuelasClubes;
use App\Models\Persona;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\AtletaAcademia;
use App\Models\Disciplina;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;
use Exception;

class EscuelaClubService
{
    /**
     * Construye la consulta base con relaciones, conteos y filtros.
     */
    private function buildQuery(array $filters)
    {
        $query = EscuelasClubes::with([
                'tipoOrganizacion',
                'naturalezaJuridica',
                'encargado.persona',
                'instalacion'
            ])
            ->withCount('atletas'); 

        if (!empty($filters['search'])) {
            $termino = strtolower($filters['search']);
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre_escuela) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(identificador_legal) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereHas('tipoOrganizacion', function ($subq) use ($termino) {
                      $subq->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                  })
                  ->orWhereHas('naturalezaJuridica', function ($subq) use ($termino) {
                      $subq->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%']);
                  });
            }); 
        }

        $sortField = $filters['sort_field'] ?? 'id';
        $sortDirection = $filters['sort_direction'] ?? 'desc';

        $query->orderBy($sortField, $sortDirection); 

        return $query;
    }

    public function getPaginated(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage); 
    }

    public function getAllForReport(array $filters): Collection
    {
        return $this->buildQuery($filters)->get(); 
    }

    public function getProfileFull(int $id)
    {
        return EscuelasClubes::with([
            'tipoOrganizacion',
            'naturalezaJuridica',
            'instalacion.comunidad.parroquia',
            'encargado.persona',
            'disciplinas',
            'entrenadores.persona',
            'entrenadores.disciplina',
        ])
        ->withCount(['atletas', 'academias']) 
        ->findOrFail($id); 
    }

    /**
     * Obtiene el club al que pertenece el entrenador autenticado.
     */
    public function getClubDelEntrenador(int $personaId)
    {
        $entrenador = Entrenador::where('persona_id', $personaId)->first();

        if (!$entrenador) {
            return null;
        }

        return EscuelasClubes::with([
                'tipoOrganizacion',
                'naturalezaJuridica',
                'instalacion.comunidad.parroquia',
                'disciplinas',
                'entrenadores.persona',
            ])
            ->withCount(['atletas', 'academias'])
            ->where(function ($q) use ($entrenador) {
                $q->where('encargado_id', $entrenador->id)
                  ->orWhereHas('entrenadores', function ($sub) use ($entrenador) {
                      $sub->where('entrenador_escuela_club.entrenador_id', $entrenador->id);
                  });
            })
            ->first();
    }

    /**
     * Lista atletas del sistema que aún no están inscritos en este club.
     */
    public function getAtletasDisponibles(int $escuelaId, string $search = '', int $perPage = 15, ?int $entrenadorId = null)
    {
        $atletasDelClubIds = DB::table('atleta_escuelas_clubes')
            ->where('escuela_club_id', $escuelaId)
            ->pluck('atleta_id')
            ->filter()
            ->values()
            ->toArray();

        $query = Persona::whereHas('atleta', function ($q) use ($atletasDelClubIds, $entrenadorId) {
                if (!empty($atletasDelClubIds)) {
                    $q->whereNotIn('id', $atletasDelClubIds);
                }
                if (!empty($entrenadorId) && $entrenadorId !== -1) {
                    $q->whereHas('entrenadores', function ($subq) use ($entrenadorId) {
                        $subq->where('entrenadores.id', $entrenadorId);
                    });
                } elseif ($entrenadorId === -1) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->with(['atleta.disciplinas']);

        if (!empty($search)) {
            $termino = strtolower(trim($search));
            $query->where(function ($q) use ($termino) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $termino . '%'])
                  ->orWhereRaw('LOWER(COALESCE(cedula, \'\')) LIKE ?', ['%' . $termino . '%']);
            });
        }

        return $query->orderBy('nombre', 'asc')->paginate($perPage);
    }

    /**
     * Vincula un atleta a la plantilla del club sin colisiones de ID.
     */
    public function vincularAtleta(int $escuelaId, int $atletaId): void
    {
        $escuela = EscuelasClubes::findOrFail($escuelaId);

        $atleta = Atleta::where('id', $atletaId)->first()
            ?? Atleta::where('persona_id', $atletaId)->firstOrFail();

        $escuela->atletas()->syncWithoutDetaching([$atleta->id]);
    }

    /**
     * Retira un atleta de la plantilla del club.
     */
    public function desvincularAtleta(int $escuelaId, int $atletaId): void
    {
        $escuela = EscuelasClubes::findOrFail($escuelaId);

        $atleta = $escuela->atletas()
            ->where('atletas.id', $atletaId)
            ->first()
            ?? $escuela->atletas()
                ->where('atletas.persona_id', $atletaId)
                ->first();

        if (!$atleta) {
            $atleta = Atleta::where('id', $atletaId)->first()
                ?? Atleta::where('persona_id', $atletaId)->first();
        }

        if ($atleta) {
            $escuela->atletas()->detach($atleta->id);
        }

        DB::table('atleta_escuelas_clubes')
            ->where('escuela_club_id', $escuelaId)
            ->where(function ($q) use ($atletaId, $atleta) {
                $ids = array_filter([$atletaId, $atleta?->id, $atleta?->persona_id]);
                $q->whereIn('atleta_id', $ids);
            })
            ->delete();
    }

    public function getAtletasPaginados(int $escuelaId, array $filters, int $perPage = 10, string $pageName = 'page'): LengthAwarePaginator
    {
        $escuela = EscuelasClubes::with('disciplinas')->findOrFail($escuelaId);
        $disciplinasClub = $escuela->disciplinas->pluck('id')->toArray(); 

        $search = $filters['search'] ?? '';
        $disciplinaFiltro = $filters['disciplina_filtro'] ?? '';
        $mostrarNoCubiertas = $filters['mostrar_no_cubiertas'] ?? false;
        $sortField = $filters['sort_field'] ?? 'nombre';
        $sortDirection = $filters['sort_direction'] ?? 'asc';

        $atletasQuery = $escuela->atletas()
            ->with(['disciplinas', 'persona']) 
            ->whereHas('persona', function ($q) use ($search) {
                $q->when($search, function ($q) use ($search) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($search) . '%']) 
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . strtolower($search) . '%']) 
                      ->orWhere('cedula', 'LIKE', '%' . $search . '%'); 
                });
            })
            ->when($disciplinaFiltro, function ($q) use ($disciplinaFiltro) {
                $q->whereHas('disciplinas', function ($q) use ($disciplinaFiltro) {
                    $q->where('disciplinas.id', $disciplinaFiltro); 
                });
            })
            ->when($mostrarNoCubiertas, function ($q) use ($disciplinasClub) {
                $q->whereDoesntHave('disciplinas', function ($q) use ($disciplinasClub) {
                    $q->whereIn('disciplinas.id', $disciplinasClub); 
                });
            });

        $atletasCol = $atletasQuery->get()->map(function ($atleta) use ($disciplinasClub) {
            $atleta->disciplinas_no_cubiertas = $atleta->disciplinas->contains(function ($disc) use ($disciplinasClub) {
                return !in_array($disc->id, $disciplinasClub); 
            });
            $atleta->edad = Carbon::parse($atleta->persona->fecha_nacimiento)->age; 
            return $atleta;
        });

        $atletasCol = $atletasCol->sortBy([
            [$sortField === 'edad' ? 'edad' : 'persona.' . $sortField, $sortDirection] 
        ]);

        $currentPage = Paginator::resolveCurrentPage($pageName);

        return (new LengthAwarePaginator(
            $atletasCol->forPage($currentPage, $perPage)->values(), 
            $atletasCol->count(), 
            $perPage, 
            $currentPage, 
            ['path' => Paginator::resolveCurrentPath(), 'pageName' => $pageName] 
        ))->onEachSide(0); 
    }

    public function getEstudiantesPaginados(int $escuelaId, array $filters, int $perPage = 10, string $pageName = 'page'): LengthAwarePaginator
    {
        $search = $filters['search'] ?? '';
        $sortField = $filters['sort_field'] ?? 'nombre';
        $sortDirection = $filters['sort_direction'] ?? 'asc';

        $estudiantesQuery = AtletaAcademia::with(['atleta.persona']) 
            ->where('institucion_id', $escuelaId) 
            ->whereHas('atleta.persona', function ($q) use ($search) {
                $q->when($search, function ($q) use ($search) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($search) . '%']) 
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . strtolower($search) . '%']) 
                      ->orWhere('cedula', 'LIKE', '%' . $search . '%'); 
                });
            });

        $estudiantesCol = $estudiantesQuery->get()->map(function ($registro) {
            $atleta = $registro->atleta; 
            $atleta->grado_academico = $registro->grado ?? 'N/A'; 
            $atleta->nivel_academico = $registro->nivel_academico ?? 'N/A'; 
            $atleta->turno_academico = $registro->turno ?? 'N/A'; 
            $atleta->edad = Carbon::parse($atleta->persona->fecha_nacimiento)->age; 
            return $atleta;
        });

        $estudiantesCol = $estudiantesCol->sortBy([
            [$sortField === 'edad' ? 'edad' : 'persona.' . $sortField, $sortDirection] 
        ]);

        $currentPage = Paginator::resolveCurrentPage($pageName);

        return (new LengthAwarePaginator(
            $estudiantesCol->forPage($currentPage, $perPage)->values(), 
            $estudiantesCol->count(), 
            $perPage, 
            $currentPage, 
            ['path' => Paginator::resolveCurrentPath(), 'pageName' => $pageName] 
        ))->onEachSide(0); 
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $disciplinas = Arr::pull($data, 'disciplinas_club', []);
            $entrenadores = Arr::pull($data, 'entrenadores_club', []);

            if (isset($data['logo_url']) && $data['logo_url'] instanceof \Illuminate\Http\UploadedFile) {
                $data['logo_url'] = $data['logo_url']->store('logos_clubes', 'public');
            }

            $data['club_legal'] = !empty($data['club_legal']) ? '1' : '0';
            $data['estatus'] = 'activo';

            $club = EscuelasClubes::create($data);

            if (!empty($disciplinas)) {
                $club->disciplinas()->attach($disciplinas);
            }

            foreach ($entrenadores as $entrenador) {
                if (!empty($entrenador['entrenador_id'])) {
                    $club->entrenadores()->attach($entrenador['entrenador_id'], ['rol' => $entrenador['rol']]);
                }
            }

            return $club;
        });
    }

    public function getByIdWithRelations(int $id)
    {
        return EscuelasClubes::with([
            'disciplinas', 
            'entrenadores', 
            'tipoOrganizacion', 
            'naturalezaJuridica'
        ])->findOrFail($id);
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $escuela = $this->getByIdWithRelations($id);

            $disciplinas = Arr::pull($data, 'disciplinas_club', []);
            $entrenadores = Arr::pull($data, 'entrenadores_club', []);

            if (isset($data['logo_url_nuevo']) && $data['logo_url_nuevo'] instanceof \Illuminate\Http\UploadedFile) {
                if ($escuela->logo_url) {
                    Storage::disk('public')->delete($escuela->logo_url); 
                }
                $data['logo_url'] = $data['logo_url_nuevo']->store('logos_clubes', 'public'); 
            }
            unset($data['logo_url_nuevo']);

            if (isset($data['club_legal'])) {
                $data['club_legal'] = !empty($data['club_legal']) ? '1' : '0'; 
            }

            $escuela->update($data);
            $escuela->disciplinas()->sync($disciplinas); 

            $entrenadoresSync = [];
            foreach ($entrenadores as $ent) {
                if (!empty($ent['entrenador_id'])) {
                    $entrenadoresSync[$ent['entrenador_id']] = ['rol' => $ent['rol'] ?? 'Entrenador']; 
                }
            }
            $escuela->entrenadores()->sync($entrenadoresSync); 

            return $escuela;
        });
    }

    public function getByIdWithAtletasCount(int $id)
    {
        return EscuelasClubes::withCount('atletas')->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        $escuela = EscuelasClubes::withCount('atletas')->findOrFail($id); 

        if ($escuela->atletas_count > 0) {
            throw new Exception("No puedes eliminar esta institución porque tiene {$escuela->atletas_count} atleta(s) inscrito(s)."); 
        }

        return $escuela->delete(); 
    }
}