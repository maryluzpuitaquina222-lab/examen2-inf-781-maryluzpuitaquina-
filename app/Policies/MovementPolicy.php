<?php

namespace App\Policies;

use App\Models\User;

class MovementPolicy
{
    /**
     * Determina si el usuario puede registrar un movimiento en un almacén específico.
     */
    public function create(User $user, $warehouseId): bool
    {
        // Si no tiene el permiso base en la web, denegar de inmediato
        if (!$user->hasPermissionTo('registrar movimiento')) {
            return false;
        }

        // Si su rol es 'almacenista', obligatoriamente su warehouse_id debe coincidir
        if ($user->hasRole('almacenista')) {
            return (int) $user->warehouse_id === (int) $warehouseId;
        }

        // El admin y el supervisor pasan directo si tienen el permiso
        return true;
    }

    /**
     * Determina si el usuario puede aprobar un movimiento.
     */
    public function approve(User $user): bool
    {
        // Solo quien tenga el permiso explícito de aprobar
        return $user->hasPermissionTo('aprobar movimiento');
    }
}