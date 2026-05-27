<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar la caché de Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --- UNIVERSO WEB ---
        $pVerWeb   = Permission::create(['name' => 'ver productos', 'guard_name' => 'web']);
        $pCrearWeb = Permission::create(['name' => 'crear productos', 'guard_name' => 'web']);
        $pEditWeb  = Permission::create(['name' => 'editar productos', 'guard_name' => 'web']);
        $pElimWeb  = Permission::create(['name' => 'eliminar productos', 'guard_name' => 'web']);
        $pMovWeb   = Permission::create(['name' => 'registrar movimiento', 'guard_name' => 'web']);
        $pAprobWeb = Permission::create(['name' => 'aprobar movimiento', 'guard_name' => 'web']);
        $pRolesWeb = Permission::create(['name' => 'gestionar roles', 'guard_name' => 'web']);

        $admin       = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $supervisor  = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);
        $almacenista = Role::create(['name' => 'almacenista', 'guard_name' => 'web']);

        $admin->givePermissionTo(Permission::all()); 
        $supervisor->givePermissionTo([$pVerWeb, $pEditWeb, $pMovWeb, $pAprobWeb]);
        $almacenista->givePermissionTo([$pVerWeb, $pMovWeb]);

        // --- UNIVERSO API ---
        $pVerApi      = Permission::create(['name' => 'ver productos', 'guard_name' => 'api']);
        $pConfirmarApi = Permission::create(['name' => 'confirmar entrega', 'guard_name' => 'api']);

        $repartidor = Role::create(['name' => 'repartidor', 'guard_name' => 'api']);
        $repartidor->givePermissionTo([$pVerApi, $pConfirmarApi]);
    }
}