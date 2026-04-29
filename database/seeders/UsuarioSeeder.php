<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Prefijo;
use App\Models\User;
use App\Models\Disciplina;
use App\Models\Entrenador;
use App\Models\Atleta;
use App\Models\Cargo;
use App\Models\Trabajador;
use App\Models\Telefono;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $prefijo = Prefijo::first();

        if (!$prefijo) {
            $this->command->warn('Debe existir al menos un Prefijo para correr este seeder.');
            return;
        }

        $roles = [
            'super_administrador' => Role::firstOrCreate(['name' => 'super_administrador']),
            'administrador'       => Role::firstOrCreate(['name' => 'administrador']),
            'entrenador'          => Role::firstOrCreate(['name' => 'entrenador']),
            'atleta'              => Role::firstOrCreate(['name' => 'atleta']),
        ];

        $disciplinaFutbolId = Disciplina::where('nombre_disciplina', 'futbol')->value('id') ?? Disciplina::first()->id ?? 1;
        $disciplinaBasquetId = Disciplina::where('nombre_disciplina', 'basquet')->value('id') ?? $disciplinaFutbolId;

        $usuariosSeed = [
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Uno', 'cedula' => '1234567', 'nacionalidad_id' => 1, 'correo' => 'usuario1@example.com', 'fecha_nacimiento' => '1990-01-01', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Avenida Principal 1'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1234567'],
                'credenciales' => ['password' => '1234567', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'super_administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => Cargo::where('nombre_cargo', 'presidente/a')->value('id')],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Dos', 'cedula' => '2345678', 'nacionalidad_id' => 1, 'correo' => 'usuario2@example.com', 'fecha_nacimiento' => '1991-02-02', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Calle Secundaria 2'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '2234567'],
                'credenciales' => ['password' => 'password123', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'entrenador',
                'perfil' => 'entrenador',
                'datos_perfil' => ['disciplina_id' => $disciplinaFutbolId, 'experiencia_anios' => null, 'fecha_ingreso' => null, 'certificaciones' => null],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Tres', 'cedula' => '3456789', 'nacionalidad_id' => 1, 'correo' => 'usuario3@example.com', 'fecha_nacimiento' => '1992-03-03', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Boulevard Tercero 3'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '3234567'],
                'credenciales' => ['password' => 'password123', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'entrenador',
                'perfil' => 'entrenador',
                'datos_perfil' => ['disciplina_id' => $disciplinaFutbolId, 'experiencia_anios' => null, 'fecha_ingreso' => null, 'certificaciones' => null],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Cuatro', 'cedula' => '12345678', 'nacionalidad_id' => 1, 'correo' => 'usuario4@example.com', 'fecha_nacimiento' => '1993-04-04', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Avenida Cuatro 4'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '4234567'],
                'credenciales' => ['password' => '1234567', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'atleta',
                'perfil' => 'atleta',
                'datos_perfil' => ['disciplina_ids' => [$disciplinaFutbolId, $disciplinaBasquetId], 'fecha_ingreso' => Carbon::now()->subYears(1)->format('Y-m-d')],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Cinco', 'cedula' => '87654321', 'nacionalidad_id' => 1, 'correo' => 'usuario5@example.com', 'fecha_nacimiento' => '1994-05-05', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Calle Cinco 5'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '5234567'],
                'credenciales' => ['password' => '1234567', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => Cargo::where('nombre_cargo', 'secretario/a')->value('id')],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Seis', 'cedula' => '45678901', 'nacionalidad_id' => 1, 'correo' => 'usuario6@example.com', 'fecha_nacimiento' => '1995-06-06', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Boulevard Seis 6'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '6234567'],
                'credenciales' => ['password' => '1234567', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'super_administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => Cargo::where('nombre_cargo', 'promotor/ra')->value('id')],
            ],
        ];

        DB::transaction(function () use ($usuariosSeed, $roles) {
            foreach ($usuariosSeed as $data) {
                
                $persona = Persona::create($data['persona']);

                Telefono::create([
                    'persona_id' => $persona->id,
                    'prefijo_id' => $data['telefono']['prefijo_id'],
                    'numero'     => $data['telefono']['numero'],
                ]);

                $user = User::create([
                    'persona_id' => $persona->id,
                    'password' => $data['credenciales']['password'],
                    'primera_sesion' => $data['credenciales']['primera_sesion'],
                    'cambiar_contrasena' => $data['credenciales']['cambiar_contrasena'],
                ]);

                $user->assignRole($roles[$data['rol']]);

                $perfilDatos = array_merge(['persona_id' => $persona->id], $data['datos_perfil']);

                if ($data['perfil'] === 'trabajador') {
                    Trabajador::create($perfilDatos);
                } elseif ($data['perfil'] === 'entrenador') {
                    Entrenador::create($perfilDatos);
                } elseif ($data['perfil'] === 'atleta') {
                    $disciplinaIds = $perfilDatos['disciplina_ids'] ?? null;
                    unset($perfilDatos['disciplina_ids']);

                    $atleta = Atleta::create($perfilDatos);

                    if (!empty($disciplinaIds)) {
                        $atleta->disciplinas()->sync($disciplinaIds);
                    }
                }
            }
        });
    }
}