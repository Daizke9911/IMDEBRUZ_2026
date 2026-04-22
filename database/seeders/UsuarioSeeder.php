<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Models\Trabajador;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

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
                'nacionalidad_id' => 1,
                'correo' => 'usuario1@example.com',
                'fecha_nacimiento' => '1990-01-01',
                'genero_id' => 1,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04121234567',
                'direccion' => 'Avenida Principal 1',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Dos',
                'cedula' => '2345678',
                'nacionalidad_id' => 1,
                'correo' => 'usuario2@example.com',
                'fecha_nacimiento' => '1991-02-02',
                'genero_id' => 2,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04142234567',
                'direccion' => 'Calle Secundaria 2',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Tres',
                'cedula' => '3456789',
                'nacionalidad_id' => 1,
                'correo' => 'usuario3@example.com',
                'fecha_nacimiento' => '1992-03-03',
                'genero_id' => 1,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04162234567',
                'direccion' => 'Boulevard Tercero 3',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Cuatro',
                'cedula' => '12345678',
                'nacionalidad_id' => 1,
                'correo' => 'usuario4@example.com',
                'fecha_nacimiento' => '1993-04-04',
                'genero_id' => 1,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04172234567',
                'direccion' => 'Avenida Cuatro 4',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Cinco',
                'cedula' => '87654321',
                'nacionalidad_id' => 1,
                'correo' => 'usuario5@example.com',
                'fecha_nacimiento' => '1994-05-05',
                'genero_id' => 2,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04182234567',
                'direccion' => 'Calle Cinco 5',
            ],
            [
                'nombre' => 'Usuario',
                'apellido' => 'Seis',
                'cedula' => '45678901',
                'nacionalidad_id' => 1,
                'correo' => 'usuario6@example.com',
                'fecha_nacimiento' => '1995-06-06',
                'genero_id' => 1,
                'prefijo_id' => $prefijo->id,
                'telefono' => '04192234567',
                'direccion' => 'Boulevard Seis 6',
            ],
        ]);

        $users = [
            [
                'password' => '1234567',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'password' => 'password123',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'password' => 'password123',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'password' => '1234567',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'password' => '1234567',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
            [
                'password' => '1234567',
                'primera_sesion' => false,
                'cambiar_contrasena' => false
            ],
        ];


        $rolSuperAdministrador = Role::firstOrCreate(['name' => 'super_administrador']);
        $rolAdministrador = Role::firstOrCreate(['name' => 'administrador']);
        $rolEntrenador = Role::firstOrCreate(['name' => 'entrenador']);
        $rolAtleta = Role::firstOrCreate(['name' => 'atleta']);

        $disciplinaId = Disciplina::where('nombre_disciplina', 'futbol')->value('id') ?? Disciplina::first()->id;

        foreach ($personas->values() as $index => $personaData) {
            $persona = Persona::create($personaData);
            $userData = $users[$index];

            $user = new User();
            $user->password = $userData['password'];
            $user->primera_sesion = $userData['primera_sesion'];
            $user->cambiar_contrasena = $userData['cambiar_contrasena'];
            $user->persona()->associate($persona);
            $user->save();

            if ($index === 0 || $index === 5) {
                $user->assignRole($rolSuperAdministrador);
                Trabajador::create([
                    'persona_id' => $persona->id,
                    'cargo' => 'Secretario',
                ]);
            }
            if (in_array($index, [4])) {
                $user->assignRole($rolAdministrador);
                Trabajador::create([
                    'persona_id' => $persona->id,
                    'cargo' => 'Secretario',
                ]);
            } elseif (in_array($index, [1, 2])) {
                $user->assignRole($rolEntrenador);
                Entrenador::create([
                    'persona_id' => $persona->id,
                    'disciplina_id' => $disciplinaId,
                    'experiencia_anios' => null,
                    'fecha_ingreso' => null,
                    'certificaciones' => null,
                ]);
            } elseif ($index === 3) {
                $user->assignRole($rolAtleta);
                Atleta::create([
                    'persona_id' => $persona->id,
                    'disciplina_id' => $disciplinaId,
                    'fecha_ingreso' => now()->subYears(1)->format('Y-m-d'),
                ]);
            }
        }
    }
}
