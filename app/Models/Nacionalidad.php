<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nacionalidad extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre_nacionalidad',
        'descripcion'
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
