<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PreguntasSeguridad extends Model
{
    use SoftDeletes;

    protected $table = 'preguntas_seguridads';

    protected $fillable = [
        'user_id',
        'pregunta',
        'respuesta',
    ];

    protected $hidden = [
        'respuesta',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'respuesta' => 'hashed',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
