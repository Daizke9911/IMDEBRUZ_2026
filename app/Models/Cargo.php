<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $fillable = [
        'nombre_cargo',
        'descripcion',
    ];

    public function trabajadores()
    {
        return $this->hasMany(Trabajador::class);
    }
}
