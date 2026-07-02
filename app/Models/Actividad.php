<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Actividad extends Model
{
    use SoftDeletes;
    
    protected $table = 'actividades';

    protected $fillable = [
        'agenda_anual_id',
        'nomenclatura_id',
        'actividad_padre_id',
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'requiere_asistencia',
        'estatus_verificacion',
        'notas_verificacion'
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'requiere_asistencia' => 'boolean',
        ];
    }

    public function agendaAnual()
    {
        return $this->belongsTo(AgendaAnual::class);
    }

    public function nomenclatura()
    {
        return $this->belongsTo(ActividadNomenclatura::class);
    }

    // --- Relaciones Jerárquicas (El "Padre" y los "Hijos") ---

    public function padre()
    {
        return $this->belongsTo(Actividad::class, 'actividad_padre_id');
    }

    public function subActividades()
    {
        return $this->hasMany(Actividad::class, 'actividad_padre_id');
    }

    // --- Relaciones Muchos a Muchos ---

    public function disciplinas()
    {
        return $this->belongsToMany(Disciplina::class, 'actividad_disciplina')
                    ->withTimestamps();
    }

    public function atletas()
    {
        return $this->belongsToMany(Atleta::class, 'actividad_atleta')
                    ->withPivot('estatus', 'nota_asistencia')
                    ->withTimestamps();
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function logros()
    {
        return $this->hasMany(Logro::class);
    }
}
