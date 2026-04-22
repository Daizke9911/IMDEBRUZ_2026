<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>
<aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-blue-600 shadow-inner-xl transform transition-transform duration-300 ease-in-out md:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }">
    <div class="bg-sky-50">
        <div class="bg-blue-600 p-2 [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-48px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
            <div class="flex items-center justify-center h-24 bg-blue-400 shadow-xl [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-45px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                <a href="{{ route('dashboard') }}" class="mr-6 mb-2">
                    <img src="{{ asset('img/logo_recordato_imdebruz.png') }}" alt="IMDEBRUZ Logo" class="w-48 h-auto">
                </a>
            </div>
        </div>
    </div>

    <nav class="flex flex-col h-[calc(100vh-6rem)]">

        <div class="overflow-y-auto p-4 flex-1 bg-sky-50 border-l-8 border-blue-600 space-y-1">
            <a href="{{ route('dashboard') }}"
                class="flex items-center px-2 py-3 rounded-lg group hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->is('dashboard') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}">
                <i class='bx bx-grid-alt text-xl mr-3 group-hover:text-blue-600 {{ request()->is('dashboard') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administración</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center px-2 py-3 rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}">
                <i class='bx bx-food-menu text-xl mr-3 group-hover:text-blue-600 {{ request()->is('') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                <span class="font-medium">Núcleo Nutricional</span>
            </a>

            <a href="{{ route('dashboard') }}"
                class="flex items-center px-2 py-3 rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}">
                <i class='bx bx-dumbbell text-xl mr-3 group-hover:text-blue-600 {{ request()->is('') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                <span class="font-medium">Planes Físicos</span>
            </a>

            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}"
                    :class="{ 'bg-white border-2 border-indigo-100': open }">
                    
                    <div class="flex items-center">
                        <i class='bx bx-trophy text-xl mr-3 group-hover:text-blue-600 {{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                        <span class="font-medium max-lg:text-sm">Logros y Motivación</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="z-50 space-y-1 w-48 bg-white rounded-lg shadow-lg absolute border-l-2 border-indigo-200 ml-2" 
                    style="display: none;">
                    
                    <a href="{{ route('personas.atletas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.atletas.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-heart text-lg mr-2 {{ request()->routeIs('personas.atletas.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Núcleo Motivacional
                    </a>

                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.trabajadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-award text-lg mr-2 {{ request()->routeIs('personas.trabajadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Logros de Entrenadores
                    </a>
                    
                    <a href="{{ route('personas.entrenadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.entrenadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-medal text-lg mr-2 {{ request()->routeIs('personas.entrenadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Logros de Atletas
                    </a>

                </div>
            </div>

            {{-- Menú desplegable para Personas --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}"
                    :class="{ 'bg-white border-2 border-indigo-100': open }">
                    
                    <div class="flex items-center">
                        <i class='bx bx-user text-xl mr-3 group-hover:text-blue-600 {{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                        <span class="font-medium">Personas</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="z-50 space-y-1 w-48 bg-white rounded-lg shadow-lg absolute border-l-2 border-indigo-200 ml-2" 
                    style="display: none;">
                    
                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.trabajadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-user-circle text-lg mr-2 {{ request()->routeIs('personas.trabajadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Trabajadores
                    </a>
                    
                    <a href="{{ route('personas.entrenadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.entrenadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-stopwatch text-lg mr-2 {{ request()->routeIs('personas.entrenadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Entrenadores
                    </a>

                    <a href="{{ route('personas.atletas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.atletas.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-run text-lg mr-2 {{ request()->routeIs('personas.atletas.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Atletas
                    </a>
                </div>
            </div>

            {{-- Menu para eventos deportivos --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('eventos.*') || request()->routeIs('eventos.*') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}"
                    :class="{ 'bg-white border-2 border-indigo-100': open }">
                    
                    <div class="flex items-center">
                        <i class='bx bx-calendar-event text-xl mr-3 group-hover:text-blue-600 {{ request()->is('eventos.*') || request()->routeIs('eventos.*') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                        <span class="font-medium">Eventos</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="z-50 space-y-1 w-48 bg-white rounded-lg shadow-lg absolute border-l-2 border-indigo-200 ml-2" 
                    style="display: none;">
                    
                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.trabajadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-football text-lg mr-2 {{ request()->routeIs('personas.trabajadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Casuales
                    </a>
                    
                    <a href="{{ route('personas.entrenadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.entrenadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-crown text-lg mr-2 {{ request()->routeIs('personas.entrenadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Ligas
                    </a>
                </div>
            </div>

            {{-- Menu para actividades administrativas --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg group hover:bg-white hover:text-blue-600 transition-colors {{ request()->is('actividades.*') || request()->routeIs('actividades.*') ? 'bg-indigo-100 text-blue-600 shadow-inner' : 'text-gray-600' }}"
                    :class="{ 'bg-white border-2 border-indigo-100': open }">
                    
                    <div class="flex items-center">
                        <i class='bx bx-task text-xl mr-3 group-hover:text-blue-600 {{ request()->is('actividades.*') || request()->routeIs('actividades.*') ? 'text-blue-600' : 'text-gray-600' }}'></i>
                        <span class="font-medium">Actividades</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="z-50 space-y-1 w-48 bg-white rounded-lg shadow-lg absolute border-l-2 border-indigo-200 ml-2" 
                    style="display: none;">
                    
                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('personas.trabajadores.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-group text-lg mr-2 {{ request()->routeIs('personas.trabajadores.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Escuelas / Clubes
                    </a>

                    <a href="{{ route('actividades.verificaciones.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('actividades.verificaciones.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-list-check text-lg mr-2 {{ request()->routeIs('actividades.verificaciones.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Superviciones
                    </a>

                    <a href="{{ route('actividades.disciplinas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('actividades.disciplinas.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-grid-alt text-lg mr-2 {{ request()->routeIs('actividades.disciplinas.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Disciplinas
                    </a>

                    <a href="{{ route('actividades.instalaciones.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->routeIs('actividades.instalaciones.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                        <i class='bx bx-building-house text-lg mr-2 {{ request()->routeIs('actividades.instalaciones.index') ? 'text-blue-600' : 'text-gray-400' }}'></i>
                        Instalaciones
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-sky-50">
            <div class="bg-blue-600 p-2 mb-4 [clip-path:polygon(0px_0,calc(100%-40px)_0,100%_40px,100%_calc(100%-0px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                <div class="bg-blue-400 shadow-xl px-4 pb-1 [clip-path:polygon(0px_0,calc(100%-40px)_0,100%_40px,100%_calc(100%-0px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                    <div class="pt-4 pb-2">
                        <p class="px-4 text-xs font-semibold text-gray-50 uppercase tracking-wider">Sistema</p>
                    </div>

                    <a href="#"
                        class="flex items-center px-4 py-3 rounded-lg group hover:bg-blue-50 hover:text-blue-600 transition-colors {{ request()->is('configuracion*') || request()->routeIs('configuracion.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-50' }}">
                        <i class='bx bx-cog text-xl mr-3 group-hover:text-blue-600 {{ request()->is('configuracion*') || request()->routeIs('configuracion.*') ? 'text-blue-600' : 'text-gray-50' }}'></i>
                        <span class="font-medium">Ajustes</span>
                    </a>

                    <button type="submit" wire:click="logout"
                        class="w-full flex items-center px-4 py-3 text-red-600 rounded-lg group hover:bg-red-50 transition-colors">
                        <i class='bx bx-log-out text-xl mr-3 text-red-500 group-hover:text-red-600'></i>
                        <span class="font-medium">Cerrar Sesión</span>
                    </button>
                </div>
            </div>
        </div>

    </nav>
</aside>