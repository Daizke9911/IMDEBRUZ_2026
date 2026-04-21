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

/*         //LOGIN
        Permission::create(['name' => 'sesion de administrador']);
        Permission::create(['name' => 'sesion de entrenador']);
        Permission::create(['name' => 'eliminar escuelas']);

        //MODULO DE ESCUELAS / CLUBES
        Permission::create(['name' => 'crear escuelas']);
        Permission::create(['name' => 'editar escuelas']);
        Permission::create(['name' => 'mostrar escuelas']);
        Permission::create(['name' => 'eliminar escuelas']);

        //MODULO DE USUARIO
        Permission::create(['name' => 'modulo de usuario']);

        //MODULO DE ENTRENADOR
        Permission::create(['name' => 'modulo de entrenador']);

        //MODULO DE ATLETA
        Permission::create(['name' => 'modulo de atleta']);
        
        Permission::create(['name' => 'crear entrenadores']);
        Permission::create(['name' => 'eliminar entrenadores']); */

        // 3. Asignamos las llaves a los llaveros
/*         
        // El administrador tiene TODO
        $rolAdmin->syncPermissions(Permission::all()); 

        // El entrenador solo tiene acceso a lo básico de escuelas (Ejemplo)
        $rolEntrenador->givePermissionTo('crear escuelas');
        $rolEntrenador->givePermissionTo('editar escuelas'); */
    }
}
