<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    protected $table = 'anuncios';

    protected $fillable = [
        'titulo', 'descripcion', 'ruta_imagen', 'tipo', 
        'url_accion', 'esta_activo', 'expira_el', 'usuario_id'
    ];

    protected $appends = ['imagen_url'];

    protected function casts(): array
    {
        return [
            'esta_activo' => 'boolean',
            'expira_el' => 'datetime',
        ];
    }

    public function getImagenUrlAttribute(): ?string
    {
        if (!$this->ruta_imagen) {
            return null;
        }

        if (str_starts_with($this->ruta_imagen, 'http://') || str_starts_with($this->ruta_imagen, 'https://')) {
            return $this->ruta_imagen;
        }

        // Normalizar separadores y limpiar prefijos duplicados
        $rutaLimpia = str_replace('\\', '/', $this->ruta_imagen);
        $rutaLimpia = ltrim($rutaLimpia, '/');
        $rutaLimpia = preg_replace('/^(public\/|storage\/)+/', '', $rutaLimpia);

        $host = request() ? request()->schemeAndHttpHost() : config('app.url');

        return rtrim($host, '/') . '/storage/' . $rutaLimpia;
    }
}
