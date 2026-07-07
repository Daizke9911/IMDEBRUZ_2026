<?php

namespace App\Services\Motivacion\Logros;

use App\Models\Logro;
use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Builder;

class LogrosService
{
    /**
     * Obtiene los logros paginados con filtros, búsqueda y ordenamiento.
     */
    public function getLogrosPaginated(string $search = '', string $filtroNivel = '', string $sortField = 'fecha_obtencion', string $sortDirection = 'desc', int $perPage = 10)
    {
        $query = Logro::query()
            ->with(['atletas.persona.nacionalidad', 'posicion', 'nivel', 'actividad', 'escuelaClub']);

        $this->applyFilters($query, $search, $filtroNivel);
        $this->applySorting($query, $sortField, $sortDirection);

        return $query->paginate($perPage)->onEachSide(-2);
    }

    /**
     * Obtiene un logro específico por su ID con todas sus relaciones cargadas.
     */
    public function getLogroById(int $id)
    {
        return Logro::with([
            'atletas' => function($q) { $q->withTrashed()->with('persona.nacionalidad'); },
            'escuelaClub' => function($q) { $q->withTrashed(); },
            'disciplina',
            'entrenador' => function($q) { $q->withTrashed()->with('persona'); },
            'actividad.agendaAnual',
            'nivel',
            'posicion'
        ])->findOrFail($id);
    }

    /**
     * Obtiene todos los logros para el PDF según su tipo (sin paginar).
     */
    public function getLogrosParaReporte(string $tipo, string $search = '', string $filtroNivel = '', string $sortField = 'fecha_obtencion', string $sortDirection = 'desc')
    {
        $query = Logro::with(['atletas.persona.nacionalidad', 'escuelaClub', 'actividad', 'nivel', 'posicion'])
            ->where('tipo_logro', $tipo);

        $this->applyFilters($query, $search, $filtroNivel);
        
        if ($sortField !== 'atleta') {
            $query->orderBy($sortField, $sortDirection);
        }

        return $query->get();
    }

    /**
     * Elimina un logro y emite las notificaciones correspondientes.
     */
    public function deleteLogro(int $id, $user = null): bool
    {
        $logro = Logro::findOrFail($id);
        $titulo = $logro->titulo ?? 'Logro sin título específico';
        
        $eliminado = $logro->delete();

        if ($eliminado && $user) {
            $actorName = $user->persona?->nombre ?? ($user->name ?? 'Usuario');

            NotificationService::notifyAdmins(
                title: 'Logro Eliminado',
                detailedMessage: "{$actorName} eliminó el logro '{$titulo}'."
            );

            $user->notify(new SystemAlert(
                '¡Logro Eliminado!',
                "Se eliminó el logro '{$titulo}'."
            ));
        }

        return $eliminado;
    }

    // --- MÉTODOS PRIVADOS REUTILIZABLES ---

    private function applyFilters(Builder $query, string $search, string $filtroNivel): void
    {
        if (!empty($search)) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('titulo', 'ilike', '%' . $search . '%')
                  ->orWhereHas('actividad', function (Builder $qa) use ($search) {
                      $qa->where('titulo', 'ilike', '%' . $search . '%');
                  })
                  ->orWhereHas('atletas.persona', function (Builder $qp) use ($search) {
                      $qp->where('nombre', 'ilike', '%' . $search . '%')
                         ->orWhere('apellido', 'ilike', '%' . $search . '%')
                         ->orWhere('cedula', 'ilike', '%' . $search . '%');
                  })
                  ->orWhereHas('escuelaClub', function (Builder $qc) use ($search) {
                      $qc->where('nombre_escuela', 'ilike', '%' . $search . '%');
                  });
            });
        }

        if (!empty($filtroNivel)) {
            $query->whereHas('nivel', function (Builder $q) use ($filtroNivel) {
                $q->where('nombre', 'ilike', '%' . $filtroNivel . '%');
            });
        }
    }

    private function applySorting(Builder $query, string $sortField, string $sortDirection): void
    {
        if ($sortField === 'atleta') {
            $query->join('atleta_logro', 'logros.id', '=', 'atleta_logro.logro_id')
                ->join('atletas', 'atleta_logro.atleta_id', '=', 'atletas.id')
                ->join('personas', 'atletas.persona_id', '=', 'personas.id')
                ->orderBy('personas.nombre', $sortDirection)
                ->select('logros.*')
                ->distinct();
        } else {
            $query->orderBy($sortField, $sortDirection);
        }
    }
}