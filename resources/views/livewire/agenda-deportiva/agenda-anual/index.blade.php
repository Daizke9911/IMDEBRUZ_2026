<div x-data="{ showHelp: false, modalEliminar: false, actividadIdAEliminar: null, tituloActividad: '' }">
    
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Agenda Deportiva Anual</h2>
            <p class="text-sm text-gray-500 mt-1">Planificación y gestión de actividades de <strong>IMDEBRUZ</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('agenda-deportiva.agenda-anual.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl mr-2'></i>
                    <span class="whitespace-nowrap">Nueva Actividad</span>
                </a>

                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none">
                    <i class='bx bx-info-circle text-xl'></i>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        
        <div class="xl:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                @php
                    Carbon\Carbon::setLocale('es'); // Aseguramos que el mes salga en español
                    $fechaBase = Carbon\Carbon::create($anioActual, $mesActual, 1);
                @endphp
                <h3 class="text-lg font-bold text-slate-800 capitalize">
                    {{ $fechaBase->translatedFormat('F Y') }}
                </h3>
                <div class="flex items-center gap-1">
                    <button wire:click="mesAnterior" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition-colors">
                        <i class='bx bx-chevron-left text-xl'></i>
                    </button>
                    <button wire:click="mount" class="px-3 py-1 text-xs font-bold text-slate-500 hover:text-teal-600 transition-colors">
                        HOY
                    </button>
                    <button wire:click="mesSiguiente" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-800 transition-colors">
                        <i class='bx bx-chevron-right text-xl'></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-7 border-b border-slate-100 bg-white">
                @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $dia)
                    <div class="py-2 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        {{ $dia }}
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 flex-1 bg-slate-50 gap-px border-b border-slate-100">
                @php
                    $inicioMes = $fechaBase->copy()->startOfMonth();
                    $finMes = $fechaBase->copy()->endOfMonth();
                    $inicioCalendario = $inicioMes->copy()->startOfWeek(Carbon\Carbon::MONDAY);
                    $finCalendario = $finMes->copy()->endOfWeek(Carbon\Carbon::SUNDAY);
                    $diaActual = $inicioCalendario->copy();
                @endphp

                @while($diaActual->lte($finCalendario))
                    @php
                        $esMesActual = $diaActual->month === $mesActual;
                        $esHoy = $diaActual->isToday();
                        $fechaString = $diaActual->format('Y-m-d');
                        $eventosHoy = $eventosDelMes->get($fechaString, collect());
                    @endphp
                    
                    <div class="min-h-[80px] bg-white p-2 flex flex-col transition-colors hover:bg-slate-50/50">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-xs font-semibold flex items-center justify-center w-6 h-6 rounded-full {{ $esHoy ? 'bg-teal-600 text-white' : ($esMesActual ? 'text-slate-700' : 'text-slate-300') }}">
                                {{ $diaActual->day }}
                            </span>
                        </div>
                        
                        <div class="flex-1 flex flex-col gap-1 overflow-y-auto">
                            @foreach($eventosHoy->take(2) as $evento)
                                <div class="text-[10px] leading-tight font-medium truncate px-1.5 py-0.5 rounded border"
                                     style="background-color: {{ $evento->nomenclatura->color_hex }}15; border-color: {{ $evento->nomenclatura->color_hex }}40; color: {{ $evento->nomenclatura->color_hex }};"
                                     title="{{ $evento->titulo }}">
                                    {{ $evento->titulo }}
                                </div>
                            @endforeach
                            @if($eventosHoy->count() > 2)
                                <div class="text-[10px] text-slate-400 font-medium pl-1">
                                    +{{ $eventosHoy->count() - 2 }} más
                                </div>
                            @endif
                        </div>
                    </div>
                    @php $diaActual->addDay(); @endphp
                @endwhile
            </div>
        </div>

        <div class="xl:col-span-1 bg-white rounded-xl shadow-sm border border-slate-200 flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <i class='bx bx-bell text-teal-600 text-xl'></i>
                <h3 class="text-lg font-bold text-slate-800">Próximos Eventos</h3>
            </div>
            
            <div class="p-6 flex-1 flex flex-col gap-4">
                @forelse($proximosEventos as $evento)
                    <div class="flex items-start gap-4 p-3 rounded-lg border border-slate-100 bg-slate-50/50 hover:border-teal-200 transition-colors">
                        <div class="flex flex-col items-center justify-center min-w-[50px] text-center border-r border-slate-200 pr-4">
                            <span class="text-xs font-bold text-slate-400 uppercase">{{ $evento->fecha_inicio->translatedFormat('M') }}</span>
                            <span class="text-xl font-black text-slate-800 leading-none my-0.5">{{ $evento->fecha_inicio->format('d') }}</span>
                            <span class="text-[10px] font-semibold text-slate-500">{{ $evento->fecha_inicio->format('h:i A') }}</span>
                        </div>
                        
                        <div class="flex-1 overflow-hidden">
                            <h4 class="text-sm font-bold text-slate-800 truncate" title="{{ $evento->titulo }}">{{ $evento->titulo }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-white border border-slate-200" style="color: {{ $evento->nomenclatura->color_hex }};">
                                    {{ $evento->nomenclatura->codigo }}
                                </span>
                                @if($evento->requiere_asistencia)
                                    <span class="text-[10px] text-slate-500 font-medium"><i class='bx bx-list-check'></i> Asistencia req.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-slate-400">
                        <i class='bx bx-calendar-check text-4xl mb-2 text-slate-200'></i>
                        <p class="text-sm text-center">No hay eventos planificados a corto plazo.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/50 text-center rounded-b-xl">
                <a href="#tabla-completa" class="text-xs font-bold text-teal-600 hover:text-teal-800 transition-colors">
                    Ver todos los eventos <i class='bx bx-down-arrow-alt'></i>
                </a>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-4" id="tabla-completa">
        <div class="p-0 w-full sm:w-1/3">
            <div class="flex items-center space-x-2 w-full">
                <div class="flex-1 w-full relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class='bx bx-search text-gray-400'></i>
                    </div>
                    <input wire:model.live.debounce.300ms="busqueda" type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar actividad por título...">
                </div>
                @if($busqueda)
                    <button wire:click="$set('busqueda', '')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class='bx bx-x sm:mr-2'></i><span class="hidden sm:inline">Limpiar</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="block lg:hidden mb-4 space-y-3">
        <select wire:model.live="nomenclaturaFiltro" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2.5 pl-3 pr-10 font-semibold uppercase tracking-wider text-gray-600 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
            <option value="">Todas las Nomenclaturas</option>
            @foreach($nomenclaturas as $nom)
                <option value="{{ $nom->id }}">{{ $nom->codigo }} - {{ $nom->descripcion }}</option>
            @endforeach
        </select>

        <select wire:model.live="estatusFiltro" class="block w-full border-gray-300 rounded-lg text-sm bg-white focus:ring-teal-500 focus:border-teal-500 py-2.5 pl-3 pr-10 font-semibold uppercase tracking-wider text-gray-600 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
            <option value="">Todos los Estatus</option>
            <option value="Programada">Programada</option>
            <option value="En Ejecución">En Ejecución</option>
            <option value="Verificada">Verificada</option>
            <option value="Suspendida">Suspendida</option>
        </select>
    </div>

    <x-tabla>
        <x-slot name="head">
            
            <x-tabla.heading sortable wire:click="sortBy('titulo')" :direction="$sortField === 'titulo' ? $sortDirection : null" class="rounded-tl-xl">
                Actividad
            </x-tabla.heading>
            
            <x-tabla.heading class="min-w-[180px] !p-2">
                <select wire:model.live="nomenclaturaFiltro" class="block w-full border-gray-300 rounded-md text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                    <option value="">Tipos / Nomenclaturas</option>
                    @foreach($nomenclaturas as $nom)
                        <option value="{{ $nom->id }}">{{ $nom->codigo }}</option>
                    @endforeach
                </select>
            </x-tabla.heading>
            
            <x-tabla.heading sortable wire:click="sortBy('fecha_inicio')" :direction="$sortField === 'fecha_inicio' ? $sortDirection : null">
                Fecha y Hora
            </x-tabla.heading>
            
            <x-tabla.heading class="min-w-[160px] !p-2">
                <select wire:model.live="estatusFiltro" class="block w-full border-gray-300 rounded-md text-xs bg-white focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors">
                    <option value="">Todos los Estatus</option>
                    <option value="Programada">Programada</option>
                    <option value="En Ejecución">En Ejecución</option>
                    <option value="Verificada">Verificada</option>
                    <option value="Suspendida">Suspendida</option>
                </select>
            </x-tabla.heading>

            <x-tabla.heading class="text-center rounded-tr-xl">
                Acciones
            </x-tabla.heading>
        </x-slot>

        @forelse($actividades as $actividad)
            <x-tabla.row>
                
                <x-tabla.cell mobileLabel="Actividad">
                    <div class="flex flex-col">
                        <span class="text-gray-900 font-bold lg:font-medium">{{ $actividad->titulo }}</span>
                        @if($actividad->requiere_asistencia)
                            <span class="text-[10px] uppercase font-bold text-teal-600 mt-0.5"><i class='bx bx-list-check'></i> Requiere Asistencia</span>
                        @endif
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Nomenclatura">
                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-xs font-bold bg-slate-100 border border-slate-200" style="color: {{ $actividad->nomenclatura->color_hex }};">
                        <i class='bx bx-purchase-tag'></i>
                        {{ $actividad->nomenclatura->codigo }}
                    </span>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Fecha">
                    <div class="text-gray-600 font-medium lg:font-normal text-sm flex items-center gap-1.5">
                        <i class='bx bx-calendar text-gray-400 text-lg'></i>
                        <span>{{ $actividad->fecha_inicio->format('d/m/Y h:i A') }}</span>
                    </div>
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Estatus">
                    @if($actividad->estatus_verificacion === 'Suspendida')
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                            <p><i class='bx bx-x-circle mr-1'></i> Suspendida</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                La actividad fue cancelada.
                            </div>
                        </div>
                    @elseif($actividad->estatus_verificacion === 'Verificada') 
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                            <p><i class='bx bx-check-shield mr-1'></i> Verificada</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                Ejecutada y verificada por el entrenador.
                            </div>
                        </div>
                    @elseif($actividad->estatus_verificacion === 'En Ejecución')
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <p><i class='bx bx-run mr-1'></i> En Ejecución</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                La actividad se está desarrollando actualmente.
                            </div>
                        </div>
                    @else
                        <div class="relative group px-2 py-1 lg:py-0 inline-flex items-center text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                            <p><i class='bx bx-calendar-event mr-1'></i> Programada</p>
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-xs rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center shadow-lg pointer-events-none">
                                A la espera de la fecha de inicio.
                            </div>
                        </div>
                    @endif
                </x-tabla.cell>
                
                <x-tabla.cell mobileLabel="Acciones" isActions>
                    <div class="flex items-center space-x-3 lg:justify-center">
                        <button class="text-slate-500 hover:text-slate-800 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Ver Detalles">
                            <i class='bx bx-show text-xl'></i>
                        </button>
                        <button class="text-blue-500 hover:text-blue-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Editar Actividad">
                            <i class='bx bx-edit text-xl'></i>
                        </button>
                        <button @click="modalEliminar = true; actividadIdAEliminar = {{ $actividad->id }}; tituloActividad = '{{ addslashes($actividad->titulo) }}'" 
                                class="text-red-500 hover:text-red-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent" title="Eliminar Actividad">
                            <i class='bx bx-trash text-xl'></i>
                        </button>
                    </div>
                </x-tabla.cell>
            </x-tabla.row>
        @empty
            <x-tabla.row>
                <td colspan="5" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                    <div class="flex flex-col items-center justify-center w-full">
                        <i class='bx bx-calendar-x text-5xl mb-3 text-teal-200'></i>
                        <p class="text-lg font-medium text-gray-700">No hay actividades registradas</p>
                        <p class="text-sm mt-1">Haz clic en "Nueva Actividad" para agendar el primer evento.</p>
                    </div>
                </td>
            </x-tabla.row>
        @endforelse

        @if($actividades->hasPages())
            <x-slot name="pagination">
                {{ $actividades->links() }}
            </x-slot>
        @endif
    </x-tabla>

    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100" @click.away="showHelp = false">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-calendar-event text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Agenda Deportiva</h3>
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
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo te permite planificar todas las actividades anuales de la institución. Los eventos pueden ser únicos (asignados a una sola disciplina) o generales (donde múltiples disciplinas asisten).
                                </p>
                            </section>

                            <section class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                                <h4 class="font-bold text-blue-800 flex items-center gap-2 mb-3">
                                    <i class='bx bx-calendar text-xl'></i> Navegación del Calendario
                                </h4>
                                <div class="space-y-3 text-sm text-blue-900/80">
                                    <p><strong><i class='bx bx-grid-alt mr-1'></i> Cuadrícula Mensual:</strong> Muestra los eventos programados en su día correspondiente. Cada evento tiene el color de su <strong>Nomenclatura</strong> para que identifiques el tipo de actividad rápidamente.</p>
                                    <p><strong><i class='bx bx-navigation mr-1'></i> Avanzar / Retroceder:</strong> Usa las flechas en la cabecera del calendario para planificar a futuro. El botón <strong>HOY</strong> te regresa instantáneamente al mes en curso.</p>
                                    <p><strong><i class='bx bx-bell mr-1'></i> Próximos Eventos:</strong> El panel lateral siempre destaca las 3 actividades más cercanas a realizarse a partir del día de hoy, sin importar qué mes estés mirando en la cuadrícula.</p>
                                </div>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Ciclo de Vida de la Actividad</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 uppercase">Programada</span></div>
                                        <p class="text-xs text-gray-600">Estado inicial. La actividad tiene fecha asignada pero aún no ha ocurrido.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-yellow-100 text-yellow-800 uppercase">En Ejecución</span></div>
                                        <p class="text-xs text-gray-600">El evento está ocurriendo en este momento o está abierto para marcaje.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-green-100 text-green-800 uppercase">Verificada</span></div>
                                        <p class="text-xs text-gray-600">Culminada. Los entrenadores ya realizaron el pase de asistencia obligatorio.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-red-100 text-red-800 uppercase">Suspendida</span></div>
                                        <p class="text-xs text-gray-600">Cancelada por causas externas (clima, logística, etc.).</p>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="modalEliminar" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="modalEliminar" x-transition.opacity class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="modalEliminar" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100" @click.away="modalEliminar = false">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Eliminar Actividad</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro de que deseas eliminar la actividad <strong x-text="tituloActividad"></strong>? Se perderán todos los pases de asistencia vinculados a este evento.
                                        <br><br> <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button x-on:click="$wire.eliminarActividad(actividadIdAEliminar).then(() => { modalEliminar = false })" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            <span wire:loading.remove wire:target="eliminarActividad">Eliminar Actividad</span>
                            <span wire:loading wire:target="eliminarActividad"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button @click="modalEliminar = false" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>