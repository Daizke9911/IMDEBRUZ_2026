<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder de Permisos para el Módulo: Gestión de Planes Físicos.
 *
 * Reglas del Negocio implementadas:
 *  - Regla de Exclusividad de Creación: solo 'entrenador' puede crear.
 *  - Regla de Auditoría y Mantenimiento: 'trabajador' puede ver, editar y eliminar.
 */
class PlanFisicoPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos
        $permisos = [
            'crear-plan-fisico',
            'editar-plan-fisico',
            'eliminar-plan-fisico',
            'ver-plan-fisico',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // Rol: entrenador — puede crear, editar, ver (NO eliminar masivamente)
        $rolEntrenador = Role::firstOrCreate(['name' => 'entrenador', 'guard_name' => 'web']);
        $rolEntrenador->givePermissionTo([
            'crear-plan-fisico',
            'editar-plan-fisico',
            'ver-plan-fisico',
        ]);

        // Rol: trabajador — puede ver, editar y eliminar (NO crear)
        $rolTrabajador = Role::firstOrCreate(['name' => 'trabajador', 'guard_name' => 'web']);
        $rolTrabajador->givePermissionTo([
            'ver-plan-fisico',
            'editar-plan-fisico',
            'eliminar-plan-fisico',
        ]);

        // Rol: administrador / super_administrador — acceso total
        foreach (['administrador', 'super_administrador'] as $rol) {
            $r = Role::firstOrCreate(['name' => $rol, 'guard_name' => 'web']);
            $r->givePermissionTo($permisos);
        }

        $this->command->info('✅ Permisos de Planes Físicos registrados correctamente.');
    }
}
