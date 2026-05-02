<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/png" href="{{ asset('img/logo_imdebruz_antorcha_azul.png') }}">

        <title>{{ $title ?? 'IMDEBRUZ WEB' }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="text-gray-900 font-sans antialiased"
    x-data="{
              tema: '{{ Auth::user()->tema_color ?? 'default' }}',
              temas: {
                  'default': { bg: 'bg-blue-600', bgTwo: 'bg-sky-50', bgThre: 'bg-indigo-100', bgFour: 'bg-gradient-to-r from-blue-400 to-blue-300',border: 'border-blue-600', maxBg: 'max-md:bg-blue-600', mdBg: 'md:bg-blue-600', text: 'text-blue-600', ringH: 'hover:ring-blue-300', ringF: 'focus:ring-blue-400', bgDark: 'bg-blue-400' },
                  'zinc': { bg: 'bg-zinc-800', bgTwo: 'bg-zinc-300', bgThre: 'bg-zinc-100',bgFour: 'bg-gradient-to-r from-zinc-400 to-zinc-300' ,border: 'border-zinc-800', maxBg: 'max-md:bg-zinc-800', mdBg: 'md:bg-zinc-800', text: 'text-zinc-800', ringH: 'hover:ring-zinc-400', ringF: 'focus:ring-zinc-500', bgDark: 'bg-zinc-500' },
                  'rose': { bg: 'bg-rose-500', bgTwo: 'bg-pink-50',bgThre: 'bg-pink-100',bgFour: 'bg-gradient-to-r from-pink-400 to-pink-300' ,border: 'border-rose-500', maxBg: 'max-md:bg-rose-500', mdBg: 'md:bg-rose-500', text: 'text-rose-500', ringH: 'hover:ring-rose-300', ringF: 'focus:ring-rose-400', bgDark: 'bg-rose-300' },
                  'emerald': { bg: 'bg-emerald-500', bgTwo: 'bg-emerald-50',bgThre: 'bg-emerald-100',bgFour: 'bg-gradient-to-r from-emerald-400 to-emerald-300' ,border: 'border-emerald-500', maxBg: 'max-md:bg-emerald-500', mdBg: 'md:bg-emerald-500', text: 'text-emerald-500', ringH: 'hover:ring-emerald-300', ringF: 'focus:ring-emerald-400', bgDark: 'bg-emerald-300' },
                  'red': { bg: 'bg-red-600', bgTwo: 'bg-rose-50' ,bgThre: 'bg-red-100',bgFour: 'bg-gradient-to-r from-red-400 to-red-300' ,border: 'border-red-600', maxBg: 'max-md:bg-red-600', mdBg: 'md:bg-red-600', text: 'text-red-600', ringH: 'hover:ring-red-300', ringF: 'focus:ring-red-400', bgDark: 'bg-red-400' },
                  'amber': { bg: 'bg-amber-500', bgTwo: 'bg-amber-100' ,bgThre: 'bg-amber-100' ,bgFour: 'bg-gradient-to-r from-amber-400 to-amber-300' ,border: 'border-amber-500', maxBg: 'max-md:bg-amber-500', mdBg: 'md:bg-amber-500', text: 'text-amber-500', ringH: 'hover:ring-amber-300', ringF: 'focus:ring-amber-400', bgDark: 'bg-amber-400' },
                  'purple': { bg: 'bg-purple-600', bgTwo: 'bg-purple-100' , bgThre: 'bg-violet-100', bgFour: 'bg-gradient-to-r from-purple-400 to-purple-300',border: 'border-purple-600', maxBg: 'max-md:bg-purple-600', mdBg: 'md:bg-purple-600', text: 'text-purple-600', ringH: 'hover:ring-purple-300', ringF: 'focus:ring-purple-400', bgDark: 'bg-purple-300' },
              }
          }"
          @tema-actualizado.window="tema = $event.detail.color">

        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden"
        :class="temas[tema].bgTwo">

            <div x-show="sidebarOpen" @click="sidebarOpen = false"
                x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-40 bg-gray-600 bg-opacity-20 md:hidden" style="display: none;"></div>

            {{--BARRA LATERAL--}}
            <livewire:layout.sidebar />

            <div class="flex-1 flex flex-col md:ml-72 transition-all duration-300 ease-in-out h-screen w-screen md:border-b-8 md:border-r-8"
            :class="temas[tema].border">

                {{--PARTE SUPERIOR--}}
                <livewire:layout.header />

                <main class="flex-1 overflow-y-auto m-2 p-4 md:p-8 lg:p-12 rounded-3xl shadow-inner"
                :class="temas[tema].bgThre">
                    {{ $slot }}
                </main>

            </div>
        </div>

        <x-alertas-tostadas />

        @if (session('mostrar_bienvenida'))
            <div x-data="{ showSplash: true }" 
                x-init="setTimeout(() => showSplash = false, 2500)" 
                x-show="showSplash"
                x-transition:leave="transition ease-in duration-700"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-[100] flex flex-col items-center justify-center text-white bg-white"
                :class="temas[tema].bgFour">
                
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
                    <p class="mt-4 text-sm font-medium text-white tracking-widest uppercase">Preparando tu entorno...</p>
                    <div class="absolute bottom-0 flex space-x-6 mt-8 animate-bounce">
                        <i class="bx bx-dumbbell text-4xl text-white mb-4 opacity-50"></i>
                        <i class="bx bx-run text-4xl text-white mb-4 opacity-50"></i>
                        <i class="bx bx-medal text-4xl text-white mb-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        @endif

    </body>
</html>
