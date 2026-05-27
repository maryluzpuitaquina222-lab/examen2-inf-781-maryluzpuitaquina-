<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Roles - AlmaTrack') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Guard</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Permisos</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($roles as $role)
                            <tr>
                                <td class="px-6 py-4">{{ $role->name }}</td>
                                <td class="px-6 py-4">{{ $role->guard_name }}</td>
                                <td class="px-6 py-4">
                                    @foreach($role->permissions as $permiso)
                                        <span class="inline-block bg-purple-600 text-white px-2 py-1 rounded text-xs mr-1">
                                            {{ $permiso->name }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
