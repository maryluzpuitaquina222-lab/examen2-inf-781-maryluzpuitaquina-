<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Rol - AlmaTrack') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Nombre del Rol</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Guard</label>
                        <select name="guard_name" class="w-full border rounded px-3 py-2" required>
                            <option value="web">web</option>
                            <option value="api">api</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Permisos</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($permissions as $permiso)
                                <label class="flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permiso->name }}" class="mr-2">
                                    {{ $permiso->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Crear Rol
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
