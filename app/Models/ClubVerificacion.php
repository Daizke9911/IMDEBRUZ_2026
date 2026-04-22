<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClubVerificacion extends Model
{
    use SoftDeletes;

    protected $table = 'club_verificacions';

    protected $fillable = [
        'escuela_club_id',
        'fecha_visita',
        'comunidad',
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

    public function escuelaClub()
    {
        return $this->belongsTo(Escuelas_Clubes::class, 'escuela_club_id');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}