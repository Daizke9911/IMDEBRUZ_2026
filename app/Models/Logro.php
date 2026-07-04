<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Logro extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tipo_logro',
        'escuela_club_id',
        'disciplina_id',
        'entrenador_id',
        'actividad_id',
        'nivel_logro_id',
        'posicion_logro_id',
        'titulo',
        'fecha_obtencion',
        'descripcion'
    ];

    protected function casts(): array
    {
        return [
            'fecha_obtencion' => 'date',
        ];
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'atleta_logro', 'logro_id', 'atleta_id')
                    ->withTimestamps();
    }

    public function escuelaClub()
    {
        return $this->belongsTo(EscuelasClubes::class, 'escuela_club_id');
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class, 'disciplina_id');
    }

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class)->withTrashed();
    }

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    public function nivel()
    {
        return $this->belongsTo(NivelesLogro::class, 'nivel_logro_id');
    }

    public function posicion()
    {
        return $this->belongsTo(PosicionesLogro::class, 'posicion_logro_id');
    }
}
