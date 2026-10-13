<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Validation\ValidationException;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;
    
    // Contador para forzar el refresco del componente flotante en cada clic fallido
    public int $errorCount = 0;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        try {
            $this->validate();
            $this->form->authenticate();
        } catch (ValidationException $e) {
            $this->errorCount++;
            throw $e;
        }

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex min-h-screen w-full overflow-hidden bg-gradient-to-r from-blue-400 to-blue-200 relative">

    {{-- ALERTA FLOTANTE DE ERRORES (MINIMALISTA) --}}
    @if ($errors->any())
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="-translate-y-10 opacity-0 scale-95"
             x-transition:enter-end="translate-y-0 opacity-100 scale-100"
             x-transition:leave="transform ease-in duration-200 transition"
             x-transition:leave-start="translate-y-0 opacity-100 scale-100"
             x-transition:leave-end="-translate-y-10 opacity-0 scale-95"
             class="fixed top-8 left-1/2 transform -translate-x-1/2 z-[100] w-full max-w-sm px-4"
             wire:key="errors-alert-{{ $errorCount }}">
            
            <div class="flex items-center gap-3 p-3 px-4 bg-white/95 backdrop-blur-sm border border-red-100 rounded-2xl shadow-xl shadow-blue-900/10">
                <div class="flex-shrink-0 flex items-center justify-center bg-red-50 text-red-500 rounded-full p-1.5">
                    <i class='bx bx-info-circle text-lg'></i>
                </div>
                <div class="flex-1 text-sm text-gray-600 font-medium tracking-wide">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0.5 last:mb-0">{{ $error }}</p>
                    @endforeach
                </div>
                <div class="flex-shrink-0 pl-2">
                    <button @click="show = false" class="flex text-gray-300 hover:text-gray-600 transition-colors rounded-full p-1 hover:bg-gray-100">
                        <i class='bx bx-x text-lg'></i>
                    </button>
                </div>
            </div>
        </div>
    @endif
    {{-- FIN ALERTA FLOTANTE --}}

    <div class="flex flex-col justify-between h-screen w-full lg:w-[45%] transition-all duration-700 ease-in-out overflow-auto">
        
        <div class="w-full h-10 bg-blue-600 border-b-2 border-white inser-shadow-xl inset-shadow-blue-500 shadow-blue-500 rounded-b-3xl lg:rounded-b-full flex flex-col items-center lg:items-start justify-center">
        </div>

        <div class="w-full md:w-[calc(95%)] lg:w-[calc(80%)] my-auto mx-auto px-6 py-5 flex flex-col bg-gray-50 border-y-8 border-white text-gray-800 shadow-md max-lg:border-2 rounded-xl">
            <div class="flex flex-col items-center mx-auto max-xl:mx-8">
                <a href="{{ route('login') }}" class="flex max-lg:flex-col items-center justify-center mb-4">
                    <img src="{{ asset('img/logo_imdebruz_antorcha_azul.png') }}" alt="IMDEBRUZ Logo" class="flex h-32 mx-auto">
                    <img src="{{ asset('img/imdebruz_texto.png') }}" alt="IMDEBRUZ Logo" class="flex h-16 mx-auto">
                </a>
            </div>
            
            <form wire:submit="login" class="my-auto" x-data="{showPassword: false}">
                <div class="relative mt-4">
                    <input wire:model="form.cedula" type="text" id="cedula" name="cedula" 
                        class="bg-white peer block w-full rounded-lg border border-gray-300 bg-transparent px-4 pb-2.5 pt-6 text-md text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600" 
                        placeholder=" " required autofocus autocomplete="username" />
                    
                    <label for="cedula" 
                        class="absolute left-4 top-4 z-10 origin-[0] -translate-y-3 scale-75 transform cursor-text text-md text-gray-500 duration-300 
                        peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 
                        peer-focus:-translate-y-3 peer-focus:scale-75 peer-focus:text-blue-600">
                        Cédula de Identidad
                    </label>
                </div>

                <div class="relative mt-5">

                    <input wire:model="form.password" :type="showPassword ? 'text' : 'password'"  id="password" name="password" 
                        class="bg-white peer block w-full rounded-lg border border-gray-300 bg-transparent px-4 pb-2.5 pt-6 text-md text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600" 
                        placeholder=" " required autocomplete="current-password" />
                    <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                        <i class='bx text-xl' :class="showPassword ? 'bx-hide' : 'bx-show'"></i>
                    </button>
                    
                    <label for="password" 
                        class="absolute left-4 top-4 z-10 origin-[0] -translate-y-3 scale-75 transform cursor-text text-md text-gray-500 duration-300 
                        peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 
                        peer-focus:-translate-y-3 peer-focus:scale-75 peer-focus:text-blue-600">
                        Contraseña
                    </label>
                </div>

                <div class="block mt-5">
                    <label for="remember" class="inline-flex items-center cursor-pointer">
                        <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex flex-col items-center mt-6">
                    <button class="w-full p-4 rounded-md text-white justify-center bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 transition-colors"  wire:loading.attr="disabled" wire:target="login">
                        <span wire:loading.remove wire:target="login">{{ __('Log in') }}</span>
                        <span wire:loading wire:target="login"><i class='bx bx-loader-alt animate-spin mr-2'></i>Iniciando sesión...</span>
                    </button>

                    @if (Route::has('password.request'))
                        <a class="mt-3 py-3 w-full text-sm text-center text-gray-500 hover:text-blue-600 rounded-md hover:bg-gray-200 active:bg-transparent focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors" href="{{ route('password.request') }}" wire:navigate>
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                    
                    {{-- REDES SOCIALES --}}
                    <div class="mt-6 flex justify-center items-center space-x-6 w-full pt-4 border-t border-gray-100">
                        <a href="https://www.instagram.com/imdebruzbruzual/" target="_blank" class="text-gray-400 hover:text-pink-600 transform hover:scale-110 transition-all duration-300" title="Síguenos en Instagram">
                            <i class='bx bxl-instagram text-3xl'></i>
                        </a>
                        <a href="https://www.facebook.com/imdebruz.bruzual.5/" target="_blank" class="text-gray-400 hover:text-blue-600 transform hover:scale-110 transition-all duration-300" title="Síguenos en Facebook">
                            <i class='bx bxl-facebook-circle text-3xl'></i>
                        </a>
                        <a href="https://www.tiktok.com/@imdebruz.bruzual?_r=1&_t=ZS-96p9EOEr8BF" target="_blank" class="text-gray-400 hover:text-black transform hover:scale-110 transition-all duration-300" title="Síguenos en TikTok">
                            <i class='bx bxl-tiktok text-3xl'></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="flex items-center justify-center text-sm text-white text-center bg-blue-600 w-full h-10 shadow-inner shadow-blue-700 border-t-2 border-t-white rounded-t-full">
        </div>

    </div>
    
    <div class="hidden lg:flex flex-1 items-center justify-center transition-all duration-1000 ease-in-out transform
                lg:w-[55%] lg:visible lg:opacity-100
                lg:translate-x-0
                lg:max-w-none">
        
        <div class="w-full h-full">
            <x-imagenes-login />
        </div>
    </div>
        

</div>