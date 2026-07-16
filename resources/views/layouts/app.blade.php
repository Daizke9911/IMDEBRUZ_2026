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

        <style>
            [x-cloak] { display: none !important; }

            /*ESTILOS PARA EL NUEVO FORMATO DE SELECCIONAR FECHA*/
            .wheel-col {
                height: 150px;
                overflow-y: scroll;
                scroll-snap-type: y mandatory;
                scroll-behavior: smooth;
                /* Firefox */
                scrollbar-width: none; 
                /* IE y Edge */
                -ms-overflow-style: none; 
                cursor: grab;
            }
            /* Chrome, Safari y Opera */
            .wheel-col::-webkit-scrollbar {
                display: none; 
            }
            .wheel-col:active {
                cursor: grabbing;
            }
            
            .wheel-item {
                height: 50px;
                scroll-snap-align: center;
            }
            
            .fade-overlay {
                /* Un gradiente que va de un gris sólido a transparente en el centro, y vuelve a gris abajo */
                background: linear-gradient(180deg, 
                    rgba(249, 250, 251, 1) 0%, 
                    rgba(249, 250, 251, 0) 35%, 
                    rgba(249, 250, 251, 0) 65%, 
                    rgba(249, 250, 251, 1) 100%);
            }
        </style>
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
                  'ocean': { bg: 'bg-slate-900', bgTwo: 'bg-slate-200', bgThre: 'bg-slate-50', bgFour: 'bg-gradient-to-r from-slate-800 to-teal-700', border: 'border-slate-900', maxBg: 'max-md:bg-slate-900', mdBg: 'md:bg-slate-900', text: 'text-teal-600', ringH: 'hover:ring-teal-400', ringF: 'focus:ring-teal-500', bgDark: 'bg-slate-800' },
                  'sunset': { bg: 'bg-orange-500', bgTwo: 'bg-orange-200', bgThre: 'bg-orange-50', bgFour: 'bg-gradient-to-r from-orange-400 to-purple-600', border: 'border-orange-500', maxBg: 'max-md:bg-orange-500', mdBg: 'md:bg-orange-500', text: 'text-purple-700', ringH: 'hover:ring-purple-400', ringF: 'focus:ring-purple-500', bgDark: 'bg-orange-700' },
                  'forest': { bg: 'bg-emerald-900', bgTwo: 'bg-emerald-200', bgThre: 'bg-stone-50', bgFour: 'bg-gradient-to-r from-emerald-800 to-amber-500', border: 'border-emerald-900', maxBg: 'max-md:bg-emerald-900', mdBg: 'md:bg-emerald-900', text: 'text-amber-600', ringH: 'hover:ring-amber-400', ringF: 'focus:ring-amber-500', bgDark: 'bg-emerald-950' },
                  'neon': { bg: 'bg-indigo-950', bgTwo: 'bg-indigo-200', bgThre: 'bg-slate-100', bgFour: 'bg-gradient-to-r from-indigo-900 to-pink-500', border: 'border-indigo-950', maxBg: 'max-md:bg-indigo-950', mdBg: 'md:bg-indigo-950', text: 'text-pink-600', ringH: 'hover:ring-pink-400', ringF: 'focus:ring-pink-500', bgDark: 'bg-black' },
                  'mocha': { bg: 'bg-stone-800', bgTwo: 'bg-stone-200', bgThre: 'bg-stone-50', bgFour: 'bg-gradient-to-r from-stone-800 to-amber-700', border: 'border-stone-800', maxBg: 'max-md:bg-stone-800', mdBg: 'md:bg-stone-800', text: 'text-amber-600', ringH: 'hover:ring-amber-500', ringF: 'focus:ring-amber-600', bgDark: 'bg-stone-900' },
                  'wine': { bg: 'bg-rose-950', bgTwo: 'bg-rose-100', bgThre: 'bg-orange-50', bgFour: 'bg-gradient-to-r from-rose-950 to-yellow-600', border: 'border-rose-950', maxBg: 'max-md:bg-rose-950', mdBg: 'md:bg-rose-950', text: 'text-yellow-600', ringH: 'hover:ring-yellow-500', ringF: 'focus:ring-yellow-600', bgDark: 'bg-black' },
                  'boreal': { bg: 'bg-sky-950', bgTwo: 'bg-sky-100', bgThre: 'bg-slate-50', bgFour: 'bg-gradient-to-r from-sky-950 to-lime-500', border: 'border-sky-950', maxBg: 'max-md:bg-sky-950', mdBg: 'md:bg-sky-950', text: 'text-lime-600', ringH: 'hover:ring-lime-400', ringF: 'focus:ring-lime-500', bgDark: 'bg-sky-900' },
                  'cyber': { bg: 'bg-fuchsia-950', bgTwo: 'bg-fuchsia-200', bgThre: 'bg-slate-50', bgFour: 'bg-gradient-to-r from-fuchsia-950 to-cyan-500', border: 'border-fuchsia-950', maxBg: 'max-md:bg-fuchsia-950', mdBg: 'md:bg-fuchsia-950', text: 'text-cyan-600', ringH: 'hover:ring-cyan-400', ringF: 'focus:ring-cyan-500', bgDark: 'bg-fuchsia-900' },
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

            <div class="flex-1 flex flex-col md:pl-72 transition-all duration-300 ease-in-out h-screen w-screen md:border-b-8 md:border-r-8"
            :class="temas[tema].border">

                {{--PARTE SUPERIOR--}}
                <livewire:layout.header />

                <main id="contenedor-principal" class="flex-1 overflow-y-auto max-md:pb-20 m-2 p-4 md:p-8 lg:p-12 rounded-3xl shadow-inner"
                :class="temas[tema].bgThre">

                    <x-pantalla-carga />
                    
                    {{ $slot }}
                </main>

            </div>
        </div>
        
        <x-alertas-tostadas />
        <x-scroll-to-top />

    {{--MODALES GLOBALES--}}
    <livewire:components.modals.create-atletas />
    <livewire:components.modals.create-cargos />
    <livewire:components.modals.create-comunidades />
    <livewire:components.modals.create-disciplinas />
    <livewire:components.modals.create-entrenadores />
    <livewire:components.modals.create-instalaciones />
    <livewire:components.modals.confirmar-salida />
    @include('components.scripts') {{--Script para hacer scroll automaticamente al campo que fallo validaciones--}}
    @stack('scripts-personalizados') {{----Espacio para scripts personalizados en cada vista--}}
    </body>
</html>
