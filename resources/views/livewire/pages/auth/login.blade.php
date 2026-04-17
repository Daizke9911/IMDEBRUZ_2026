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

<div class="flex min-h-screen w-full overflow-hidden bg-gradient-to-r from-blue-400 to-blue-200">
    <!-- Session Status -->
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    <div class="flex flex-col w-full lg:w-[50%] transition-all duration-700 ease-in-out">
        
        <div class="bg-blue-600 border-b-2 border-x-2 border-white inser-shadow-xl inset-shadow-blue-500 shadow-blue-500 rounded-b-3xl lg:rounded-b-full p-8 flex flex-col items-center lg:items-start justify-center
        {{-- lg:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-50%),calc(100%-47px)_100%,20px_100%,0_calc(100%-0px),0_20px)]  --}}
        ">
            <img src="{{ asset('img/logo_recordato_imdebruz.png') }}" alt="IMDEBRUZ Logo" class="lg:hidden lg:w-[90%] h-24 mb-4 bg-white px-2 rounded-xl">
                
        </div>

        <div class="w-[calc(100%-100px)] lg:w-[calc(100%-150px)] my-10 lg:my-auto mx-auto px-6 py-12 flex flex-col bg-white text-gray-800 shadow-2xl shadow-black/50 max-lg:border-2 rounded-xl">
            <div class="flex flex-col items-center mx-auto mb-6 ">
                <h2 class="text-4xl font-bold mb-4 text-center text-gray-800">Iniciar Sesión</h2>
                <p class="text-gray-700 text-center">Bienvenido de Vuelta</p>
            </div>
            
            <form wire:submit="login" class="my-auto">
                <div class="relative mt-4">
                    <input wire:model="form.cedula" type="text" id="cedula" name="cedula" 
                        class="peer block w-full rounded-lg border border-gray-300 bg-transparent px-4 pb-2.5 pt-6 text-md text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600" 
                        placeholder=" " required autofocus autocomplete="username" />
                    
                    <label for="cedula" 
                        class="absolute left-4 top-4 z-10 origin-[0] -translate-y-3 scale-75 transform cursor-text text-md text-gray-500 duration-300 
                        peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 
                        peer-focus:-translate-y-3 peer-focus:scale-75 peer-focus:text-blue-600">
                        Cédula de Identidad
                    </label>
                    
                    <x-input-error :messages="$errors->get('form.cedula')" class="mt-2" />
                </div>

                <div class="relative mt-5">
                    <input wire:model="form.password" type="password" id="password" name="password" 
                        class="peer block w-full rounded-lg border border-gray-300 bg-transparent px-4 pb-2.5 pt-6 text-sm text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600" 
                        placeholder=" " required autocomplete="current-password" />
                    
                    <label for="password" 
                        class="absolute left-4 top-4 z-10 origin-[0] -translate-y-3 scale-75 transform cursor-text text-sm text-gray-500 duration-300 
                        peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 
                        peer-focus:-translate-y-3 peer-focus:scale-75 peer-focus:text-blue-600">
                        Contraseña
                    </label>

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

        <div class="text-sm text-white text-center bg-blue-600 w-full pt-12 pb-2 shadow-inner shadow-blue-700 border-t-2 border-x-2 border-white rounded-t-full
        {{-- lg:[clip-path:polygon(0px_0,calc(100%-47px)_0,100%_50%,100%_calc(100%-0px),calc(100%-0px)_100%,20px_100%,0_calc(100%-0px),0_20px)] --}}
        ">
            <p>Derechos reservados</p>
        </div>

    </div>
    
    <div class="hidden lg:flex flex-1 items-center justify-center transition-all duration-1000 ease-in-out transform
                lg:w-[50%] lg:visible lg:opacity-100
                lg:translate-x-0
                lg:max-w-none">
        
        <div class="w-full h-full">
            <x-imagenes-login />
        </div>
    </div>
        

</div>
