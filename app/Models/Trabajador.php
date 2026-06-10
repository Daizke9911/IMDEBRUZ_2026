<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trabajador extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'trabajadores';

    protected $fillable = [
        'persona_id',
        'cargo_id',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class);
    }
}