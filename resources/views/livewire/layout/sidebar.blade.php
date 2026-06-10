<aside
    class="fixed inset-y-0 left-0 z-50 w-64 md:w-72 shadow-inner-xl transform transition-transform duration-300 ease-in-out md:translate-x-0"
    :class="`${temas[tema].bg} ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}`">
    <div
    :class="temas[tema].bgTwo">
        <div class="p-2 [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-48px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
        :class="temas[tema].bg">
            <div class="flex items-center justify-center h-24 shadow-xl [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-45px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
            :class="temas[tema].bgDark">
                <a href="{{ route('dashboard') }}" class="mr-6 mb-2">
                    <img src="{{ asset('img/logo_recordato_imdebruz.png') }}" alt="IMDEBRUZ Logo" class="w-48 h-auto">
                </a>
            </div>
        </div>
    </div>

<nav class="flex flex-col h-[calc(100vh-6rem)]">

        <div class="overflow-y-auto overflow-x-hidden md:overflow-visible pb-24 p-4 flex-1 border-l-8 space-y-1"
        :class="temas[tema].bgTwo + ' ' + temas[tema].border">
            
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center px-2 py-3 rounded-lg transition-colors group"
                :class="{{ request()->is('dashboard') || request()->routeIs('dashboard') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : 'text-gray-600 hover:bg-white'">
                <i class='bx bx-grid-alt text-xl mr-3 transition-opacity group-hover:opacity-80' 
                   :class="{{ request()->is('dashboard') || request()->routeIs('dashboard') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-500'"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administración</p>
            </div>

            {{-- Núcleo Nutricional --}}
            <a href="{{ route('nucleo-nutricional.index') }}"
                class="flex items-center px-2 py-3 rounded-lg transition-colors group"
                :class="{{ request()->is('nucleo-nutricional.*') || request()->routeIs('nucleo-nutricional.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : 'text-gray-600 hover:bg-white'">
                <i class='bx bx-food-menu text-xl mr-3 transition-opacity group-hover:opacity-80' 
                   :class="{{ request()->is('nucleo-nutricional.*') || request()->routeIs('nucleo-nutricional.*') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-500'"></i>
                <span class="font-medium">Núcleo Nutricional</span>
            </a>

            {{-- Planes Físicos --}}
            <a href="{{ route('planes-fisicos.index') }}"
                class="flex items-center px-2 py-3 rounded-lg transition-colors group"
                :class="{{ request()->is('planes-fisicos.*') || request()->routeIs('planes-fisicos.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : 'text-gray-600 hover:bg-white'">
                <i class='bx bx-dumbbell text-xl mr-3 transition-opacity group-hover:opacity-80' 
                   :class="{{ request()->is('planes-fisicos.*') || request()->routeIs('planes-fisicos.*') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-500'"></i>
                <span class="font-medium">Planes Físicos</span>
            </a>

            {{-- Menú desplegable: Logros y Motivación --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg transition-colors group"
                    :class="{{ request()->is('motivacion.*') || request()->routeIs('motivacion.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : (open ? 'bg-white shadow-sm ' + temas[tema].text : 'text-gray-600 hover:bg-white')">
                    
                    <div class="flex items-center">
                        <i class='bx bx-trophy text-xl mr-3 transition-opacity group-hover:opacity-80' 
                           :class="{{ request()->is('motivacion.*') || request()->routeIs('motivacion.*') ? 'true' : 'false' }} || open ? temas[tema].text : 'text-gray-500'"></i>
                        <span class="font-medium max-lg:text-sm">Logros y Motivación</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' 
                       :class="open ? 'rotate-180 md:-rotate-90 ' + temas[tema].text : 'text-gray-400'"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave-end="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    class="z-50 space-y-1 w-full md:w-48 bg-white rounded-lg shadow-sm md:shadow-lg relative md:absolute md:top-0 md:left-full mt-1 md:mt-0 ml-2 md:ml-3 border-l-2 border-gray-200" 
                    style="display: none;">
                    
                    <a href="{{ route('motivacion.nucleo-motivacional.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('motivacion.nucleo-motivacional.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-heart text-lg mr-2' 
                           :class="{{ request()->routeIs('motivacion.nucleo-motivacional.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Núcleo Motivacional
                    </a>

                    <a href="{{ route('motivacion.frases.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('motivacion.frases.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-message text-lg mr-2' 
                           :class="{{ request()->routeIs('motivacion.frases.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Gestión de Frases
                    </a>

                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-award text-lg mr-2' 
                           :class="{{ request()->routeIs('') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Logros de Entrenadores
                    </a>
                    
                    <a href="{{ route('personas.entrenadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-medal text-lg mr-2' 
                           :class="{{ request()->routeIs('') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Logros de Atletas
                    </a>
                </div>
            </div>

            {{-- Menú desplegable: Personas --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg transition-colors group"
                    :class="{{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : (open ? 'bg-white shadow-sm ' + temas[tema].text : 'text-gray-600 hover:bg-white')">
                    
                    <div class="flex items-center">
                        <i class='bx bx-user text-xl mr-3 transition-opacity group-hover:opacity-80' 
                           :class="{{ request()->is('personas.*') || request()->routeIs('personas.*') ? 'true' : 'false' }} || open ? temas[tema].text : 'text-gray-500'"></i>
                        <span class="font-medium">Personas</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' 
                       :class="open ? 'rotate-180 md:-rotate-90 ' + temas[tema].text : 'text-gray-400'"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave-end="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    class="z-50 space-y-1 w-full md:w-48 bg-white rounded-lg shadow-sm md:shadow-lg relative md:absolute md:top-0 md:left-full mt-1 md:mt-0 ml-2 md:ml-3 border-l-2 border-gray-200" 
                    style="display: none;">
                    
                    <a href="{{ route('personas.trabajadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('personas.trabajadores.*') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-user-circle text-lg mr-2' 
                           :class="{{ request()->routeIs('personas.trabajadores.*') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Trabajadores
                    </a>
                    
                    <a href="{{ route('personas.entrenadores.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('personas.entrenadores.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-stopwatch text-lg mr-2' 
                           :class="{{ request()->routeIs('personas.entrenadores.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Entrenadores
                    </a>

                    <a href="{{ route('personas.atletas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('personas.atletas.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-run text-lg mr-2' 
                           :class="{{ request()->routeIs('personas.atletas.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Atletas
                    </a>
                </div>
            </div>

            {{-- Menú desplegable: Registros Administrativos --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg transition-colors group"
                    :class="{{ request()->is('actividades.*') || request()->routeIs('actividades.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : (open ? 'bg-white shadow-sm ' + temas[tema].text : 'text-gray-600 hover:bg-white')">
                    
                    <div class="flex items-center">
                        <i class='bx bx-archive text-xl mr-3 transition-opacity group-hover:opacity-80' 
                           :class="{{ request()->is('actividades.*') || request()->routeIs('actividades.*') ? 'true' : 'false' }} || open ? temas[tema].text : 'text-gray-500'"></i>
                        <span class="font-medium">Registros</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' 
                       :class="open ? 'rotate-180 md:-rotate-90 ' + temas[tema].text : 'text-gray-400'"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave-end="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    class="z-50 space-y-1 w-full md:w-48 bg-white rounded-lg shadow-sm md:shadow-lg relative md:absolute md:top-0 md:left-full mt-1 md:mt-0 ml-2 md:ml-3 border-l-2 border-gray-200" 
                    style="display: none;">
                    
                    <a href="{{ route('actividades.escuelas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('actividades.escuelas.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-group text-lg mr-2' 
                           :class="{{ request()->routeIs('actividades.escuelas.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Escuelas / Clubes
                    </a>

                    <a href="{{ route('actividades.verificaciones.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('actividades.verificaciones.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-list-check text-lg mr-2' 
                           :class="{{ request()->routeIs('actividades.verificaciones.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Supervisiones
                    </a>

                    <a href="{{ route('actividades.disciplinas.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('actividades.disciplinas.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-grid-alt text-lg mr-2' 
                           :class="{{ request()->routeIs('actividades.disciplinas.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Disciplinas
                    </a>

                    <a href="{{ route('actividades.instalaciones.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('actividades.instalaciones.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-building-house text-lg mr-2' 
                           :class="{{ request()->routeIs('actividades.instalaciones.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Instalaciones y Canchas
                    </a>

                    <a href="{{ route('actividades.comunidades.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('actividades.comunidades.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                        <i class='bx bx-map text-lg mr-2' 
                           :class="{{ request()->routeIs('actividades.comunidades.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Comunidades
                    </a>
                </div>
            </div>

            {{-- Menú desplegable: Auditoria --}}
            <div x-data="{ open: false }" class="space-y-1 relative">
                <button @click="open = ! open" @click.outside="open = false" 
                    class="flex items-center justify-between px-2 py-3 w-full rounded-lg transition-colors group"
                    :class="{{ request()->is('auditoria.*') || request()->routeIs('auditoria.*') ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : (open ? 'bg-white shadow-sm ' + temas[tema].text : 'text-gray-600 hover:bg-white')">
                    
                    <div class="flex items-center">
                                <i class='bx bx-shield text-xl mr-3 transition-opacity group-hover:opacity-80' 
                                    :class="{{ request()->is('auditoria.*') || request()->routeIs('auditoria.*') ? 'true' : 'false' }} || open ? temas[tema].text : 'text-gray-500'"></i>
                        <span class="font-medium">Auditoria</span>
                    </div>

                    <i class='bx bx-chevron-down text-xl transition-transform duration-200' 
                       :class="open ? 'rotate-180 md:-rotate-90 ' + temas[tema].text : 'text-gray-400'"></i>
                </button>

                <div x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 md:translate-x-0"
                    x-transition:leave-end="opacity-0 -translate-y-2 md:translate-y-0 md:-translate-x-4"
                    class="z-50 space-y-1 w-full md:w-48 bg-white rounded-lg shadow-sm md:shadow-lg relative md:absolute md:top-0 md:left-full mt-1 md:mt-0 ml-2 md:ml-3 border-l-2 border-gray-200" 
                    style="display: none;">
                    
                    <a href="{{ route('auditoria.expimpbd.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('auditoria.expimpbd.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                                <i class='bx bx-cloud-upload text-lg mr-2' 
                                    :class="{{ request()->routeIs('auditoria.expimpbd.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Exportar / Importar Base de Datos
                    </a>

                    <a href="{{ route('auditoria.registrosacciones.index') }}"
                        class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
                        :class="{{ request()->routeIs('auditoria.registrosacciones.index') ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
                                <i class='bx bx-history text-lg mr-2' 
                                    :class="{{ request()->routeIs('auditoria.registrosacciones.index') ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
                        Registros de Acciones
                    </a>
                </div>
            </div>

        </div>
        <div :class="temas[tema].bgTwo">
            <div class="p-2 mb-4 md:[clip-path:polygon(0px_0,calc(100%-40px)_0,100%_16px,100%_calc(100%-0px),calc(100%-4px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
            :class="temas[tema].bg">
                <div class="max-md:hidden shadow-xl px-4 py-1 [clip-path:polygon(0px_0,calc(100%-40px)_0,100%_16px,100%_calc(100%-0px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
                :class="temas[tema].bgDark">
                </div>
            </div>
        </div>
    </nav>
</aside>