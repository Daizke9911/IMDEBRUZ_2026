<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Session Status -->
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

<div class="min-h-screen lg:w-[40%] bg-gradient-to-b from-blue-600 to-blue-300 text-white flex flex-col items-center p-8 shadow-lg">
    
    <div class="bg-black bg-opacity-50 p-8 rounded-lg shadow-lg w-full max-w-md mt-4">
        <h2 class="text-3xl font-bold mb-4 text-center">Bienvenido de nuevo</h2>
        <p class="text-center text-sm text-gray-200">Inicia sesión para acceder a tu cuenta y gestionar tus proyectos.</p>
    </div>

    <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden rounded-lg my-auto text-gray-800">
        <form wire:submit="login">
            <div>
                <x-input-label for="cedula" value="Cédula de Identidad" class="text-gray-700" />
                
                <x-text-input wire:model="form.cedula" id="cedula" class="block mt-1 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="cedula" required autofocus autocomplete="username" />
                
                <x-input-error :messages="$errors->get('form.cedula')" class="mt-2" />
            </div>

            <div class="mt-5">
                <x-input-label for="password" :value="__('Password')" class="text-gray-700" />

                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <div class="block mt-5">
                <label for="remember" class="inline-flex items-center cursor-pointer">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-500 hover:text-blue-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3 bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 transition-colors">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <div class="mb-4 text-sm text-white text-center">
        ¿No tienes una cuenta? <a href="{{ route('register') }}" class="text-blue-900 font-extrabold hover:text-black transition-colors hover:underline" wire:navigate>Regístrate aquí</a>
    </div>

</div>
    <div class="hidden lg:block lg:w-[60%] bg-cover bg-center p-16 shadow-inner-lg shadow-black">
        <img src="{{ asset('img/foto-login-1.jpeg') }}" alt="Imagen de fondo" class="w-full h-full object-cover rounded-3xl">
    </div>
        

</div>
