<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolAdmin = Role::create(['name' => 'super_administrador']);
        $rolAdmin = Role::create(['name' => 'administrador']);
        $rolEntrenador = Role::create(['name' => 'entrenador']);
        $rolAtleta = Role::create(['name' => 'atleta']);
    }
}
