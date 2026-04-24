<x-app-layout>

    @if (session('mostrar_bienvenida'))
        <div x-data="{ showSplash: true }" 
             x-init="setTimeout(() => showSplash = false, 2500)" 
             x-show="showSplash"
             x-transition:leave="transition ease-in duration-700"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-gradient-to-r from-blue-400 to-blue-300 text-white">
            
            <div class="flex flex-col items-center">
                <img src="{{ asset('img/logo_imdebruz_antorcha_blanco.png') }}" alt="Logo Institucional" width="600" height="200" class="absolute opacity-30 [mask-image:linear-gradient(to_right,black_10%,transparent_100%)] -left-32 -bottom-24">
                <img src="{{ asset('img/imdebruz_logo_blanco_texto.png') }}" alt="Logo Institucional" width="250" height="200" class="absolute top-5">
                <img src="{{ asset('img/maria_lionza.png') }}" alt="Logo Institucional" width="1200" height="200" class="absolute opacity-40 [mask-image:linear-gradient(to_bottom,black_20%,transparent_100%)] -right-24 md:-right-52 bottom-0 transform -scale-x-100">
                
                <h1 class="text-5xl font-bold mb-2">¡Bienvenido!</h1>
                <h2 class="text-xl font-light mb-8">{{ auth()->user()->persona->nombre }} {{ auth()->user()->persona->apellido }}</h2>
                
                <svg class="w-10 h-10 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-4 text-sm font-medium text-teal-100 tracking-widest uppercase">Preparando tu entorno...</p>
                <div class="absolute bottom-0 flex space-x-6 mt-8 animate-bounce">
                    <i class="bx bx-dumbbell text-4xl text-white mb-4 opacity-50"></i>
                    <i class="bx bx-run text-4xl text-white mb-4 opacity-50"></i>
                    <i class="bx bx-medal text-4xl text-white mb-4 opacity-50"></i>
                </div>
            </div>
        </div>
    @endif

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
