<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Logro extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'atleta_id',
        'entrenador_id',
        'actividad_id',
        'nivel_logro_id',
        'posicion_logro_id',
        'titulo',
        'descripcion',
        'fecha_obtencion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_obtencion' => 'date',
        ];
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    public function nivel()
    {
        return $this->belongsTo(NivelesLogro::class, 'nivel_logro_id');
    }

    public function posicion()
    {
        return $this->belongsTo(PosicionesLogro::class, 'posicion_logro_id');
    }
}
