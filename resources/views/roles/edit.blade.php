<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Rol - AlmaTrack') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Nombre del Rol</label>
                        <input type="text" name="name" value="{{ $role->name }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Permisos</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($permissions as $permiso)
                                <label class="flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permiso->name }}"
                                           {{ $role->permissions->contains($permiso->id) ? 'checked' : '' }} class="mr-2">
                                    {{ $permiso->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                        Actualizar Rol
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
