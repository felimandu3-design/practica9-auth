<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Mi Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-2 text-lg font-bold">Bienvenido, {{ $user->name }}</p>
                    <p class="text-gray-600">Correo: {{ $user->email }}</p>
                    <p class="text-gray-600">Teléfono: {{ $user->telefono }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>