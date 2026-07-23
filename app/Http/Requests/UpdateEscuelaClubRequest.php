<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEscuelaClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'tipo_organizacion_id' => 'required|exists:tipo_organizacions,id', 
            'naturaleza_juridica_id' => 'required|exists:naturaleza_juridicas,id', 
            'club_legal' => 'nullable|boolean', 
            'nombre_escuela' => 'required|string|max:255', 
            'identificador_legal' => 'nullable|string|max:255', 
            'descripcion' => 'nullable|string|max:500', 
            'fecha_fundacion' => 'nullable|date', 
            'logo_url_nuevo' => 'nullable|image|max:2048', 
            
            'instalacion_id' => 'required|exists:instalaciones,id', 
            'direccion' => 'nullable|string|max:255', 
            'telefono_contacto' => 'nullable|string|max:20', 
            'correo_contacto' => 'nullable|email|max:100', 
            
            'encargado_id' => 'required|exists:entrenadores,id', 
            'disciplinas_club' => 'required|array|min:1', 
            'disciplinas_club.*' => 'exists:disciplinas,id', 
            'entrenadores_club.*.entrenador_id' => 'nullable|exists:entrenadores,id', 
            'entrenadores_club.*.rol' => 'nullable|string|max:100', 
        ];
    }
}