<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Atleta extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'persona_id',
        'observaciones',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class)->withTrashed();
    }

    public function entrenadores()
    {
        return $this->belongsToMany(Entrenador::class, 'atleta_entrenadores', 'atleta_id', 'entrenador_id')
                    ->withPivot('rol')
                    ->withTimestamps();
    }

    public function representantes()
    {
        return $this->belongsToMany(Representante::class, 'atleta_representantes', 'atleta_id', 'representante_id')
                    ->withPivot('parentesco', 'es_representante_legal')
                    ->withTimestamps();
    }

    public function disciplinas()
    {
        return $this->belongsToMany(Disciplina::class, 'disciplina_atletas', 'atleta_id', 'disciplina_id')
                    ->withTimestamps();
    }

    public function escuelasClubes()
    {
        return $this->belongsToMany(EscuelasClubes::class, 'atleta_escuelas_clubes', 'atleta_id', 'escuela_club_id')
                    ->withTimestamps();
    }

    public function academia()
    {
        return $this->hasOne(AtletaAcademia::class);
    }

    public function morfologico()
    {
        return $this->hasOne(AtletaMorfologico::class);
    }

    public function asistencias()
    {
        return $this->hasMany(AsistenciaDetalle::class);
    }

    public function logros()
    {
        return $this->belongsToMany(Logro::class, 'atleta_logro', 'atleta_id', 'logro_id')
                    ->withTimestamps();
    }

    public function preferenciasAlimenticias()
    {
        return $this->hasMany(PreferenciaAtleta::class);
    }

    public function evaluacionesAntropometricas()
    {
        return $this->hasMany(EvaluacionAntropometrica::class);
    }

    public function planesNutricionales()
    {
        return $this->hasMany(PlanNutricional::class);
    }

    public function registrosConsumo()
    {
        return $this->hasMany(RegistroConsumo::class);
    }

        public function planesFisicos()
    {
        return $this->hasMany(PlanFisico::class);
    }

    public function resultadosFisicos()
    {
        return $this->hasMany(PlanFisicoResultado::class);
    }
}
