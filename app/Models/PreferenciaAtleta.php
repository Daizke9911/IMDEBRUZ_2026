<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreferenciaAtleta extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $table = 'preferencias_atleta';

    protected $fillable = [
        'atleta_id',
        'alimento_id',
        'tipo_preferencia',
    ];

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function alimento()
    {
        return $this->belongsTo(Alimento::class);
    }
}