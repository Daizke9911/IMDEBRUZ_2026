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

    protected function casts(): array
    {
        return [
            'esta_activo' => 'boolean',
            'expira_el' => 'datetime',
        ];
    }
}
