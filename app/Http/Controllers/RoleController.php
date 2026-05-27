<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // NO uses el constructor aquí, el error es por eso.

    public function index() {
        $roles = Role::where('guard_name', 'web')->get();
        return view('roles.index', compact('roles'));
    }

    public function updatePermissions(Request $request, Role $role) {
        if ($role->name === 'admin') {
            return back()->withErrors('No se puede modificar el rol admin.');
        }

        $role->syncPermissions($request->permissions);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Permisos actualizados');
    }
}
