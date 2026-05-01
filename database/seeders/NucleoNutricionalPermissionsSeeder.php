<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder de Permisos para el Módulo: Núcleo Nutricional.
 *
 * Reglas del Negocio implementadas:
 *  - Regla de Exclusividad de Creación: solo 'entrenador' puede crear.
 *  - Regla de Auditoría y Mantenimiento: 'trabajador' puede ver, editar y eliminar.
 */
class NucleoNutricionalPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos del módulo
        $permisos = [
            'crear-nucleo-nutricional',
            'editar-nucleo-nutricional',
            'eliminar-nucleo-nutricional',
            'ver-nucleo-nutricional',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // Rol: entrenador — puede crear, editar y ver (NO eliminar)
        $rolEntrenador = Role::firstOrCreate(['name' => 'entrenador', 'guard_name' => 'web']);
        $rolEntrenador->givePermissionTo([
            'crear-nucleo-nutricional',
            'editar-nucleo-nutricional',
            'ver-nucleo-nutricional',
        ]);

        // Rol: trabajador — puede ver, editar y eliminar (NO crear)
        $rolTrabajador = Role::firstOrCreate(['name' => 'trabajador', 'guard_name' => 'web']);
        $rolTrabajador->givePermissionTo([
            'ver-nucleo-nutricional',
            'editar-nucleo-nutricional',
            'eliminar-nucleo-nutricional',
        ]);

        // Rol: administrador / super_administrador — acceso total
        foreach (['administrador', 'super_administrador'] as $rol) {
            $r = Role::firstOrCreate(['name' => $rol, 'guard_name' => 'web']);
            $r->givePermissionTo($permisos);
        }

        $this->command->info('✅ Permisos de Núcleo Nutricional registrados correctamente.');
    }
}
