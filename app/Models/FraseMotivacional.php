<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraseMotivacional extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    // Esto es VITAL: le dice a Laravel en qué tabla buscar
    protected $table = 'frase_motivacionals';

    // Aquí defines qué campos se pueden llenar desde el formulario (Mass Assignment)
    protected $fillable = [
        'frase',
        'autor',
        'categoria_id',
        'activa',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    // Regla de Negocio en el Modelo: 
    // Si quieres que siempre formatee el autor con la primera letra en mayúscula
    public function setAutorAttribute($value)
    {
        $this->attributes['autor'] = ucwords(strtolower($value));
    }
}