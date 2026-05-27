<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Policies\MovementPolicy;

class MovementController extends Controller
{
    public function store(Request $request)
    {
        $warehouseId = $request->input('warehouse_id');

        // Verificar permiso usando la Policy
        Gate::allowIf(fn ($user) =>
            (new MovementPolicy)->create($user, $warehouseId)
        );

        // Aquí puedes guardar en BD si tienes modelo Movement

        return redirect('/movements')
            ->with('success', 'Movimiento registrado con éxito');
    }

    public function approve()
    {
        // Verificar permiso para aprobar
        Gate::allowIf(fn ($user) =>
            (new MovementPolicy)->approve($user)
        );

        return redirect('/movements')
            ->with('success', 'Movimiento aprobado con éxito');
    }
}
