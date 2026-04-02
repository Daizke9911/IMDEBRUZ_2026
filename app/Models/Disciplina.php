<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    protected $fillable = [
        'nombre_disciplina',
        'descripcion',
    ];

    public function atletas()
    {
        return $this->hasMany(Atleta::class);
    }
}
