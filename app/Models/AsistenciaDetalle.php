<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsistenciaDetalle extends Model
{
    protected $table = 'asistencia_detalles';

    protected $fillable = [
        'asistencia_id',
        'atleta_id',
        'estatus',
        'nota_justificacion',
    ];

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class);
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }
}