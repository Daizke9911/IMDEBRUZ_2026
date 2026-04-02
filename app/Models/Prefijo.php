<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prefijo extends Model
{
    protected $fillable = [
        'nombre_operadora',
        'codigo_operadora'
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
