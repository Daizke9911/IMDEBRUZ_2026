<?php

namespace App\Livewire\Personas\Usuario;

use App\Models\Persona;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
// Datos de la Persona
    public $nacionalidad = 'V';
    public $cedula;
    public $nombre;
    public $apellido;
    public $correo;
    
    // Puedes agregar aquí el resto de campos (telefono, genero, etc.) según tu modelo

    public function rules()
    {
        return [
            'nacionalidad' => 'required|in:V,E',
            'cedula' => 'required|numeric|unique:personas,cedula',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => 'required|email|unique:personas,correo',
        ];
    }

    public function guardar()
    {
        $this->validate();

        // 1. Creamos a la Persona
        $persona = Persona::create([
            'nacionalidad' => $this->nacionalidad,
            'cedula' => $this->cedula,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'correo' => $this->correo,
            // ... resto de tus campos
        ]);

        // 2. Buscamos el ID del rol Administrador
        $rolAdmin = Role::where('nombre_rol', 'administrador')->first();

        // 3. Creamos el Usuario vinculado a la persona
        User::create([
            'persona_id' => $persona->id,
            'role_id' => $rolAdmin->id,
            // ¡Aquí está la magia! Hasheamos la misma cédula que ingresaron arriba
            'password' => Hash::make($this->cedula),
            // Asumiendo que agregaste el booleano a tu migración de usuarios:
            'primera_sesion' => true, 
        ]);

        // Redirigimos de vuelta a la tabla con un mensaje de éxito
        session()->flash('status', 'Administrador registrado con éxito. Su contraseña temporal es su número de cédula.');
        $this->redirectRoute('personas.usuario.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.personas.usuario.create')->layout('layouts.app');
    }
}
