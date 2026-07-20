<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrenador extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = 'entrenadores';

    protected $fillable = [
        'persona_id',
        'disciplina_id',
        'experiencia_anios',
        'fecha_ingreso',
        'certificaciones',
    ];

    protected $casts = [
        'experiencia_anios' => 'integer',
        'fecha_ingreso' => 'date',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class)->withTrashed();
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'atleta_entrenadores', 'entrenador_id', 'atleta_id')
                    ->withTimestamps();
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function lugaresDeTrabajo()
    {
        return $this->belongsToMany(EscuelasClubes::class, 'entrenador_escuela_club', 'entrenador_id', 'escuela_club_id')
                    ->withPivot('rol')
                    ->withTimestamps();
    }
    
    public function institucionesDirigidas()
    {
        return $this->hasMany(EscuelasClubes::class, 'encargado_id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function logros()
    {
        return $this->hasMany(Logro::class);
    }

    public function planesNutricionales()
    {
        return $this->hasMany(PlanNutricional::class);
    }

    public function planFisico()
    {
        return $this->hasMany(PlanFisico::class);
    }
}
