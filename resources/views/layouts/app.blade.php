<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'IMDEBRUZ WEB' }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-sky-50 text-gray-900 font-sans antialiased">

        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

            <div x-show="sidebarOpen" @click="sidebarOpen = false"
                x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-40 bg-gray-600 bg-opacity-20 md:hidden" style="display: none;"></div>

            {{--BARRA LATERAL--}}
            <livewire:layout.sidebar />

            <div class="flex-1 flex flex-col md:ml-80 transition-all duration-300 ease-in-out h-screen w-screen md:border-b-8 md:border-r-8 border-blue-600">

                {{--PARTE SUPERIOR--}}
                <livewire:layout.header />

                <main class="flex-1 overflow-y-auto m-2 lg:m-4 p-4 sm:p-6 lg:p-8 bg-indigo-100 rounded-3xl shadow-inner">
                    {{ $slot }}
                </main>

            </div>
        </div>

        <x-alertas-tostadas />

    </body>
</html>
