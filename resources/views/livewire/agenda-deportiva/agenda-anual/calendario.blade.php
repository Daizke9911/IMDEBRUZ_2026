<div class="pb-10" x-data="{ showHelp: false }">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <div>
            <button onclick="window.history.back()" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 text-sm font-semibold mb-2 transition-colors focus:outline-none">
                <i class='bx bx-left-arrow-alt text-lg'></i> Volver a Agendas
            </button>
            <h2 class="text-3xl font-extrabold text-slate-800 flex items-center gap-2">
                <i class='bx bx-calendar text-blue-600'></i>
                Calendario Anual {{ $agenda->anio }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">Vista panorámica de todas las actividades planificadas para el año.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-semibold {{ $agenda->estatus === 'Publicada' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                <i class='bx {{ $agenda->estatus === 'Publicada' ? 'bx-check-circle' : 'bx-pencil' }}'></i> 
                {{ $agenda->estatus }}
            </span>

            {{-- BOTÓN EXPORTAR AGENDA COMPLETA --}}
            <button wire:click="exportarPDF" 
                    wire:loading.attr="disabled"
                    class="flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition-colors focus:outline-none disabled:bg-slate-400">
                <span wire:loading.remove wire:target="exportarPDF" class="flex items-center gap-1">
                    <i class='bx bxs-file-pdf text-xl text-red-400'></i>
                    <span class="hidden lg:inline">Exportar Plan</span>
                </span>
                <span wire:loading wire:target="exportarPDF" class="flex items-center gap-1">
                    <i class='bx bx-loader-alt animate-spin text-xl'></i>
                    <span class="hidden lg:inline">Generando...</span>
                </span>
            </button>

            {{-- BOTÓN REUTILIZAR --}}
            <button wire:click="confirmarReutilizacion" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition-colors focus:outline-none">
                <i class='bx bx-copy-alt text-xl'></i>
                <span class="hidden lg:inline">Clonar Plan</span>
            </button>

            {{-- BOTÓN DE AYUDA --}}
            <button @click="showHelp = true" class="flex items-center justify-center h-10 w-10 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                <i class='bx bx-help-circle text-2xl'></i>
            </button>
        </div>
    </div>

    <!-- CALENDARIO DE MESES -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        
        @foreach($this->meses as $mes)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm relative z-10 hover:z-50 hover:shadow-xl transition-all duration-300">
                
                <div class="bg-slate-50 border-b border-gray-100 px-4 py-3 text-center rounded-t-xl">
                    <h3 class="font-bold text-gray-800 uppercase tracking-widest text-sm">{{ $mes['nombre'] }}</h3>
                </div>
                
                <div class="p-4">
                    <div class="grid grid-cols-7 gap-1 text-center mb-2">
                        <div class="text-[10px] font-bold text-gray-400">L</div>
                        <div class="text-[10px] font-bold text-gray-400">M</div>
                        <div class="text-[10px] font-bold text-gray-400">M</div>
                        <div class="text-[10px] font-bold text-gray-400">J</div>
                        <div class="text-[10px] font-bold text-gray-400">V</div>
                        <div class="text-[10px] font-bold text-gray-400">S</div>
                        <div class="text-[10px] font-bold text-red-400">D</div>
                    </div>
                    
                    <div class="grid grid-cols-7 gap-y-2 gap-x-1 text-center">
                        
                        @for($i = 0; $i < $mes['offset']; $i++)
                            <div class="p-1"></div>
                        @endfor

                        @for($dia = 1; $dia <= $mes['dias']; $dia++)
                            @php
                                $fechaStr = sprintf('%04d-%02d-%02d', $agenda->anio, $mes['numero'], $dia);
                                $acts = $actividadesPorDia[$fechaStr] ?? [];
                                $hasActs = count($acts) > 0;
                            @endphp
                            
                            <div class="relative group">
                                <div class="w-7 h-7 mx-auto flex items-center justify-center rounded-full text-xs transition-all
                                    {{ $hasActs ? 'bg-blue-50 text-blue-800 font-bold cursor-default ring-1 ring-blue-200' : 'text-gray-600 hover:bg-gray-100 cursor-default' }}">
                                    {{ $dia }}
                                </div>
                                
                                @if($hasActs)
                                    <div class="absolute -bottom-1.5 left-1/2 transform -translate-x-1/2 flex gap-0.5 pointer-events-none">
                                        @foreach(array_slice($acts, 0, 3) as $act)
                                            <div class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $act['color'] }}"></div>
                                        @endforeach
                                        @if(count($acts) > 3)
                                            <div class="w-1.5 h-1.5 rounded-full bg-gray-400"></div>
                                        @endif
                                    </div>

                                    <div class="opacity-0 invisible group-hover:opacity-100 group-hover:visible absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 w-56 bg-gray-900 text-white text-xs rounded-lg p-2 z-[60] shadow-xl transition-all duration-200">
                                        <div class="font-bold border-b border-gray-700 pb-1 mb-1">{{ $dia }} de {{ $mes['nombre'] }}</div>
                                        <ul class="space-y-1.5 text-left">
                                            @foreach($acts as $act)
                                                <li>
                                                    <button type="button" 
                                                            wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $act['id'] }} })"
                                                            class="flex items-start gap-1.5 w-full text-left hover:text-blue-300 transition-colors">
                                                        <span class="w-2 h-2 rounded-full flex-shrink-0 mt-0.5" style="background-color: {{ $act['color'] }}"></span>
                                                        <span class="leading-tight">{{ $act['titulo'] }}</span>
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                                    </div>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- LÍNEA DE TIEMPO (TIMELINE) -->
    <div class="mt-12 bg-white rounded-xl shadow-sm border border-gray-200 p-6 lg:p-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-8 border-b border-gray-100 pb-4 gap-4">
            <div>
                <h3 class="font-extrabold text-gray-800 text-xl flex items-center gap-2">
                    <i class='bx bx-list-ul text-blue-600'></i> Agenda Detallada
                </h3>
                <p class="text-sm text-gray-500 mt-1">Todas las actividades ordenadas cronológicamente.</p>
            </div>
            <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 border border-blue-100 shadow-sm w-fit">
                <i class='bx bx-bar-chart-alt-2'></i> {{ $actividades->count() }} Eventos Registrados
            </div>
        </div>
        
        @if($actividades->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <i class='bx bx-calendar-x text-4xl text-gray-400'></i>
                </div>
                <h4 class="text-lg font-bold text-gray-700">No hay actividades</h4>
                <p class="text-gray-500 font-medium text-sm mt-1">Aún no se han planificado eventos para esta agenda.</p>
            </div>
        @else
            <div class="relative border-l-2 border-gray-200 ml-3 lg:ml-6 space-y-6 lg:space-y-8 pb-4">
                
                @foreach($actividades as $act)
                    <div class="relative pl-6 lg:pl-8 group">
                        <div class="absolute -left-[11px] top-4 w-5 h-5 rounded-full border-4 border-white shadow-sm transition-transform duration-300 group-hover:scale-125 {{ $act->padre ? 'bg-sky-400' : 'bg-blue-600' }}"></div>
                        
                        <div class="bg-white border {{ $act->padre ? 'border-sky-100 bg-sky-50/20' : 'border-gray-200 hover:border-blue-200' }} rounded-xl p-4 lg:p-5 shadow-sm hover:shadow-md transition-all flex flex-col lg:flex-row gap-4 lg:items-start">
                            
                            <div class="flex-shrink-0 flex flex-row lg:flex-col items-center lg:justify-center bg-gray-50 border border-gray-100 rounded-lg px-4 py-2 lg:w-24 lg:h-24 shadow-inner">
                                @if($act->fecha_inicio)
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest lg:mb-1 mr-3 lg:mr-0">
                                        {{ $act->fecha_inicio->translatedFormat('M') }}
                                    </span>
                                    <span class="text-3xl font-black {{ $act->padre ? 'text-sky-600' : 'text-blue-600' }} leading-none">
                                        {{ $act->fecha_inicio->format('d') }}
                                    </span>
                                @else
                                    <i class='bx bx-time-five text-3xl text-gray-300'></i>
                                    <span class="text-[10px] uppercase font-bold text-gray-400 mt-2 text-center leading-tight">Por<br>definir</span>
                                @endif
                            </div>

                            <div class="flex-grow flex flex-col">
                                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-3 mb-2 w-full">
                                    
                                    {{-- TÍTULO Y FASE --}}
                                    <div class="flex-1">
                                        @if($act->padre)
                                            <div class="text-[11px] font-bold text-sky-600 mb-1.5 flex items-center gap-1 uppercase tracking-wider">
                                                <i class='bx bx-subdirectory-right text-base'></i> Fase de: {{ $act->padre->titulo }}
                                            </div>
                                        @endif
                                        
                                        <h4 class="text-lg font-bold text-gray-800 leading-tight group-hover:text-blue-600 transition-colors">
                                            {{ $act->titulo }}
                                        </h4>
                                    </div>

                                    {{-- BOTONES DE ACCIÓN (NUEVO DISEÑO VISIBLE - DESKTOP) --}}
                                    @php
                                        $yaInicio = \Carbon\Carbon::today()->gte($act->fecha_inicio);
                                        $cantidadLogros = $yaInicio ? \App\Models\Logro::where('actividad_id', $act->id)->count() : 0;
                                    @endphp
                                    
                                    <div class="hidden lg:flex flex-wrap justify-end items-center gap-2 shrink-0">
                                        @if($yaInicio)
                                            @if($cantidadLogros > 0)
                                                <button wire:click="verLogrosActividad({{ $act->id }})" class="flex items-center gap-1 text-sm font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-2 rounded-lg transition-colors whitespace-nowrap border border-amber-300 shadow-sm" title="Ver medallas y reconocimientos del evento">
                                                    <i class='bx bx-trophy text-lg'></i> Honor ({{ $cantidadLogros }})
                                                </button>
                                            @endif
                                            <!-- SE AÑADE EL ID DE LA ACTIVIDAD A LA RUTA -->
                                            <a href="{{ route('motivacion.logros.create', ['actividad' => $act->id]) }}" wire:navigate class="flex items-center gap-1 text-sm font-semibold text-slate-600 bg-white hover:bg-slate-50 px-3 py-2 rounded-lg transition-colors whitespace-nowrap border border-slate-300 shadow-sm" title="Registrar nuevos ganadores">
                                                <i class='bx bx-plus-circle text-lg text-slate-400'></i> Cargar
                                            </a>
                                        @endif

                                        <button wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $act->id }} })" 
                                                class="flex items-center gap-1 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors whitespace-nowrap border border-blue-200 shadow-sm">
                                            <i class='bx bx-show text-lg'></i> Detalles
                                        </button>
                                    </div>
                                </div>

                                {{-- ETIQUETAS DE INFORMACIÓN (SIN LOS BOTONES) --}}
                                <div class="flex flex-wrap items-center gap-2 mt-2">
                                    @if($act->nomenclatura)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border shadow-sm" 
                                              style="background-color: {{ $act->nomenclatura->color_hex }}15; border-color: {{ $act->nomenclatura->color_hex }}40; color: {{ $act->nomenclatura->color_hex }};">
                                            <i class='bx bx-purchase-tag'></i> {{ $act->nomenclatura->descripcion }}
                                        </span>
                                    @endif

                                    @if($act->requiere_asistencia)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                                            <i class='bx bx-check-shield text-sm'></i> Asistencia Requerida
                                        </span>
                                    @endif
                                    
                                    @if($act->fecha_fin && $act->fecha_fin->ne($act->fecha_inicio))
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-gray-50 text-gray-600 border border-gray-200 shadow-sm">
                                            <i class='bx bx-calendar-check text-sm text-gray-400'></i> 
                                            Hasta el {{ $act->fecha_fin->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>
                                
                                {{-- BOTONES DE ACCIÓN (MÓVIL) --}}
                                <div class="lg:hidden mt-5 flex flex-col sm:flex-row gap-2">
                                    @if($yaInicio)
                                        @if($cantidadLogros > 0)
                                            <button wire:click="verLogrosActividad({{ $act->id }})" class="w-full sm:w-auto flex justify-center items-center gap-1 text-sm font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 px-4 py-2.5 rounded-lg transition-colors border border-amber-300 shadow-sm">
                                                <i class='bx bx-trophy text-lg'></i> Cuadro de Honor ({{ $cantidadLogros }})
                                            </button>
                                        @endif
                                        <!-- SE AÑADE EL ID DE LA ACTIVIDAD A LA RUTA -->
                                        <a href="{{ route('motivacion.logros.create', ['actividad' => $act->id]) }}" wire:navigate class="w-full sm:w-auto flex justify-center items-center gap-1 text-sm font-semibold text-slate-600 bg-white hover:bg-slate-50 px-4 py-2.5 rounded-lg transition-colors border border-slate-300 shadow-sm">
                                            <i class='bx bx-plus-circle text-lg text-slate-400'></i> Cargar Logro
                                        </a>
                                    @endif

                                    <button wire:click="$dispatch('abrir-modal-ver-actividad', { actividadId: {{ $act->id }} })" 
                                            class="w-full sm:w-auto flex justify-center items-center gap-1 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 px-4 py-2.5 rounded-lg transition-colors border border-blue-200 shadow-sm">
                                        <i class='bx bx-show text-lg'></i> Detalles
                                    </button>
                                </div>

                                {{-- PIE DE LA TARJETA (CONTROL DE ESTATUS DE TIEMPO) --}}
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-gray-500 flex items-center gap-1.5">
                                        <i class='bx bx-time text-gray-400 text-sm'></i> 
                                        
                                        @php $fechaFinCheck = $act->fecha_fin ?? $act->fecha_inicio; @endphp
                                        
                                        @if(\Carbon\Carbon::today()->gt($fechaFinCheck))
                                            <span class="text-slate-500 font-bold"><i class='bx bx-check-double'></i> Evento Culminado</span>
                                        @elseif(\Carbon\Carbon::today()->lt($act->fecha_inicio))
                                            Falta {{ \Carbon\Carbon::today()->diffInDays($act->fecha_inicio) }} días
                                        @elseif($act->fecha_inicio->isToday() && $act->fecha_inicio->eq($fechaFinCheck))
                                            <span class="text-emerald-600 font-bold">¡Es Hoy!</span>
                                        @else
                                            <span class="text-amber-600 font-bold flex items-center"><span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-ping mr-1.5"></span> En progreso</span>
                                        @endif
                                    </span>
                                    
                                    <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-0.5 rounded uppercase tracking-wider flex items-center gap-1 border border-slate-100">
                                        <i class='bx bx-folder-open'></i> Plan {{ $act->agendaAnual->anio }}
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
                
            </div>
        @endif
    </div>
    
    <!-- MODAL PRINCIPAL DE VER ACTIVIDAD -->
    <livewire:agenda-deportiva.agenda-anual.show-actividad />
    
    <!-- MODAL DE AUDITORIA DE ASISTENCIA -->
    <livewire:agenda-deportiva.agenda-anual.reporte-asistencia />

    <!-- NUEVO: MODAL DE RESULTADOS (CUADRO DE HONOR) -->
    <div x-data="{ open: @entangle('modalVerLogros') }" @keydown.escape.window="open = false" x-show="open" 
         class="relative z-[150]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center lg:items-center lg:p-0">
                
                <div x-show="open" @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" x-transition:enter-end="opacity-100 translate-y-0 lg:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 lg:scale-100" x-transition:leave-end="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all lg:my-8 lg:w-full lg:max-w-3xl border border-gray-100 flex flex-col max-h-[85vh]">
                    
                    <!-- HEADER DEL MODAL -->
                    <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-4 border-b border-amber-700 flex justify-between items-center shrink-0">
                        <div>
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <i class='bx bx-trophy mr-2 text-amber-200'></i> Cuadro de Honor
                            </h3>
                            <p class="text-xs text-amber-100 mt-1 flex items-center gap-1">
                                <i class='bx bx-calendar-event'></i> {{ $tituloActividadLogros }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden lg:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-amber-800 bg-amber-100 border border-amber-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="open = false" class="text-amber-100 hover:text-white transition-colors bg-amber-700/50 hover:bg-amber-700 p-1 rounded-lg">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>

                    <!-- CUERPO DEL MODAL (Logros) -->
                    <div class="px-6 py-6 overflow-y-auto flex-1 bg-slate-50">
                        <ul class="space-y-4">
                            @forelse($logrosDeActividad as $logro)
                                <li class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col sm:flex-row gap-4 sm:items-center">
                                    <!-- Icono de Medalla y Puntuación -->
                                    <div class="flex flex-col items-center justify-center bg-amber-50 border border-amber-200 rounded-lg p-3 shrink-0">
                                        <i class='bx bxs-medal text-amber-500 text-3xl'></i>
                                        <span class="text-[10px] font-black text-amber-700 mt-1">+{{ $logro->posicion->peso_estadistico ?? 0 }} pts</span>
                                    </div>
                                    
                                    <!-- Detalles del Logro -->
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 text-base">{{ $logro->titulo }}</h4>
                                        
                                        <!-- Protagonista -->
                                        <div class="mt-2 p-2 bg-slate-50 rounded-lg border border-slate-100">
                                            @if($logro->tipo_logro === 'club')
                                                <div class="flex items-center gap-2">
                                                    <div class="w-6 h-6 bg-indigo-100 text-indigo-600 rounded flex items-center justify-center text-xs border border-indigo-200 shrink-0">
                                                        <i class='bx bx-shield-quarter'></i>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-indigo-700">{{ $logro->escuelaClub->nombre_escuela ?? 'Organización no encontrada' }}</span>
                                                        <span class="text-[10px] text-gray-500 ml-1">Logro Institucional</span>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="flex flex-col gap-1.5">
                                                    @foreach($logro->atletas as $atleta)
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-[10px] font-bold border border-teal-200 shrink-0">
                                                                {{ substr($atleta->persona->nombre, 0, 1) }}{{ substr($atleta->persona->apellido, 0, 1) }}
                                                            </div>
                                                            <span class="text-xs font-bold text-slate-700">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-2 mt-3 items-center">
                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded">{{ $logro->posicion->nombre ?? 'N/A' }}</span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                                            <a href="{{ route('motivacion.logros.show', $logro->id) }}" wire:navigate class="text-[10px] font-bold text-blue-600 hover:text-blue-800 ml-auto flex items-center gap-1 group">
                                                Ver Expediente <i class='bx bx-right-arrow-alt group-hover:translate-x-0.5 transition-transform'></i>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <div class="text-center py-10">
                                    <i class='bx bx-ghost text-4xl text-gray-300 mb-2'></i>
                                    <p class="text-sm font-medium text-gray-500">No se pudieron cargar los resultados.</p>
                                </div>
                            @endforelse
                        </ul>
                    </div>
                    
                    <!-- FOOTER DEL MODAL -->
                    <div class="bg-white px-6 py-4 border-t border-gray-100 flex justify-end shrink-0">
                        <button @click="open = false" type="button" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-bold transition-colors shadow-sm">
                            Cerrar panel
                        </button>
                    </div>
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
            <div class="flex min-h-full items-end justify-center p-4 text-center lg:items-center lg:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" x-transition:enter-end="opacity-100 translate-y-0 lg:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 lg:scale-100" x-transition:leave-end="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all lg:my-8 lg:w-full lg:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg flex items-center justify-center">
                                <i class='bx bx-help-circle text-2xl text-blue-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Uso: Calendario Anual</h3>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="hidden lg:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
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
                                    <i class='bx bx-grid-alt text-blue-500'></i> Vista Panorámica (Grilla)
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    La primera sección del módulo muestra los 12 meses del año en formato de almanaque clásico.
                                </p>
                                <ul class="mt-3 space-y-2 text-sm text-gray-600 ml-6 list-disc marker:text-blue-500">
                                    <li>Los días con eventos tienen un <strong class="text-blue-800">fondo azul claro</strong>.</li>
                                    <li>Los <strong class="text-gray-800">pequeños puntos de colores</strong> indican la cantidad de eventos ese día. (El color depende de la clasificación del evento).</li>
                                    <li>Pasa el ratón (o toca en tu celular) sobre un día resaltado para ver el nombre exacto de la actividad y poder hacer clic para abrir sus detalles completos.</li>
                                </ul>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-time-five text-blue-500'></i> Agenda Detallada (Timeline)
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed mb-3">
                                    La sección inferior muestra una lectura cronológica vertical de todas las actividades. Es ideal para ver rápidamente las fechas de inicio, las clasificaciones y detectar qué eventos requieren pase de lista (asistencia).
                                </p>
                                
                                <div class="grid gap-3">
                                    <div class="flex gap-3 bg-white p-3 border border-gray-200 rounded-lg shadow-sm">
                                        <div class="w-4 h-4 mt-0.5 rounded-full bg-blue-600 shrink-0"></div>
                                        <p class="text-xs text-gray-600"><strong>Punto Azul (Evento Principal):</strong> Representa torneos, campeonatos o actividades primarias completas.</p>
                                    </div>
                                    <div class="flex gap-3 bg-white p-3 border border-sky-100 bg-sky-50/20 rounded-lg shadow-sm">
                                        <div class="w-4 h-4 mt-0.5 rounded-full bg-sky-400 shrink-0"></div>
                                        <p class="text-xs text-gray-600"><strong>Punto Celeste (Subactividad/Fase):</strong> Representa partidos, etapas eliminatorias o fases internas que dependen de un evento principal.</p>
                                    </div>
                                </div>
                            </section>

                            {{-- NUEVA SECCIÓN: RESULTADOS Y LOGROS --}}
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2 pt-2 border-t border-gray-100">
                                    <i class='bx bx-trophy text-amber-500'></i> Ciclo de Resultados y Logros
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed mb-4">
                                    Una vez que un evento ha comenzado o ya finalizó, el sistema habilita automáticamente las opciones para gestionar a los ganadores directamente desde la tarjeta del evento en la Agenda Detallada:
                                </p>
                                
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="bg-white p-4 border border-gray-200 rounded-lg shadow-sm">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-50 text-slate-500 border border-slate-200 mb-3">
                                            <i class='bx bx-medal text-sm text-slate-400'></i> Cargar Resultados
                                        </span>
                                        <p class="text-xs text-gray-600 leading-relaxed">
                                            Aparece si la actividad no tiene medallas registradas. Al presionarlo, el formulario se <strong>autocompletará</strong> con la fecha y nombre del evento, y te devolverá al calendario automáticamente tras guardar.
                                        </p>
                                    </div>

                                    <div class="bg-yellow-50/30 p-4 border border-yellow-200 rounded-lg shadow-sm">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-yellow-50 text-amber-700 border border-yellow-200 mb-3">
                                            <i class='bx bx-trophy text-sm'></i> Cuadro de Honor
                                        </span>
                                        <p class="text-xs text-gray-600 leading-relaxed">
                                            Aparece si el evento ya posee registros. Al darle clic, desplegará una ventana con todos los atletas y organizaciones que obtuvieron logros durante la actividad, junto con sus puntuaciones.
                                        </p>
                                    </div>
                                </div>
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

    <!-- MODAL DE REUTILIZACIÓN (CLONAR) -->
    <div x-data="{ open: @entangle('modalReutilizar') }" x-show="open" 
         class="relative z-[150]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center lg:items-center lg:p-0">
                
                <div x-show="open" @click.away="open = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" x-transition:enter-end="opacity-100 translate-y-0 lg:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 lg:scale-100" x-transition:leave-end="opacity-0 translate-y-4 lg:translate-y-0 lg:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all lg:my-8 lg:w-full lg:max-w-md border border-gray-100">
                    
                    <div class="bg-white px-6 py-6 border-b border-gray-100">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 mb-4">
                            <i class='bx bx-copy-alt text-3xl text-indigo-600'></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 text-center mb-2" id="modal-title">Clonar Planificación</h3>
                        <p class="text-sm text-gray-500 text-center mb-6">
                            Se creará una copia exacta de esta agenda (con todas sus fases y disciplinas) en formato <strong class="text-amber-600">Borrador</strong>. Ingresa el año al que deseas copiarla.
                        </p>

                        <div class="space-y-4">
                            <div>
                                <label for="nuevoAnio" class="block text-sm font-semibold text-gray-700 mb-1">Año Destino</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class='bx bx-calendar text-gray-400 text-lg'></i>
                                    </div>
                                    <input type="number" wire:model="nuevoAnio" id="nuevoAnio" min="2020" max="2100"
                                           class="pl-10 w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none transition-all font-semibold" />
                                </div>
                                @error('nuevoAnio') <span class="text-red-500 text-xs mt-1 block font-medium"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex flex-col lg:flex-row-reverse gap-3 border-t border-gray-100">
                        <button wire:click="reutilizarAgenda" type="button" class="w-full lg:w-auto inline-flex justify-center items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 transition-colors">
                            <span wire:loading.remove wire:target="reutilizarAgenda">Clonar Agenda</span>
                            <span wire:loading wire:target="reutilizarAgenda"><i class='bx bx-loader-alt animate-spin mr-2'></i> Copiando...</span>
                        </button>
                        <button @click="open = false" type="button" class="w-full lg:w-auto mt-3 lg:mt-0 inline-flex justify-center rounded-lg bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>