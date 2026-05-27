<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Productos - AlmaTrack') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border border-gray-200">

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded text-sm font-medium shadow-sm flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800">Lista de Productos en Inventario</h3>

                    <div class="flex items-center space-x-2">
                        @can('ver productos')
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-semibold rounded-md shadow-sm transition duration-150">
                                Ver Productos
                            </a>
                        @endcan

                        <form action="{{ url('/movements') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-md shadow-sm transition duration-150">
                                Registrar Movimiento
                            </button>
                        </form>

                        @can('crear productos')
                            <form action="{{ route('products.store') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-md shadow-sm transition duration-150">
                                    + Añadir Producto
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                <div class="w-full overflow-x-auto border border-gray-200 rounded-md shadow-sm bg-white mb-6">
                    <table class="min-w-full divide-y divide-gray-200 bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider border-b">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider border-b">PRODUCTO</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider border-b">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 border-b">1</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 border-b">Batería Litio Smart ESP32</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex items-center space-x-2 border-b">

                                    @can('editar productos')
                                        <form action="{{ route('products.update', 1) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1.5 px-3 rounded text-xs shadow-sm transition duration-150">
                                                Editar
                                            </button>
                                        </form>
                                    @endcan

                                    @can('eliminar productos')
                                        <form action="{{ route('products.destroy', 1) }}" method="POST" onsubmit="return confirm('¿Segura que deseas eliminar este producto?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded text-xs shadow-sm transition duration-150">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @can('aprobar movimiento')
                    <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-r shadow-sm">
                        <h4 class="text-sm font-bold text-yellow-800 uppercase tracking-wider">Panel de Control de Supervisor</h4>
                        <p class="text-xs text-yellow-700 mt-1">Tienes movimientos pendientes de aprobación globales en AlmaTrack.</p>
                        <form action="{{ url('/movements/approve') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white text-xs font-bold py-2 px-4 rounded shadow-sm">
                                Aprobar Movimientos Pendientes
                            </button>
                        </form>
                    </div>
                @endcan

                @can('gestionar roles')
                    <div class="mt-6 p-6 bg-purple-50 border-l-4 border-purple-600 rounded-r shadow-sm">
                        <h3 class="text-lg font-bold text-purple-900 flex items-center">
                            PANEL DE ADMINISTRACIÓN CENTRAL
                        </h3>
                        <p class="text-sm text-purple-700 mt-1">
                            Tienes acceso total al control de usuarios, auditorías de seguridad y matriz de políticas RBAC en AlmaTrack.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('roles.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded shadow-sm transition duration-150">
                                Gestionar Roles y Permisos del Sistema
                            </a>
                        </div>
                    </div>
                @endcan

            </div> </div>
    </div>
</x-app-layout>
