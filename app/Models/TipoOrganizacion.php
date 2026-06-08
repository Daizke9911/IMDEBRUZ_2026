<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoOrganizacion extends Model
{
    protected $table = 'tipo_organizacions';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function escuelas_clubes()
    {
        return $this->hasMany(EscuelasClubes::class, 'tipo_organizacion_id');
    }
}
