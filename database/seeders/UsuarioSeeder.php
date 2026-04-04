<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prefijo = Prefijo::first();

        if (! $prefijo) {
            return;
        }

        $personas = collect([
            [
                'nombre' => 'Usuario',
                'apellido' => 'Uno',
                'cedula' => '1234567',
                'nacionalidad' => 'Venezolana',
                'correo' => 'usuario1@example.com',
                'fecha_nacimiento' => '1990-01-01',
                'genero' => 'M',
                'prefijo_id' => $prefijo->id,
                'telefono' => '04121234567',
                'direccion' => 'Avenida Principal 1',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Dos',
                'cedula' => '2345678',
                'nacionalidad' => 'Venezolana',
                'correo' => 'usuario2@example.com',
                'fecha_nacimiento' => '1991-02-02',
                'genero' => 'F',
                'prefijo_id' => $prefijo->id,
                'telefono' => '04142234567',
                'direccion' => 'Calle Secundaria 2',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Tres',
                'cedula' => '3456789',
                'nacionalidad' => 'Venezolana',
                'correo' => 'usuario3@example.com',
                'fecha_nacimiento' => '1992-03-03',
                'genero' => 'M',
                'prefijo_id' => $prefijo->id,
                'telefono' => '04162234567',
                'direccion' => 'Boulevard Tercero 3',
            ],
        ]);

        $users = [
            [
                'persona_id' => '1',
                'password' => '1234567',
                'role_id' => '1',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'persona_id' => '2',
                'password' => 'password123',
                'role_id' => '1',
                'primera_sesion' => false,
                'cambiar_contrasena' => true
            ],
            [
                'persona_id' => '3',
                'password' => 'password123',
                'role_id' => '3',
                'primera_sesion' => false,
                'cambiar_contrasena' => true
            ],
        ];

        foreach ($personas->values() as $index => $personaData) {
            $persona = Persona::create($personaData);
            $userData = $users[$index];

            $user = new User();
            $user->persona_id = $userData['persona_id'];
            $user->password = $userData['password'];
            $user->role_id = $userData['role_id'];
            $user->persona()->associate($persona);
            $user->save();
        }
    }
}
