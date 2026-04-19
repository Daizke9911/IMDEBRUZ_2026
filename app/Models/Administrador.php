<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Administrador extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'administradors';

    protected $fillable = [
        'persona_id',
        'cargo',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}