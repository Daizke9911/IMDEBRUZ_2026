<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClubVerificacion extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $table = 'club_verificaciones';

    protected $fillable = [
        'escuela_club_id',
        'fecha_visita',
        'comunidad_id',
        'disciplina_id',
        'observaciones',
        'visitador_nombre',
        'representante_club_nombre',
        'registrado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_visita' => 'date',
        ];
    }

    // Relación con el club
    public function escuelaClub()
    {
        return $this->belongsTo(EscuelasClubes::class, 'escuela_club_id');
    }

    // Relación con la comunidad
    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class, 'comunidad_id');
    }

    // Relación con la disciplina
    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class, 'disciplina_id');
    }

    // Relación con el usuario que registró
    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}