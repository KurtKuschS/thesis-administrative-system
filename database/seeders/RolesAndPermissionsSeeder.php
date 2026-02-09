<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Crear Permisos
        Permission::create(['name' => 'ver productos']);
        Permission::create(['name' => 'crear productos']);
        Permission::create(['name' => 'editar productos']);
        Permission::create(['name' => 'eliminar productos']);

        // Crear Roles y Asignar Permisos
        $admin = Role::create(['name' => 'Admin']);
        $gestor = Role::create(['name' => 'Gestor']);
        $vendedor = Role::create(['name' => 'Vendedor']);

        // Asignar Permisos a Roles
        $admin->givePermissionTo(Permission::all());
        
        $gestor->givePermissionTo([
            'ver productos',
            'crear productos',
            'editar productos',
        ]);

        $vendedor->givePermissionTo([
            'ver productos',
        ]);
    }
}
