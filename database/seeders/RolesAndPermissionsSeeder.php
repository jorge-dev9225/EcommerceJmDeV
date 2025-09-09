<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creando roles
        $adminRole = Role::firstOrCreate(['name' =>'admin']);
        $clienteRole = Role::firstOrCreate(['name' =>'cliente']);

        //definir permisos
        $adminPermissions = [
            'user-list', 'user-create', 'user-edit', 'user-delete', 'user-activate',
            'role-list', 'role-create', 'role-edit', 'role-delete', 'role-activate',
            'producto-list', 'producto-create', 'producto-edit', 'producto-delete', 'producto-activate',
            'pedido-list', 'pedido-anulate'
        ];

        $clientePermissions = [
            'pedido-view', 'pedido-cancel', 'perfil'
        ];

        //creando y asignando permisos
        foreach($adminPermissions as $permiso){
            $permissions = Permission::firstOrCreate(['name' => $permiso]);
            $adminRole->givePermissionTo($permissions);
        }

        foreach($clientePermissions as $permiso){
            $permissions = Permission::firstOrCreate(['name' => $permiso]);
            $clienteRole->givePermissionTo($permissions);
        }

        //crear usuarios y asignar roles
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@prueba.com'],
            ['name' => 'Admin', 'password' => bcrypt('admin12345')]
        );
        $adminUser->assignRole($adminRole);

        $clienteUser = User::firstOrCreate(
            ['email' => 'cliente@prueba.com'],
            ['name' => 'Cliente', 'password' => bcrypt('cliente12345')]
        );
        $clienteUser->assignRole($clienteRole);
    }
}
