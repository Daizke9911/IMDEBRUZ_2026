<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comunidad extends Model
{
    protected $fillable = [
        'comunidad',
        'descripcion',
        'parroquia_id'
    ];

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class);
    }

    public function instalaciones()
    {
        return $this->hasMany(Instalaciones::class);
    }

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
