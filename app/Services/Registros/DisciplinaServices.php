<?php

namespace App\Services\Registros;

use App\Models\Disciplina;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class DisciplinaServices
{
    /**
     * Listar disciplinas con filtros, ordenamiento y paginación.
     *
     * @param array $filtros
     * @return LengthAwarePaginator
     */
    public function listarDisciplinas(array $filtros = []): LengthAwarePaginator
    {
        $query = Disciplina::query();

        // Búsqueda por nombre o descripción
        if (!empty($filtros['search'])) {
            $search = $filtros['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nombre_disciplina', 'ILIKE', "%{$search}%")
                  ->orWhere('descripcion', 'ILIKE', "%{$search}%");
            });
        }

        // Ordenamiento
        $sortField = $filtros['sortField'] ?? 'id';
        $sortDirection = $filtros['sortDirection'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        // Paginación
        $perPage = $filtros['perPage'] ?? 10;
        return $query->paginate($perPage)->onEachSide(0);
    }

    /**
     * Obtener una disciplina por ID.
     *
     * @param int $id
     * @return Disciplina
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function obtenerDisciplina(int $id): Disciplina
    {
        return Disciplina::findOrFail($id);
    }

    /**
     * Crear una nueva disciplina.
     *
     * @param array $data
     * @return Disciplina
     * @throws \Illuminate\Validation\ValidationException
     */
    public function crearDisciplina(array $data): Disciplina
    {
        //normalizacion
        if (isset($data['nombre_disciplina'])) {
            $data['nombre_disciplina'] = ucfirst(strtolower(trim($data['nombre_disciplina'])));
        }

        $validated = validator($data, $this->reglasValidacion())->validate();

        return Disciplina::create([
            'nombre_disciplina' => Str::lower($validated['nombre_disciplina']),
            'descripcion' => $validated['descripcion'] ?? null,
        ]);
    }

    /**
     * Actualizar una disciplina existente.
     *
     * @param int $id
     * @param array $data
     * @return Disciplina
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function actualizarDisciplina(int $id, array $data): Disciplina
    {
        $disciplina = Disciplina::findOrFail($id);

        // normalizacion
        if (isset($data['nombre_disciplina'])) {
            $data['nombre_disciplina'] = ucfirst(strtolower(trim($data['nombre_disciplina'])));
        }

        $validated = validator($data, $this->reglasValidacion($id))->validate();

        $disciplina->update([
            'nombre_disciplina' => Str::lower($validated['nombre_disciplina']),
            'descripcion' => $validated['descripcion'] ?? null,
        ]);

        return $disciplina;
    }

    /**
     * Eliminar una disciplina (soft delete).
     *
     * @param int $id
     * @return void
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function eliminarDisciplina(int $id): void
    {
        $disciplina = Disciplina::findOrFail($id);
        $disciplina->delete();
    }

    /**
     * Reglas de validación para crear/actualizar.
     *
     * @param int|null $ignoreId
     * @return array
     */
    protected function reglasValidacion(?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:disciplinas,nombre_disciplina';
        if ($ignoreId) {
            $uniqueRule .= ',' . $ignoreId;
        }

        return [
            'nombre_disciplina' => ['required', 'string', 'max:255', $uniqueRule],
            'descripcion' => 'nullable|string',
        ];
    }
}