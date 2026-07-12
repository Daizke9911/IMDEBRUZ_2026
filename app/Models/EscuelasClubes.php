<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscuelasClubes extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'escuelas_clubes';

    protected $fillable = [
        'tipo_organizacion_id', 
        'naturaleza_juridica_id',
        'nombre_escuela', 
        'identificador_legal', 
        'descripcion', 
        'instalacion_id', 
        'direccion', 
        'telefono_contacto', 
        'correo_contacto', 
        'club_legal',
        'logo_url', 
        'fecha_fundacion', 
        'encargado_id', 
        'estatus'
    ];

    public function instalacion()
    {
        return $this->belongsTo(Instalaciones::class);
    }

    public function tipoOrganizacion()
    {
        return $this->belongsTo(TipoOrganizacion::class, 'tipo_organizacion_id');
    }

    public function naturalezaJuridica()
    {
        return $this->belongsTo(NaturalezaJuridica::class, 'naturaleza_juridica_id');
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
        return $this->belongsToMany(Atleta::class, 'atleta_escuelas_clubes', 'escuela_club_id', 'atleta_id')
                    ->withTimestamps();
    }

    public function academias()
    {
        return $this->hasMany(AtletaAcademia::class, 'institucion_id');
    }

    public function logros()
    {
        return $this->hasMany(Logro::class, 'escuela_club_id');
    }
}
