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
        $cargoAdministradorId = Cargo::where('nombre_cargo', 'secretario/a')->value('id') ?? Cargo::first()->id ?? 1;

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
                // Roles múltiples y perfiles múltiples
                'rol' => ['entrenador', 'atleta'],
                'perfil' => ['entrenador', 'atleta'],
                'datos_perfil' => [
                    'disciplina_id' => $disciplinaFutbolId,
                    'disciplina_ids' => [$disciplinaFutbolId],
                    'experiencia_anios' => null,
                    'fecha_ingreso' => null,
                    'certificaciones' => null,
                ],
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
                'datos_perfil' => ['disciplina_ids' => [$disciplinaFutbolId, $disciplinaBasquetId]],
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
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Siete', 'cedula' => '56789012', 'nacionalidad_id' => 1, 'correo' => 'usuario7@example.com', 'fecha_nacimiento' => '1996-07-07', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Calle Siete 7'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '7234567'],
                'credenciales' => ['password' => 'adminpass1', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Ocho', 'cedula' => '67890123', 'nacionalidad_id' => 1, 'correo' => 'usuario8@example.com', 'fecha_nacimiento' => '1997-08-08', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Avenida Ocho 8'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '8234567'],
                'credenciales' => ['password' => 'adminpass2', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Nueve', 'cedula' => '78901234', 'nacionalidad_id' => 1, 'correo' => 'usuario9@example.com', 'fecha_nacimiento' => '1998-09-09', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Boulevard Nueve 9'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '9234567'],
                'credenciales' => ['password' => 'adminpass3', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Diez', 'cedula' => '89012345', 'nacionalidad_id' => 1, 'correo' => 'usuario10@example.com', 'fecha_nacimiento' => '1999-10-10', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Calle Diez 10'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1034567'],
                'credenciales' => ['password' => 'adminpass4', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Once', 'cedula' => '90123456', 'nacionalidad_id' => 1, 'correo' => 'usuario11@example.com', 'fecha_nacimiento' => '2000-11-11', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Avenida Once 11'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1134567'],
                'credenciales' => ['password' => 'adminpass5', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Doce', 'cedula' => '01234567', 'nacionalidad_id' => 1, 'correo' => 'usuario12@example.com', 'fecha_nacimiento' => '2001-12-12', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Boulevard Doce 12'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1234568'],
                'credenciales' => ['password' => 'adminpass6', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Trece', 'cedula' => '11234567', 'nacionalidad_id' => 1, 'correo' => 'usuario13@example.com', 'fecha_nacimiento' => '2002-01-13', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Calle Trece 13'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1334567'],
                'credenciales' => ['password' => 'adminpass7', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Catorce', 'cedula' => '21234567', 'nacionalidad_id' => 1, 'correo' => 'usuario14@example.com', 'fecha_nacimiento' => '2003-02-14', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Avenida Catorce 14'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1434567'],
                'credenciales' => ['password' => 'adminpass8', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Quince', 'cedula' => '31234567', 'nacionalidad_id' => 1, 'correo' => 'usuario15@example.com', 'fecha_nacimiento' => '2004-03-15', 'genero_id' => 2, 'comunidad_id' => 2, 'direccion' => 'Boulevard Quince 15'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1534567'],
                'credenciales' => ['password' => 'adminpass9', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
            [
                'persona' => ['nombre' => 'Usuario', 'apellido' => 'Dieciseis', 'cedula' => '41234567', 'nacionalidad_id' => 1, 'correo' => 'usuario16@example.com', 'fecha_nacimiento' => '2005-04-16', 'genero_id' => 1, 'comunidad_id' => 2, 'direccion' => 'Calle Dieciseis 16'],
                'telefono' => ['prefijo_id' => $prefijo->id, 'numero' => '1634567'],
                'credenciales' => ['password' => 'adminpass10', 'primera_sesion' => false, 'cambiar_contrasena' => false],
                'rol' => 'administrador',
                'perfil' => 'trabajador',
                'datos_perfil' => ['cargo_id' => $cargoAdministradorId],
            ],
        ];

        DB::transaction(function () use ($usuariosSeed) {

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

                // Asignar roles (soporta string o array)
                $user->assignRole((array) $data['rol']);

                // Crear perfiles según corresponda
                $perfiles = (array) $data['perfil'];

                foreach ($perfiles as $perfil) {
                    if ($perfil === 'trabajador') {
                        Trabajador::create([
                            'persona_id' => $persona->id,
                            'cargo_id'   => $data['datos_perfil']['cargo_id'] ?? null,
                        ]);
                    } 
                    elseif ($perfil === 'entrenador') {
                        Entrenador::create([
                            'persona_id'        => $persona->id,
                            'disciplina_id'     => $data['datos_perfil']['disciplina_id'] ?? $disciplinaFutbolId,
                            'experiencia_anios' => $data['datos_perfil']['experiencia_anios'] ?? null,
                            'fecha_ingreso'     => $data['datos_perfil']['fecha_ingreso'] ?? null,
                            'certificaciones'   => $data['datos_perfil']['certificaciones'] ?? null,
                        ]);
                    } 
                    elseif ($perfil === 'atleta') {
                        $atleta = Atleta::create([
                            'persona_id' => $persona->id,
                        ]);

                        // Obtener IDs de disciplinas para la tabla pivote
                        $disciplinasSync = $data['datos_perfil']['disciplina_ids'] 
                            ?? (isset($data['datos_perfil']['disciplina_id']) ? [$data['datos_perfil']['disciplina_id']] : []);

                        if (!empty($disciplinasSync)) {
                            $atleta->disciplinas()->sync($disciplinasSync);
                        }
                    }
                }
            }
        });
    }
}