<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nacionalidad extends Model
{
    protected $fillable = [
        'nombre_nacionalidad',
    ];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
