<?php

namespace App\Services\NucleoNutricional;

use App\Models\GrupoAlimento;
use App\Models\Alimento;

class DiccionarioAlimentosService
{
    /**
     * Obtiene el catálogo completo de grupos con sus alimentos (paginado).
     */
    public function getCatalogo(string $searchTerm = '', int $perPage = 10)
    {
        return GrupoAlimento::with(['alimentos' => function ($query) use ($searchTerm) {
                if ($searchTerm) {
                    $search = '%' . $searchTerm . '%';
                    $query->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$search]);
                }
                $query->orderBy('nombre');
            }])
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $search = '%' . $searchTerm . '%';
                $query->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$search])
                      ->orWhereHas('alimentos', function ($q) use ($search) {
                          $q->whereRaw("unaccent(nombre) ILIKE unaccent(?)", [$search]);
                      });
            })
            ->orderBy('nombre')
            ->paginate($perPage)
            ->onEachSide(-2);
    }

    /**
     * Obtiene la lista de grupos para los select boxes.
     */
    public function getGruposList()
    {
        return GrupoAlimento::orderBy('nombre')->get();
    }

    // ==========================================
    // MÉTODOS PARA GRUPOS
    // ==========================================

    public function getGrupoById(int $id)
    {
        return GrupoAlimento::find($id);
    }

    public function guardarGrupo(array $data, ?int $id = null)
    {
        if ($id) {
            $grupo = GrupoAlimento::findOrFail($id);
            $grupo->update($data);
            return $grupo;
        }

        return GrupoAlimento::create($data);
    }

    public function eliminarGrupo(int $id)
    {
        return GrupoAlimento::where('id', $id)->delete();
    }

    // ==========================================
    // MÉTODOS PARA ALIMENTOS
    // ==========================================

    public function getAlimentoById(int $id)
    {
        return Alimento::find($id);
    }

    public function guardarAlimento(array $data, ?int $id = null)
    {
        if ($id) {
            $alimento = Alimento::findOrFail($id);
            $alimento->update($data);
            return $alimento;
        }

        return Alimento::create($data);
    }

    public function eliminarAlimento(int $id)
    {
        return Alimento::where('id', $id)->delete();
    }
}