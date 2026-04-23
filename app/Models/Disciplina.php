<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disciplina extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre_disciplina',
        'descripcion',
    ];

    public function entrenador()
    {
        return $this->hasMany(Entrenador::class);
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'disciplina_atletas')
                    ->withTimestamps();
    }

    public function escuelasClubes()
    {
        return $this->hasMany(Escuelas_Clubes::class);
    }
}
