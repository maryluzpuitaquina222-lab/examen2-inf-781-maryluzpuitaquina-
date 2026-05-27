<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiProductController extends Controller
{
    // Listar productos para la app móvil
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Lista de productos para el repartidor (Acceso API concedido)'
        ], 200);
    }

    // Confirmar la entrega de un pedido
    public function confirmDelivery($id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Entrega del pedido ' . $id . ' confirmada correctamente'
        ], 200);
    }
}