<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalaciones extends Model
{
    protected $fillable = [
        'nombre_instalacion',
        'descripcion',
        'comunidad_id',
        'direccion'
    ];

    public function escuelasClubes()
    {
        return $this->hasMany(Escuelas_Clubes::class, 'instalacion_id');
    }
    
    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class);
    }
}
