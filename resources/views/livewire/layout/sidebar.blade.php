<aside
    class="fixed inset-y-0 left-0 z-50 w-64 md:w-72 shadow-inner-xl transform transition-transform duration-300 ease-in-out md:translate-x-0 flex flex-col h-screen"
    :class="`${temas[tema].bg} ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}`">
    
    <div :class="temas[tema].bgTwo" class="shrink-0 relative">

        <div class="p-2 [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-48px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
            :class="temas[tema].bg">
            <div class="flex items-center justify-center h-24 shadow-xl [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-45px),calc(100%-40px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
                :class="temas[tema].bgDark">
                
                <a href="{{ route('dashboard') }}" class="mx-4 mb-2">
                    <img src="{{ asset('img/imdebruz_logo_blanco_texto.png') }}" alt="IMDEBRUZ Logo" class="w-full h-auto">
                </a>
                
            </div>
        </div>

        <button 
            @click="sidebarOpen = false" 
            @tour-sidebar.window="sidebarOpen = $event.detail"
            class="md:hidden absolute top-16 right-2 flex items-center justify-center w-8 h-8 p-4 rounded-xl text-white hover:text-white transition-colors duration-200 focus:outline-none"
            aria-label="Cerrar menú" :class="temas[tema].bg">
            <i class='bx bx-menu text-3xl  rounded-full'></i> 
        </button>
    </div>

    <nav id="tour-menu-lateral" class="flex-1 flex flex-col min-h-0" :class="temas[tema].bgTwo">
        <div class="flex-1 overflow-y-auto overflow-x-hidden m-0 p-0 flex flex-col" :class="temas[tema].bg">
            
            <div class="flex-1 max-md:pb-20 py-2 px-2 md:border-l-8 rounded-l-3xl space-y-1 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-300/50 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-gray-400/50"
                :class="temas[tema].border + ' ' + temas[tema].bgTwo">
                
                {{-- Pantalla Principal --}}
                <x-sidebar.menu-button route="dashboard" icon="bx-home" :active="request()->is('dashboard')">
                    Inicio
                </x-sidebar.menu-button>

                {{--GESTIÓN DEPORTIVA////////////////////////////--}}
                <div class="pt-4">
                    <p class="px-4 pt-2 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Gestión Deportiva</p>
                </div>

                {{-- Agenda Deportiva --}}
                <x-sidebar.submenu routePrefix="agenda-deportiva" icon="bx-calendar" label="Agenda Deportiva">
                    <x-sidebar.submenu-item routePrefix="agenda-deportiva.agenda-anual" route="agenda-deportiva.agenda-anual.index" icon="bx-calendar-check">
                        Agenda Anual
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="agenda-deportiva.anuncio" route="agenda-deportiva.anuncio.index" icon="bx-bell">
                        Anuncios
                    </x-sidebar.submenu-item>
                </x-sidebar.submenu>

                {{-- Logros y Motivación (submenú) --}}
                <x-sidebar.submenu routePrefix="motivacion" icon="bx-trophy" label="Logros y Motivación">
                    <x-sidebar.submenu-item routePrefix="motivacion.nucleo-motivacional" route="motivacion.nucleo-motivacional.index" icon="bx-heart" activeRoute="motivacion.nucleo-motivacional.index">
                        Núcleo Motivacional
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="motivacion.frases" route="motivacion.frases.index" icon="bx-message">
                        Gestión de Frases
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="motivacion.logros" route="motivacion.logros.index" icon="bx-award">
                        Logros y Resultados
                    </x-sidebar.submenu-item>
                </x-sidebar.submenu>

                {{-- Núcleo Nutricional --}}
                <x-sidebar.menu-button routePrefix="nucleo-nutricional" route="nucleo-nutricional.index" icon="bx-leaf">
                    Núcleo Nutricional
                </x-sidebar.menu-button>

                {{-- Planes Físicos --}}
                <x-sidebar.menu-button routePrefix="planes-fisicos" route="planes-fisicos.index" icon="bx-dumbbell">
                    Planes Físicos
                </x-sidebar.menu-button>

                {{-- Estadísticas Deportivas --}}
                <x-sidebar.menu-button routePrefix="estadisticas.estadisticas-gestion-deportiva" route="estadisticas.estadisticas-gestion-deportiva.index" icon="bx-bar-chart">
                    Estadísticas Deportivas
                </x-sidebar.menu-button>

                {{--ADMINISTRACIÓN////////////////////////////--}}
                <div class="pt-4">
                    <p class="px-4 pt-2 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Administración</p>
                </div>

                {{-- Personas --}}
                <x-sidebar.submenu routePrefix="personas" icon="bx-user" label="Personas">
                    <x-sidebar.submenu-item routePrefix="personas.trabajadores" route="personas.trabajadores.index" icon="bx-user-circle">
                        Trabajadores
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="personas.entrenadores" route="personas.entrenadores.index" icon="bx-stopwatch">
                        Entrenadores
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="personas.atletas" route="personas.atletas.index" icon="bx-run">
                        Atletas
                    </x-sidebar.submenu-item>
                </x-sidebar.submenu>

                {{-- Registros Administrativos --}}
                <x-sidebar.submenu routePrefix="actividades" icon="bx-archive" label="Registros">
                    <x-sidebar.submenu-item routePrefix="actividades.escuelas" route="actividades.escuelas.index" icon="bx-group">
                        Escuelas / Clubes
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="actividades.verificaciones" route="actividades.verificaciones.index" icon="bx-list-check">
                        Supervisiones
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="actividades.disciplinas" route="actividades.disciplinas.index" icon="bx-grid-alt">
                        Disciplinas
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="actividades.instalaciones" route="actividades.instalaciones.index" icon="bx-building-house">
                        Instalaciones y Canchas
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="actividades.comunidades" route="actividades.comunidades.index" icon="bx-map">
                        Comunidades
                    </x-sidebar.submenu-item>
                </x-sidebar.submenu>

                {{-- Auditoria --}}
                <x-sidebar.submenu routePrefix="auditoria" icon="bx-shield" label="Auditoria">
                    <x-sidebar.submenu-item routePrefix="auditoria.expimpbd" route="auditoria.expimpbd.index" icon="bx-cloud-upload">
                        Exportar / Importar Base de Datos
                    </x-sidebar.submenu-item>
                    <x-sidebar.submenu-item routePrefix="auditoria.registrosacciones" route="auditoria.registrosacciones.index" icon="bx-history">
                        Registros de Acciones
                    </x-sidebar.submenu-item>
                </x-sidebar.submenu>

                {{-- Estadísticas Administrativas --}}
                <x-sidebar.menu-button routePrefix="estadisticas.estadisticas-administracion" route="estadisticas.estadisticas-administracion.index" icon="bx-pie-chart">
                    Estadísticas Administrativa
                </x-sidebar.menu-button>
            </div>
        </div>

        <div class="shrink-0">
            <div class="p-3 md:[clip-path:polygon(0px_0,calc(100%-40px)_0,100%_16px,100%_calc(100%-0px),calc(100%-4px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
                :class="temas[tema].bg">
            </div>
        </div>
        
    </nav>
</aside>