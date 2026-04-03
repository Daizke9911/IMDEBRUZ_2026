<div>
    <div class="mb-6 text-center">
        <i class='bx bx-lock-open-alt text-5xl text-teal-600 mb-2'></i>
        <h2 class="text-xl font-bold text-gray-800">Actualiza tu contraseña</h2>
        <p class="text-sm text-gray-600 mt-2">
            ¡Hola! Por razones de seguridad institucional, es obligatorio cambiar la contraseña predeterminada (tu cédula) por una clave personal antes de ingresar al sistema.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="guardar" class="animate-fade-in">
        <div class="mt-4">
            <x-input-label for="password" value="Nueva Contraseña" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" required autofocus autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="button" wire:click="logout" class="text-sm text-red-500 hover:text-red-700 underline mr-auto" onclick="window.location.href='/logout'">
                Cancelar y Salir
            </button>

            <x-primary-button wire:loading.attr="disabled" wire:target="guardar">
                <span wire:loading.remove wire:target="guardar">Actualizar y Entrar</span>
                <span wire:loading wire:target="guardar">Actualizando...</span>
            </x-primary-button>
        </div>
    </form>
</div>