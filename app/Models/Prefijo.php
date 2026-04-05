<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prefijo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre_operadora',
        'codigo_operadora'
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
