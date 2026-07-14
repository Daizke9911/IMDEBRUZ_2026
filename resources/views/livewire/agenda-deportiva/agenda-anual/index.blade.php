<div x-data="{ showHelp: false, tab: 'formuladas' }">
    <style>
        .animate-fade-in { animation: fadeIn 0.3s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        /* Ocultar barra de scroll en pestañas para móviles pero mantener la función */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Gestión de Agendas Anuales</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión de las agendas anuales de <strong>IMDEBRUZ</strong></p>
        </div>
        <div class="w-full sm:w-auto flex items-center gap-2">
            <livewire:agenda-deportiva.agenda-anual.create />
            
            {{-- BOTÓN DE AYUDA --}}
            <button @click="showHelp = true" class="flex items-center justify-center h-[42px] w-[42px] bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                <i class='bx bx-info-circle text-2xl'></i>
            </button>
        </div>
    </div>

    <div 
        @agenda-creada.window="tab = 'borrador'" 
        @agenda-publicada.window="tab = 'formuladas'" 
        @agenda-reformulada.window="tab = 'borrador'" 
        class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit mb-4 border border-gray-200 shadow-sm">
        
        <button @click="tab = 'formuladas'" class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
        :class="tab === 'formuladas' ? 'font-bold bg-white text-blue-600 shadow-sm' : 'font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-check-shield mr-2 text-lg'></i> Agendas Formuladas
            <span class="bg-gray-100 text-gray-600 py-0.5 px-2 ml-2 rounded-full text-xs font-bold">{{ $agendasFormuladas->total() }}</span>
        </button>
        
        <button @click="tab = 'borrador'" class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
        :class="tab === 'borrador' ? 'font-bold bg-white text-blue-600 shadow-sm' : 'font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-edit-alt mr-2 text-lg opacity-70'></i> En Formulación
            <span class="bg-gray-100 text-gray-600 py-0.5 px-2 ml-2 rounded-full text-xs font-bold">{{ $agendasEnFormulacion->total() }}</span>
        </button>

        <button @click="tab = 'estadisticas'" class="flex items-center px-5 py-2.5 rounded-lg text-sm transition-all duration-300"
        :class="tab === 'estadisticas' ? 'font-bold bg-white text-blue-600 shadow-sm' : 'font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50'">
            <i class='bx bx-bar-chart mr-2 text-lg opacity-70'></i> Estadísticas
        </button>

    </div>

    <div 
         @agenda-creada.window="tab = 'borrador'" 
         @agenda-publicada.window="tab = 'formuladas'" 
         @agenda-reformulada.window="tab = 'borrador'" 
         @agenda-estadisticas.window="tab = 'estadisticas'"
         class="overflow-hidden">

        <div>
            
            <div x-show="tab === 'formuladas'" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-2" 
                 x-transition:enter-end="opacity-100 translate-y-0" 
                 style="display: none;">
                 
                @if($agendasFormuladas->isEmpty())
                    <div class="text-center py-12">
                        <i class='bx bx-folder-open text-6xl text-gray-300 mb-4'></i>
                        <h3 class="text-lg font-medium text-gray-900">No hay agendas formuladas</h3>
                        <p class="mt-1 text-gray-500 text-sm sm:text-base">Las agendas publicadas aparecerán aquí.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($agendasFormuladas as $agenda)
                            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow bg-white relative group">
                                <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500 rounded-l-xl"></div>
                                
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800">Plan Anual {{ $agenda->anio }}</h3>
                                        <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class='bx bx-check-circle'></i> Publicado
                                        </span>
                                    </div>
                                    
                                    <div x-data="{ openDropdown: false }" class="relative">
                                        <button @click="openDropdown = !openDropdown" @click.away="openDropdown = false" class="text-gray-400 hover:text-gray-600 hover:bg-gray-50 p-1 rounded-full transition-colors focus:outline-none">
                                            <i class='bx bx-dots-vertical-rounded text-2xl sm:text-xl'></i>
                                        </button>
                                        
                                        <div x-show="openDropdown" style="display: none;" class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-100 z-10">
                                            <div class="py-1">
                                                <!-- BOTÓN EDITAR DESHABILITADO -->
                                                <button disabled class="w-full text-left px-4 py-3 sm:py-2 text-sm text-gray-300 cursor-not-allowed flex items-center gap-2 tooltip" title="Debes reformular la agenda para editarla">
                                                    <i class='bx bx-edit text-lg'></i> Editar
                                                </button>
                                                
                                                <!-- BOTÓN REFORMULAR ACTIVO -->
                                                <button wire:click="confirmarReformulacion({{ $agenda->id }})" class="w-full text-left px-4 py-3 sm:py-2 text-sm text-amber-600 hover:bg-amber-50 flex items-center gap-2 transition-colors">
                                                    <i class='bx bx-revision text-lg'></i> Reformular
                                                </button>

                                                <!-- BOTÓN ELIMINAR DESHABILITADO -->
                                                <button disabled class="w-full text-left px-4 py-3 sm:py-2 text-sm text-gray-300 cursor-not-allowed flex items-center gap-2 tooltip" title="Debes reformular la agenda para eliminarla">
                                                    <i class='bx bx-trash text-lg'></i> Eliminar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="py-3 border-t border-gray-100 mt-2">
                                    <p class="text-gray-600 text-sm flex items-center gap-2">
                                        <i class='bx bx-list-ol text-gray-400 text-lg'></i> 
                                        <span class="font-semibold">{{ $agenda->actividades_count }}</span> Actividades
                                    </p>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="{{ route('agenda-deportiva.agenda-anual.calendario', $agenda->id) }}" wire:navigate class="w-full bg-white hover:bg-blue-50 text-blue-700 text-sm font-semibold py-2.5 rounded-lg border border-blue-200 transition-colors shadow-sm flex justify-center items-center gap-2">
                                        <i class='bx bx-calendar text-lg'></i> Ver Calendario
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8">
                        {{ $agendasFormuladas->links() }}
                    </div>
                @endif
            </div>

            <div x-show="tab === 'borrador'" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-2" 
                 x-transition:enter-end="opacity-100 translate-y-0" 
                 style="display: none;">
                 
                @if($agendaSeleccionadaId && $this->agendaSeleccionada)
                    <div class="space-y-4 sm:space-y-6 animate-fade-in">
                        
                        <div class="flex justify-end items-center">
                            <button wire:click="cerrarVisualizacion" class="flex items-center gap-2 bg-white border border-gray-50 text-gray-500 hover:text-blue-600 transition-colors font-medium text-sm w-fit px-2 py-2 rounded-lg hover:bg-blue-50">
                                <i class='bx bx-left-arrow-alt text-2xl'></i> Volver
                            </button>
                        </div>

                        <div class="border {{ $this->agendaSeleccionada->estatus === 'Reformulación' ? 'border-amber-300 bg-white' : 'border-sky-300 bg-white' }} rounded-xl p-4 sm:p-6 relative overflow-hidden shadow-sm transition-colors">
                            <div class="absolute top-0 left-0 w-1.5 h-full {{ $this->agendaSeleccionada->estatus === 'Reformulación' ? 'bg-amber-500' : 'bg-sky-500' }}"></div>
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Plan Anual {{ $this->agendaSeleccionada->anio }}</h3>
                                    
                                    @if($this->agendaSeleccionada->estatus === 'Reformulación')
                                        <span class="inline-flex items-center gap-1 mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-amber-200 text-amber-800 border border-amber-300">
                                            <i class='bx bx-revision'></i> En Reformulación
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-sky-200 text-sky-800 border border-sky-300">
                                            <i class='bx bx-pencil'></i> En Formulación
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="w-full sm:w-auto">
                                    <button wire:click="confirmarPublicacionAgenda" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition-colors flex justify-center items-center gap-2 shadow-sm">
                                        <i class='bx bx-check-double text-lg'></i> Formular y Publicar
                                    </button>
                                </div>
                            </div>
                            
                            <div class="py-3 sm:py-4 border-t {{ $this->agendaSeleccionada->estatus === 'Reformulación' ? 'border-amber-200 text-amber-900' : 'border-sky-200 text-sky-900' }} mt-4 sm:mt-5 flex gap-6 text-sm">
                                <div class="flex items-center gap-2">
                                    <i class='bx bx-list-ol text-xl opacity-70'></i> 
                                    <span><strong>{{ $this->agendaSeleccionada->actividades->count() }}</strong> Actividades en total</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                                <h4 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                    <i class='bx bx-calendar-event text-blue-600'></i> Actividades Programadas
                                </h4>
                                <button wire:click="$dispatch('abrir-modal-crear-actividad', { agendaId: {{ $this->agendaSeleccionada->id }}, actividadPadreId: null })" 
                                        class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition-colors flex justify-center items-center gap-2 shadow-sm">
                                    <i class='bx bx-plus text-lg'></i> Añadir Actividad
                                </button>
                            </div>

                            @if($this->agendaSeleccionada->actividades->isEmpty())
                                <div class="text-center py-8 sm:py-10 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50">
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 bg-white rounded-full flex items-center justify-center mx-auto shadow-sm mb-4">
                                        <i class='bx bx-calendar-x text-3xl sm:text-4xl text-gray-300'></i>
                                    </div>
                                    <h5 class="text-sm sm:text-base font-bold text-gray-800">Aún no hay actividades</h5>
                                    <p class="text-xs sm:text-sm text-gray-500 mt-1 mb-2 px-4">Añade eventos o campeonatos a este plan.</p>
                                </div>
                            @else
                                <div class="space-y-4">
                                    @foreach($this->agendaSeleccionada->actividades as $actividad)
                                        <div x-data="{ showSubs: false }" class="border border-gray-200 rounded-xl bg-white shadow-sm relative z-10 transition-all">
                                            
                                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 transition-colors" :class="showSubs ? '' : 'rounded-b-xl hover:bg-gray-50'">
                                                <div class="w-full">
                                                    <h5 class="font-bold text-gray-800 text-sm sm:text-base">{{ $actividad->titulo }}</h5>
                                                    <div class="text-xs sm:text-sm text-gray-500 flex flex-wrap items-center gap-2 sm:gap-3 mt-1.5">
                                                        <span class="flex items-center gap-1 font-medium">
                                                            <i class='bx bx-calendar'></i> 
                                                            {{ $actividad->fecha_inicio ? $actividad->fecha_inicio->format('d/m/Y') : 'Por definir' }}
                                                        </span>
                                                        @if($actividad->requiere_asistencia)
                                                            <span class="flex items-center gap-1 text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100 font-semibold">
                                                                <i class='bx bx-check-shield'></i> Asistencia
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="flex justify-end gap-2 sm:gap-1 w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100 mt-3 sm:mt-0">
                                                    <button wire:click="$dispatch('abrir-modal-crear-actividad', { agendaId: {{ $this->agendaSeleccionada->id }}, actividadPadreId: {{ $actividad->id }} })" class="flex-1 sm:flex-none py-2 px-3 text-sky-600 hover:text-sky-700 bg-sky-50 hover:bg-sky-100 rounded-lg transition-colors tooltip flex justify-center items-center font-semibold text-sm sm:text-base" title="Añadir Fase/Subactividad">
                                                        <i class='bx bx-layer-plus text-xl'></i> <span class="sm:hidden ml-1">Añadir Fase</span>
                                                    </button>
                                                    <button wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $actividad->id }} })" class="flex-1 sm:flex-none py-2 px-3 text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors tooltip flex justify-center items-center" title="Ver Detalles">
                                                        <i class='bx bx-show text-xl'></i>
                                                    </button>
                                                    <button wire:click="$dispatch('abrir-modal-editar-actividad', { actividadId: {{ $actividad->id }} })" class="flex-1 sm:flex-none py-2 px-3 text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors tooltip flex justify-center items-center" title="Editar">
                                                        <i class='bx bx-edit text-xl'></i>
                                                    </button>
                                                    <button wire:click="confirmarEliminacionActividad({{ $actividad->id }})" class="flex-1 sm:flex-none py-2 px-3 text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition-colors tooltip flex justify-center items-center" title="Eliminar">
                                                        <i class='bx bx-trash text-xl'></i>
                                                    </button>
                                                </div>
                                            </div>

                                            @if($actividad->subActividades->isNotEmpty())
                                                <div @click="showSubs = !showSubs" 
                                                     class="bg-slate-50 border-t border-gray-100 px-4 py-2.5 flex justify-between items-center cursor-pointer hover:bg-slate-100 transition-colors"
                                                     :class="showSubs ? 'rounded-b-none' : 'rounded-b-xl'">
                                                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-2">
                                                        <div class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-blue-500 shadow-sm">
                                                            <i class='bx bx-git-branch'></i>
                                                        </div>
                                                        {{ $actividad->subActividades->count() }} Fases / Subactividades
                                                    </span>
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center bg-white border border-gray-200 text-gray-500 shadow-sm">
                                                        <i class='bx text-lg transition-transform duration-300' :class="showSubs ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
                                                    </div>
                                                </div>
                                                
                                                <div x-show="showSubs" x-collapse x-transition.opacity style="display: none;" class="bg-slate-50/50 border-t border-gray-200 rounded-b-xl p-4 sm:p-5">
                                                    <div class="relative ml-2 sm:ml-4">
                                                        <div class="absolute inset-y-0 left-[11px] w-0.5 bg-gray-200"></div>

                                                        <div class="space-y-4">
                                                            @foreach($actividad->subActividades as $sub)
                                                                <div class="relative pl-10">
                                                                    <div class="absolute left-[7px] top-4 w-2.5 h-2.5 rounded-full border-2 border-blue-500 bg-white z-10 shadow-sm"></div>
                                                                    <div class="absolute left-[11px] top-[19px] w-8 h-0.5 bg-gray-200"></div>

                                                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-3 border border-gray-200 rounded-xl bg-white hover:bg-gray-50 transition-colors shadow-sm">
                                                                        <div class="w-full">
                                                                            <h6 class="font-bold text-gray-700 text-sm">{{ $sub->titulo }}</h6>
                                                                            <div class="text-xs text-gray-500 flex flex-wrap items-center gap-2 mt-1">
                                                                                <span class="flex items-center gap-1">
                                                                                    <i class='bx bx-calendar'></i> {{ $sub->fecha_inicio ? $sub->fecha_inicio->format('d/m/Y') : 'Por definir' }}
                                                                                </span>
                                                                                @if($sub->requiere_asistencia)
                                                                                    <span class="flex items-center gap-0.5 text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 font-medium">
                                                                                        <i class='bx bx-check-shield'></i> Asistencia
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <div class="flex justify-end gap-1.5 mt-2 sm:mt-0 border-t sm:border-t-0 border-gray-100 pt-2 sm:pt-0">
                                                                            <button wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $sub->id }} })" class="p-1.5 text-emerald-600 hover:text-emerald-700 hover:bg-emerald-100 rounded-lg transition-colors tooltip bg-emerald-50 sm:bg-transparent" title="Ver Detalles">
                                                                                <i class='bx bx-show text-lg'></i>
                                                                            </button>
                                                                            <button wire:click="$dispatch('abrir-modal-editar-actividad', { actividadId: {{ $sub->id }} })" class="p-1.5 text-blue-600 hover:text-blue-700 hover:bg-blue-100 rounded-lg transition-colors tooltip bg-blue-50 sm:bg-transparent" title="Editar">
                                                                                <i class='bx bx-edit text-lg'></i>
                                                                            </button>
                                                                            <button wire:click="confirmarEliminacionActividad({{ $sub->id }})" class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-100 rounded-lg transition-colors tooltip bg-red-50 sm:bg-transparent" title="Eliminar">
                                                                                <i class='bx bx-trash text-lg'></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                @else
                    @if($agendasEnFormulacion->isEmpty())
                        <div class="text-center py-12">
                            <i class='bx bx-file-blank text-6xl text-gray-300 mb-4'></i>
                            <h3 class="text-lg font-medium text-gray-900">Todo al día</h3>
                            <p class="mt-1 text-gray-500 text-sm sm:text-base">No tienes agendas en fase de borrador o reformulación.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                            @foreach($agendasEnFormulacion as $agenda)
                                <div class="border {{ $agenda->estatus === 'Reformulación' ? 'border-amber-200 bg-white' : 'border-sky-200 bg-white' }} rounded-xl p-5 hover:shadow-md transition-shadow relative group">
                                    <div class="absolute top-0 left-0 w-1 h-full {{ $agenda->estatus === 'Reformulación' ? 'bg-amber-400' : 'bg-sky-400' }} rounded-l-xl"></div>
                                    
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-800">Plan Anual {{ $agenda->anio }}</h3>
                                            
                                            @if($agenda->estatus === 'Reformulación')
                                                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                                    <i class='bx bx-revision'></i> En Reformulación
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-100 text-sky-800 border border-sky-200">
                                                    <i class='bx bx-pencil'></i> En Formulación
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div x-data="{ openDropdown: false }" class="relative">
                                            <button @click="openDropdown = !openDropdown" @click.away="openDropdown = false" class="text-gray-400 hover:text-gray-600 hover:bg-white p-1 rounded-full transition-colors focus:outline-none">
                                                <i class='bx bx-dots-vertical-rounded text-2xl sm:text-xl'></i>
                                            </button>
                                            
                                            <div x-show="openDropdown" style="display: none;" class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg border border-gray-100 z-10">
                                                <div class="py-1">
                                                    <button wire:click="editarAgenda({{ $agenda->id }})" class="w-full text-left px-4 py-3 sm:py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 flex items-center gap-2 transition-colors">
                                                        <i class='bx bx-edit text-lg'></i> Editar
                                                    </button>
                                                    <button wire:click="confirmarEliminacionAgenda({{ $agenda->id }})" class="w-full text-left px-4 py-3 sm:py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors">
                                                        <i class='bx bx-trash text-lg'></i> Eliminar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="py-3 border-t {{ $agenda->estatus === 'Reformulación' ? 'border-amber-100' : 'border-sky-100' }} mt-2">
                                        <p class="text-gray-600 text-sm flex items-center gap-2">
                                            <i class="bx bx-list-plus {{ $agenda->estatus === 'Reformulación' ? 'text-amber-500' : 'text-sky-500' }} text-lg"></i> 
                                            <span class="font-semibold">{{ $agenda->actividades_count }}</span> Actividades
                                        </p>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <button wire:click="visualizarAgenda({{ $agenda->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors flex justify-center items-center gap-2 shadow-sm">
                                            <i class='bx bx-show text-lg'></i> Visualizar
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $agendasEnFormulacion->links() }}
                        </div>
                    @endif
                @endif
            </div>

            <div x-show="tab === 'estadisticas'" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-2" 
                 x-transition:enter-end="opacity-100 translate-y-0" 
                 style="display: none;">

                <livewire:estadisticas.estadisticas-gestion-deportiva.agenda-anual />

            </div>

        </div>
    </div>

    <!-- Modales -->
    <livewire:agenda-deportiva.agenda-anual.create-actividad />
    <livewire:agenda-deportiva.agenda-anual.edit />
    <livewire:agenda-deportiva.agenda-anual.edit-actividad />
    <livewire:agenda-deportiva.agenda-anual.show-actividad />
    <livewire:components.modals.create-disciplinas />

    <!-- MODAL CONFIRMAR PUBLICACIÓN -->
    <div x-data="{ open: @entangle('modalPublicarAgenda') }" @keydown.escape.window="open = false">
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] bg-gray-900/10 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
            <div @click.away="open = false" class="bg-white rounded-xl shadow-xl w-full sm:max-w-md overflow-hidden text-center p-6">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-check-double text-2xl sm:text-3xl text-emerald-600'></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Aprobar y Publicar Plan</h3>
                <p class="text-gray-500 text-sm mb-6">¿Estás seguro de que deseas aprobar y publicar la agenda de este año? Pasará a formar parte del listado de agendas oficiales formuladas.</p>
                
                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-center">
                    <button @click="open = false" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-white border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Revisar más
                    </button>
                    <button wire:click="publicarAgendaConfirmada" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="publicarAgendaConfirmada">Sí, Publicar</span>
                        <span wire:loading wire:target="publicarAgendaConfirmada"><i class='bx bx-loader-alt animate-spin'></i> Publicando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAR REFORMULACIÓN -->
    <div x-data="{ open: @entangle('modalReformularAgenda') }" @keydown.escape.window="open = false">
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] bg-gray-900/25 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
            <div @click.away="open = false" class="bg-white rounded-xl shadow-xl w-full sm:max-w-md overflow-hidden text-center p-6">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-revision text-2xl sm:text-3xl text-amber-600'></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Reformular Plan Anual</h3>
                <p class="text-gray-500 text-sm mb-6">¿Estás seguro de que deseas devolver esta agenda a fase de formulación? El plan dejará de estar visible como "Publicado" hasta que vuelvas a aprobarlo.</p>

                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-center">
                    <button @click="open = false" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-white border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button wire:click="reformularAgendaConfirmada" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-amber-600 text-white rounded-lg font-semibold hover:bg-amber-700 transition-colors flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="reformularAgendaConfirmada">Sí, Reformular</span>
                        <span wire:loading wire:target="reformularAgendaConfirmada"><i class='bx bx-loader-alt animate-spin'></i> Procesando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div> 

    <!-- MODAL CONFIRMAR ELIMINACIÓN DE AGENDA -->
    <div x-data="{ open: @entangle('modalEliminarAgenda') }" @keydown.escape.window="open = false">
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] bg-gray-900/25 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
            <div @click.away="open = false" class="bg-white rounded-xl shadow-xl w-full sm:max-w-md overflow-hidden text-center p-6">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-trash text-2xl sm:text-3xl text-red-600'></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Eliminar Agenda Anual</h3>
                <p class="text-gray-500 text-sm mb-6">¿Estás seguro de que deseas eliminar este plan anual? Esta acción es irreversible y <strong>eliminará todas las actividades</strong> de este año.</p>
                
                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-center">
                    <button @click="open = false" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-white border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button wire:click="eliminarAgendaConfirmada" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="eliminarAgendaConfirmada">Sí, Eliminar</span>
                        <span wire:loading wire:target="eliminarAgendaConfirmada"><i class='bx bx-loader-alt animate-spin'></i> Borrando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMAR ELIMINACIÓN DE ACTIVIDAD -->
    <div x-data="{ open: @entangle('modalEliminarActividad') }" @keydown.escape.window="open = false">
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] bg-gray-900/25 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" style="display: none" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
            <div @click.away="open = false" class="bg-white rounded-xl shadow-xl w-full sm:max-w-md overflow-hidden text-center p-6">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-calendar-minus text-2xl sm:text-3xl text-red-600'></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Eliminar Actividad</h3>
                <p class="text-gray-500 text-sm mb-6">¿Estás seguro de que deseas eliminar esta actividad? Si tienes asistencias registradas, se perderán.</p>
                
                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-center">
                    <button @click="open = false" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-white border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button wire:click="eliminarActividadConfirmada" class="w-full sm:flex-1 px-4 py-2.5 sm:py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="eliminarActividadConfirmada">Sí, Eliminar</span>
                        <span wire:loading wire:target="eliminarActividadConfirmada"><i class='bx bx-loader-alt animate-spin'></i> Borrando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE AYUDA -->
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[150]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg flex items-center justify-center">
                                <i class='bx bx-help-circle text-2xl text-blue-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Agendas Anuales</h3>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-cog text-blue-500'></i> Funcionalidad General
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo te permite planificar todo el calendario deportivo y administrativo del año. Funciona bajo un esquema estricto de seguridad: puedes planificar en privado mediante <strong>borradores</strong> y hacerlos oficiales únicamente cuando los <strong>publiques</strong>.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-4">¿Qué significa cada estatus?</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    
                                    <div class="bg-white p-4 border border-sky-100 rounded-lg shadow-sm">
                                        <div class="mb-2"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-sky-100 text-sky-800 uppercase border border-sky-200"><i class='bx bx-pencil'></i> En Formulación</span></div>
                                        <p class="text-xs text-gray-600 leading-relaxed">Es un borrador privado. Aquí puedes agregar, editar o eliminar libremente eventos y fechas. No genera notificaciones ni es visible globalmente.</p>
                                    </div>
                                    
                                    <div class="bg-white p-4 border border-emerald-100 rounded-lg shadow-sm">
                                        <div class="mb-2"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-800 uppercase border border-emerald-200"><i class='bx bx-check-circle'></i> Publicada</span></div>
                                        <p class="text-xs text-gray-600 leading-relaxed">El plan es oficial. <strong>No puede ser editado ni eliminado</strong> para mantener la integridad. Habilita la vista de <em>Calendario Anual</em> en el inicio del sistema.</p>
                                    </div>
                                    
                                    <div class="bg-white p-4 border border-amber-100 rounded-lg shadow-sm">
                                        <div class="mb-2"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800 uppercase border border-amber-200"><i class='bx bx-revision'></i> Reformulación</span></div>
                                        <p class="text-xs text-gray-600 leading-relaxed">Si encuentras un error en una agenda publicada, puedes "Reformularla". Esto la devolverá temporalmente a tus borradores para permitir correcciones.</p>
                                    </div>
                                    
                                </div>
                            </section>

                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-sitemap text-blue-500'></i> Actividades y Fases
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Dentro de la visualización de una agenda en formulación, puedes crear <strong>Actividades Principales</strong> (por ejemplo: "Campeonato Estadal de Fútbol"). Si ese evento tiene múltiples etapas con fechas distintas, puedes usar el botón de añadir fase (<i class='bx bx-layer-plus text-sky-600 font-bold'></i>) para adjuntarle <strong>Subactividades</strong> (ejemplo: "Fase de Grupos", "Finales").
                                </p>
                            </section>

                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>