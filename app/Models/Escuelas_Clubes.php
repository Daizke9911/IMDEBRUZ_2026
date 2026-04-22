<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Escuelas_Clubes extends Model
{
    use SoftDeletes;

    protected $table = 'escuelas_clubes';

    protected $fillable = [
        'nombre_escuela',
        'descripcion',
        'direccion',
        'estatus',
        'tipo',
        'fecha_fundacion',
        'logo_url',
        'entrenador_id',
        'disciplina_id',
    ];

    protected $casts = [
        'fecha_fundacion' => 'date',
    ];

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function atletas()
    {
        return $this->hasMany(Atleta::class, 'escuela_club_id');
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function verificaciones()
    {
        return $this->hasMany(ClubVerificacion::class, 'escuela_club_id');
    }
}
