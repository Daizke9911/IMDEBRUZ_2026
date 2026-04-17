<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Genero extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre_genero',
        'descripcion'
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
