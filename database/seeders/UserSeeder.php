<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permisosWeb = [
            'ver productos',
            'editar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles'
        ];
        foreach ($permisosWeb as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        $permisosApi = ['confirmar entrega'];
        foreach ($permisosApi as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'api']);
        }

        // Crear roles
        foreach (['Admin','Supervisor','Almacenista','Repartidor'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Crear usuarios y asignar roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@almatrack.com'],
            ['name' => 'Administrador', 'password' => Hash::make('password')]
        );
        $admin->assignRole('Admin');
        $admin->givePermissionTo($permisosWeb);

        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@almatrack.com'],
            ['name' => 'Supervisor', 'password' => Hash::make('password')]
        );
        $supervisor->assignRole('Supervisor');
        $supervisor->givePermissionTo(['ver productos','editar productos','registrar movimiento','aprobar movimiento']);

        $almacenista = User::firstOrCreate(
            ['email' => 'almacenista@almatrack.com'],
            ['name' => 'Almacenista', 'password' => Hash::make('password')]
        );
        $almacenista->assignRole('Almacenista');
        $almacenista->givePermissionTo(['ver productos','registrar movimiento']);

        $repartidor = User::firstOrCreate(
            ['email' => 'repartidor@almatrack.com'],
            ['name' => 'Repartidor', 'password' => Hash::make('password')]
        );
        $repartidor->assignRole('Repartidor');
        $repartidor->givePermissionTo(['confirmar entrega']);
    }
}
