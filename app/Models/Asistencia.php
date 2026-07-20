<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'actividad_id',
        'entrenador_id',
        'cantidad_externos',
    ];

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function detalles()
    {
        return $this->hasMany(AsistenciaDetalle::class);
    }

    public function personasExternas()
    {
        return $this->belongsToMany(Persona::class, 'asistencia_persona', 'asistencia_id', 'persona_id')
                    ->withTimestamps();
    }
}