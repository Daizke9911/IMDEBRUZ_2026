<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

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
}
