<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreguntasSeguridad extends Model
{
    protected $table = 'preguntas_seguridads';

    protected $fillable = [
        'user_id',
        'pregunta',
        'respuesta',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
