<x-guest-layout>
    <div class="h-screen flex justify-center items-center bg-gradient-to-r from-blue-400 to-blue-300">
        <div class="w-full max-w-md p-8 bg-white rounded-lg shadow-lg">
            <div class="mb-6 text-center">
                <i class='bx bx-lock-open-alt text-5xl text-teal-600 mb-2'></i>
                <h2 class="text-xl font-bold text-gray-800">Actualiza tu contraseña</h2>
                <p class="text-sm text-gray-600 mt-2">
                    ¡Hola! Por razones de seguridad institucional, es obligatorio cambiar la contraseña predeterminada (tu cédula) por una clave personal antes de ingresar al sistema.
                </p>
            </div>

            <form method="POST" action="{{ route('password.forzar.store') }}" class="animate-fade-in">
                @csrf

                <div class="mt-4">
                    <x-input-label for="password" value="Nueva Contraseña" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autofocus autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <div class="flex items-center justify-end mt-6 space-x-4">
                    <button class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition-colors" type="submit">
                        Actualizar y Entrar
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('password.forzar.logout') }}" class="mt-4 text-right">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 underline">
                    Cancelar y Salir
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>