<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disciplina extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'nombre_disciplina',
        'descripcion',
    ];
    
    //ucfirst() convierte el primer carácter a mayúscula.
    //strtolower() convierte el resto a minúsculas (para evitar mayúsculas intermedias no deseadas).
    //trim() elimina espacios sobrantes al inicio y final.
    public function setNombreDisciplinaAttribute($value)
    {
        $this->attributes['nombre_disciplina'] = ucfirst(strtolower(trim($value)));
    }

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
        return $this->belongsToMany(EscuelasClubes::class, 'disciplina_escuela_club', 'disciplina_id', 'escuela_club_id')
                    ->withPivot('categoria_edades')
                    ->withTimestamps();
    }

    public function actividades()
    {
        return $this->belongsToMany(Actividad::class, 'actividad_disciplina')
                    ->withTimestamps();
    }
}
