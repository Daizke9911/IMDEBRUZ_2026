<?php

namespace App\Services\AgendaDeportiva;

use App\Models\Anuncio;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class AnuncioService
{
    /**
     * Obtiene los anuncios paginados.
     */
    public function obtenerAnunciosPaginados(int $porPagina = 9): LengthAwarePaginator
    {
        return Anuncio::latest()->paginate($porPagina);
    }

    /**
     * Obtiene un anuncio específico por su ID.
     */
    public function obtenerAnuncioPorId(int $id): Anuncio
    {
        return Anuncio::findOrFail($id);
    }

    /**
     * Crea un nuevo anuncio y procesa su imagen.
     */
    public function crearAnuncio(array $datos, $imagen = null): Anuncio
    {
        if ($imagen) {
            $datos['ruta_imagen'] = $imagen->store('anuncios', 'public');
        } else {
            $datos['ruta_imagen'] = null;
        }

        if (array_key_exists('expira_el', $datos) && empty($datos['expira_el'])) {
            $datos['expira_el'] = null;
        }

        if (!isset($datos['esta_activo'])) {
            $datos['esta_activo'] = true;
        }

        return Anuncio::create($datos);
    }

    /**
     * Actualiza un anuncio existente y maneja el reemplazo de su imagen.
     */
    public function actualizarAnuncio(int $id, array $datos, $nuevaImagen = null): Anuncio
    {
        $anuncio = $this->obtenerAnuncioPorId($id);

        if ($nuevaImagen) {
            if ($anuncio->ruta_imagen) {
                Storage::disk('public')->delete($anuncio->ruta_imagen);
            }
            $datos['ruta_imagen'] = $nuevaImagen->store('anuncios', 'public');
        }

        if (array_key_exists('expira_el', $datos) && empty($datos['expira_el'])) {
            $datos['expira_el'] = null;
        }

        $anuncio->update($datos);

        return $anuncio;
    }

    /**
     * Elimina un anuncio y su imagen asociada del almacenamiento.
     */
    public function eliminarAnuncio(int $id): bool
    {
        $anuncio = $this->obtenerAnuncioPorId($id);

        if ($anuncio->ruta_imagen) {
            Storage::delete($anuncio->ruta_imagen);
        }

        return $anuncio->delete();
    }

    /**
     * Obtiene anuncios vigentes para la aplicación móvil.
     */
    public function obtenerAnunciosActivos(int $limite = 10)
    {
        return Anuncio::where('esta_activo', true)
            ->where(function ($query) {
                $query->whereNull('expira_el')
                      ->orWhere('expira_el', '>=', now());
            })
            ->latest()
            ->take($limite)
            ->get();
    }
}