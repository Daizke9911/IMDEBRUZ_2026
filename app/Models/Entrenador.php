<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrenador extends Model
{
    use SoftDeletes;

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
        return $this->belongsTo(Persona::class);
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'atleta_entrenadors')
                    ->withTimestamps();
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function escuelaClub()
    {
        return $this->hasOne(Escuelas_Clubes::class);
    }
}
