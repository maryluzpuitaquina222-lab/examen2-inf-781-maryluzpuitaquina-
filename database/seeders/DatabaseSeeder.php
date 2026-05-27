<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --- Permisos ---
        $permisosWeb = [
            'ver productos',
            'editar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
            'confirmar entrega'
        ];
        foreach ($permisosWeb as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // --- Roles (todos con guard web) ---
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $supervisor = Role::firstOrCreate(['name' => 'Supervisor', 'guard_name' => 'web']);
        $almacenista = Role::firstOrCreate(['name' => 'Almacenista', 'guard_name' => 'web']);
        $repartidor = Role::firstOrCreate(['name' => 'Repartidor', 'guard_name' => 'web']);

        // --- Asignar permisos a roles ---
        $admin->givePermissionTo($permisosWeb);
        $supervisor->givePermissionTo(['ver productos','editar productos','registrar movimiento','aprobar movimiento']);
        $almacenista->givePermissionTo(['ver productos','registrar movimiento']);
        $repartidor->givePermissionTo(['confirmar entrega']);

        // --- Usuarios ---
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@almatrack.com'],
            ['name' => 'Administrador', 'password' => Hash::make('password')]
        );
        $adminUser->assignRole('Admin');

        $supervisorUser = User::firstOrCreate(
            ['email' => 'supervisor@almatrack.com'],
            ['name' => 'Supervisor', 'password' => Hash::make('password')]
        );
        $supervisorUser->assignRole('Supervisor');

        $almacenistaUser = User::firstOrCreate(
            ['email' => 'almacenista@almatrack.com'],
            ['name' => 'Almacenista', 'password' => Hash::make('password')]
        );
        $almacenistaUser->assignRole('Almacenista');

        $repartidorUser = User::firstOrCreate(
            ['email' => 'repartidor@almatrack.com'],
            ['name' => 'Repartidor', 'password' => Hash::make('password')]
        );
        $repartidorUser->assignRole('Repartidor');
    }
}
