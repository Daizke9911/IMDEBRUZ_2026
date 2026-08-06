<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'nacionalidad_id',
        'correo',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'genero_id',
        'comunidad_id',
        'direccion',
        'foto_perfil'
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    //ucfirst() convierte el primer carácter a mayúscula.
    //strtolower() convierte el resto a minúsculas (para evitar mayúsculas intermedias no deseadas).
    //trim() elimina espacios sobrantes al inicio y final.
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucfirst(strtolower(trim($value)));
    }

    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = ucfirst(strtolower(trim($value)));
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function telefono()
    {
        return $this->hasMany(Telefono::class);
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class);
    }

    public function nacionalidad()
    {
        return $this->belongsTo(Nacionalidad::class);
    }

    public function trabajador()
    {
        return $this->hasOne(Trabajador::class);
    }

    public function entrenador()
    {
        return $this->hasOne(Entrenador::class);
    }

    public function atleta()
    {
        return $this->hasOne(Atleta::class);
    }

    public function representante()
    {
        return $this->hasOne(Representante::class);
    }

    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class);
    }

    public function asistenciasComoExterno()
    {
        return $this->belongsToMany(Asistencia::class, 'asistencia_persona', 'persona_id', 'asistencia_id')
                    ->withTimestamps();
    }

    public function reportesAnimo()
    {
        return $this->hasMany(ReporteAnimo::class);
    }
}
