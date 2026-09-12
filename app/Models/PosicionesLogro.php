<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosicionesLogro extends Model
{
    protected $table = 'posiciones_logro';
    protected $fillable = ['nombre', 'peso_estadistico'];

    public function logros()
    {
        return $this->hasMany(Logro::class, 'posicion_logro_id');
    }
}
