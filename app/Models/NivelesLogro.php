<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelesLogro extends Model
{
    protected $table = 'niveles_logro';
    protected $fillable = ['nombre', 'color_hex'];

    public function logros()
    {
        return $this->hasMany(Logro::class, 'nivel_logro_id');
    }
}
