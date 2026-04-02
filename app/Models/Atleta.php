<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atleta extends Model
{
    protected $fillable = [
        'persona_id',
        'disciplina_id',
        'fecha_ingreso',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }
}
