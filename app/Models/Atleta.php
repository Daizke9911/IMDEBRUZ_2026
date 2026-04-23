<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Atleta extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'persona_id',
        'escuela_club_id',
        'observaciones',
        'fecha_ingreso',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function entrenadores()
    {
        return $this->belongsToMany(Entrenador::class, 'atleta_entrenadors')
                    ->withTimestamps();
    }

    public function representantes()
    {
        return $this->belongsToMany(Representante::class, 'atleta_representantes')
                    ->withPivot('parentesco', 'es_representante_legal')
                    ->withTimestamps();
    }

    public function disciplinas()
    {
        return $this->belongsToMany(Disciplina::class, 'disciplina_atletas')
                    ->withTimestamps();
    }

    public function escuelaClub()
    {
        return $this->belongsTo(Escuelas_Clubes::class, 'escuela_club_id');
    }

    public function socioeconomico()
    {
        return $this->hasOne(AtletaSocioEconomico::class);
    }

    public function academia()
    {
        return $this->hasOne(AtletaAcademia::class);
    }

    public function morfologico()
    {
        return $this->hasOne(AtletaMorfologico::class);
    }
}
