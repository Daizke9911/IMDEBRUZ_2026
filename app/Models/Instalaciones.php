<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalaciones extends Model
{
    protected $fillable = [
        'nombre_instalacion',
        'descripcion',
        'ubicacion'
    ];
}
