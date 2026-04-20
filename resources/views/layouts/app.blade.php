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

            <livewire:layout.sidebar />

            <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300 ease-in-out h-screen md:border-b-8 md:border-r-8 border-blue-600">

                <header
                    class="flex-shrink-0 md:border-t-8 md:border-blue-600 max-md:bg-blue-600 h-16 flex items-center justify-between max-md:px-4">
                    <button @click="sidebarOpen = true"
                        class="text-gray-50 md:text-gray-500 focus:outline-none md:hidden hover:text-gray-300">
                        <i class='bx bx-menu text-3xl'></i>
                    </button>

                    <div class="bg-blue-600 max-md:pl-14 pb-2 pr-2 w-72 h-full md:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-55px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                        <h1 class="max-lg:hidden text-xl font-semibold md:text-gray-500 ml-4 md:ml-0 md:bg-white/90 md:shadow-xl h-full flex items-center pl-8 pr-20 md:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-50px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                            {{ Auth::user()->persona->nombre }} {{ Auth::user()->persona->apellido }}
                        </h1>
                    </div>
                    
                    <div class="flex items-center space-x-4 sm:pr-6 lg:pr-8">
                        <button class="text-gray-400 hover:text-gray-500">
                            <i class='bx bx-bell text-2xl'></i>
                        </button>
                        <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                            U
                        </div>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto m-4 p-4 sm:p-6 lg:p-8 bg-indigo-100 rounded-3xl shadow-inner">
                    {{ $slot }}
                </main>

            </div>
        </div>

        <x-alertas-tostadas />

    </body>
</html>
