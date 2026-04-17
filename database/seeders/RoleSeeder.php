<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['sigla_rol' => 'admin', 'descripcion' => 'Administrador'],
            ['sigla_rol' => 'ent', 'descripcion' => 'Entrenador'],
            ['sigla_rol' => 'atl', 'descripcion' => 'Atleta'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['sigla_rol' => $role['sigla_rol']], ['descripcion' => $role['descripcion']]);
        }
    }
}
