<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Escuelas_Clubes extends Model
{
    use HasFactory, SoftDeletes;

    // Le indicamos explícitamente la tabla por si el plural de Laravel se confunde
    protected $table = 'escuelas_clubes';

    protected $fillable = [
        'tipo', 
        'sector', 
        'nombre_escuela', 
        'identificador_legal', 
        'descripcion', 
        'instalacion_id', 
        'direccion', 
        'telefono_contacto', 
        'correo_contacto', 
        'logo_url', 
        'fecha_fundacion', 
        'disciplina_id', 
        'encargado_id', 
        'estatus'
    ];

    public function instalacion()
    {
        return $this->belongsTo(Instalaciones::class);
    }

    public function disciplinaPrincipal()
    {
        return $this->belongsTo(Disciplina::class, 'disciplina_id');
    }

    public function encargado()
    {
        return $this->belongsTo(Entrenador::class, 'encargado_id');
    }

    public function disciplinas()
    {
        return $this->belongsToMany(Disciplina::class, 'disciplina_escuela_club', 'escuela_club_id', 'disciplina_id')
                    ->withPivot('categoria_edades')
                    ->withTimestamps();
    }

    public function entrenadores()
    {
        return $this->belongsToMany(Entrenador::class, 'entrenador_escuela_club', 'escuela_club_id', 'entrenador_id')
                    ->withPivot('rol')
                    ->withTimestamps();
    }
    
    public function atletas()
    {
        return $this->hasMany(Atleta::class, 'escuela_club_id');
    }
}