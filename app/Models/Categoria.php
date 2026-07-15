<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Le avisamos a Laravel que puede rellenar el nombre
    protected $fillable = ['nombre'];
}