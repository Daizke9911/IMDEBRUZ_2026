{{-- Inicializamos x-data en la raíz para controlar el modal explicativo de nuevos usuarios --}}
<div class="max-w-7xl mx-auto" x-data="{ showHelp: false }">
    
    {{-- CABECERA --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registro de Acciones</h2>
            <p class="text-sm text-gray-500 mt-1">Monitoreo y trazabilidad de los movimientos del sistema en tiempo real.</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class='bx bx-search text-gray-400'></i>
                            </div>
                            <input wire:model.live.debounce.300ms="search" type="text" id="search" class="block w-64 pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 sm:text-sm" placeholder="Buscar evento, usuario o módulo...">
                        </div>

                        {{-- BOTÓN INFORMATIVO AL LADO DEL BUSCADOR --}}
                        <button type="button" @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                            <i class='bx bx-info-circle text-xl'></i>
                        </button>
                    </div>

                    @if($search)
                        <button wire:click="$set('search', '')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                            <i class='bx bx-x mr-2'></i> Limpiar
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR DE LA TABLA --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-24">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="p-4 font-semibold rounded-tl-xl">Fecha y Hora</th>
                        <th class="p-4 font-semibold">Usuario Responsable</th>
                        
                        {{-- FILTRO POR MÓDULO --}}
                        <th class="p-2 font-semibold min-w-[160px]">
                            <select wire:model.live="filtroModulo" class="block w-full border-gray-300 rounded-md text-xs bg-slate-50 focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-100 transition-colors">
                                <option value="">Todos los Módulos</option>
                                <option value="Atleta">Atleta</option>
                                <option value="Persona">Persona</option>
                                <option value="Trabajador">Trabajador</option>
                                <option value="User">Usuario / Acceso</option>
                                <option value="Entrenador">Entrenador</option>
                                <option value="Representante">Representante</option>
                                <option value="Disciplina">Disciplina</option>
                            </select>
                        </th>
                        
                        {{-- FILTRO POR TIPO DE EVENTO --}}
                        <th class="p-2 font-semibold min-w-[150px]">
                            <select wire:model.live="filtroEvento" class="block w-full border-gray-300 rounded-md text-xs bg-slate-50 focus:ring-teal-500 focus:border-teal-500 py-1.5 pl-2 pr-8 font-semibold uppercase tracking-wider text-gray-500 shadow-sm cursor-pointer hover:bg-gray-100 transition-colors">
                                <option value="">Todas las Acciones</option>
                                <option value="created">Creaciones</option>
                                <option value="updated">Actualizaciones</option>
                                <option value="deleted">Eliminaciones</option>
                                <option value="restored">Restauraciones</option>
                            </select>
                        </th>
                        
                        <th class="p-4 font-semibold text-center rounded-tr-xl">Detalles</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($auditorias ?? [] as $audit)
                        <tr class="hover:bg-slate-50 transition-colors" x-data="{ verDetalles: false }">
                            
                            <td class="p-4 text-gray-600 font-medium whitespace-nowrap text-sm">
                                <i class='bx bx-calendar text-gray-400 mr-1'></i> {{ $audit->created_at->format('d/m/Y') }}
                                <span class="text-gray-400 mx-1">|</span>
                                <i class='bx bx-time text-gray-400 mr-1'></i> {{ $audit->created_at->format('h:i A') }}
                            </td>
                            
                            <td class="p-4 text-gray-900 text-sm">
                                <div class="flex items-center space-x-2">
                                    <div class="h-8 w-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-bold shrink-0">
                                        @if($audit->user && $audit->user->persona)
                                            {{ substr($audit->user->persona->nombre, 0, 1) }}{{ substr($audit->user->persona->apellido, 0, 1) }}
                                        @else
                                            <i class='bx bx-bot'></i>
                                        @endif
                                    </div>
                                    <div class="font-medium">
                                        @if($audit->user && $audit->user->persona)
                                            {{ $audit->user->persona->nombre }} {{ $audit->user->persona->apellido }}
                                        @else
                                            Sistema / Anónimo
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="p-4 text-gray-600 text-sm">
                                <span class="font-semibold text-slate-700">{{ class_basename($audit->auditable_type) }}</span> 
                                <span class="text-xs text-gray-400 ml-1">(ID: {{ $audit->auditable_id }})</span>
                            </td>
                            
                            <td class="p-4">
                                @if($audit->event === 'created')
                                    <div class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i class='bx bx-plus-circle mr-1'></i> Creación
                                    </div>
                                @elseif($audit->event === 'updated')
                                    <div class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                        <i class='bx bx-edit-alt mr-1'></i> Actualización
                                    </div>
                                @elseif($audit->event === 'deleted')
                                    <div class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                                        <i class='bx bx-trash mr-1'></i> Eliminación
                                    </div>
                                @elseif($audit->event === 'restored')
                                    <div class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800 border border-amber-200">
                                        <i class='bx bx-reset mr-1'></i> Restauración
                                    </div>
                                @else
                                    <div class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                        <i class='bx bx-cog mr-1'></i> {{ ucfirst($audit->event) }}
                                    </div>
                                @endif
                            </td>
                            
                            <td class="p-4 text-center">
                                <button @click="verDetalles = true" class="text-teal-600 hover:text-teal-800 bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors">
                                    <i class='bx bx-search-alt mr-1'></i> Ver Registro
                                </button>

                                {{-- MODAL INDIVIDUAL POR CADA REGISTRO DE AUDITORÍA --}}
                                <div x-show="verDetalles" @keydown.escape.window="verDetalles = false" class="relative z-50 text-left" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
                                    <div x-show="verDetalles" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
                                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                                        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                            <div x-show="verDetalles" 
                                                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                                 @click.outside="verDetalles = false"
                                                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">
                                                
                                                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                                    <div class="flex items-center">
                                                        <div class="mx-auto flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-teal-100 sm:mx-0 sm:h-10 sm:w-10 mr-4">
                                                            <i class='bx bx-history text-xl text-teal-600'></i>
                                                        </div>
                                                        <div>
                                                            <h3 class="text-lg font-bold text-gray-900">Detalles de la Acción</h3>
                                                            <p class="text-xs text-gray-500">Registro ID: {{ $audit->id }} | Dirección IP: {{ $audit->ip_address }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-3">
                                                        <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                                            ESC
                                                        </span>
                                                        <button @click="verDetalles = false" class="text-gray-400 hover:text-red-500 transition-colors">
                                                            <i class='bx bx-x text-3xl'></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-white px-6 py-5">
                                                    <div class="grid grid-cols-2 gap-6">
                                                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                                                            <div class="bg-red-50 px-4 py-2 border-b border-red-100">
                                                                <h4 class="text-xs font-bold text-red-800 uppercase tracking-wider"><i class='bx bx-minus-circle mr-1'></i> Valores Anteriores</h4>
                                                            </div>
                                                            <div class="p-4 bg-gray-50/50 min-h-[150px] max-h-[300px] overflow-y-auto">
                                                                @forelse($audit->old_values as $key => $value)
                                                                    <div class="mb-2 last:mb-0">
                                                                        <span class="block text-[10px] font-bold text-gray-500 uppercase">{{ $key }}</span>
                                                                        <span class="block text-sm text-gray-800 break-words bg-white px-2 py-1 rounded border border-gray-100 mt-0.5">{{ is_array($value) ? json_encode($value) : ($value ?? 'N/A') }}</span>
                                                                    </div>
                                                                @empty
                                                                    <p class="text-sm text-gray-400 italic text-center mt-10">No hay datos previos (Registro nuevo).</p>
                                                                @endforelse
                                                            </div>
                                                        </div>

                                                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                                                            <div class="bg-emerald-50 px-4 py-2 border-b border-emerald-100">
                                                                <h4 class="text-xs font-bold text-emerald-800 uppercase tracking-wider"><i class='bx bx-plus-circle mr-1'></i> Valores Nuevos</h4>
                                                            </div>
                                                            <div class="p-4 bg-gray-50/50 min-h-[150px] max-h-[300px] overflow-y-auto">
                                                                @forelse($audit->new_values as $key => $value)
                                                                    <div class="mb-2 last:mb-0">
                                                                        <span class="block text-[10px] font-bold text-gray-500 uppercase">{{ $key }}</span>
                                                                        <span class="block text-sm text-gray-800 break-words bg-white px-2 py-1 rounded border border-gray-100 mt-0.5">{{ is_array($value) ? json_encode($value) : ($value ?? 'N/A') }}</span>
                                                                    </div>
                                                                @empty
                                                                    <p class="text-sm text-gray-400 italic text-center mt-10">No hay datos nuevos (Registro eliminado).</p>
                                                                @endforelse
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                                                    <button @click="verDetalles = false" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                                                        Cerrar Ventana
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- FIN DEL MODAL INDIVIDUAL --}}

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class='bx bx-history text-5xl mb-3 text-teal-200'></i>
                                    <p class="text-lg font-medium text-gray-700">No hay registros de auditoría</p>
                                    <p class="text-sm mt-1">El historial de modificaciones está vacío o no coincide con los filtros aplicados.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- PAGINACIÓN --}}
        @if(isset($auditorias) && $auditorias->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-xl">
                {{ $auditorias->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL GLOBAL INFORMATIVO / GUÍA DEL MÓDULO PARA NUEVOS USUARIOS --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false" class="relative z-50 text-left" aria-labelledby="modal-title-help" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="showHelp" x-transition.opacity class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     @click.outside="showHelp = false"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-100 text-teal-600">
                                <i class='bx bx-book-open text-xl'></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-900" id="modal-title-help">Guía del Módulo de Auditoría</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-red-500 transition-colors">
                                <i class='bx bx-x text-2xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-5 space-y-4 text-sm text-gray-600">
                        <p>
                            ¡Bienvenido al **Registro de Acciones**! Este módulo ha sido diseñado para garantizar la máxima transparencia, seguridad y control interno de los expedientes dentro de **IMDEBRUZ**.
                        </p>
                        
                        <div class="space-y-1">
                            <h4 class="font-bold text-slate-800 flex items-center"><i class='bx bx-target-lock text-teal-600 mr-2 text-base'></i> ¿Cuál es su Objetivo?</h4>
                            <p class="pl-6 text-xs leading-relaxed text-gray-500">
                                Mantener un histórico inmutable y cronológico de cada alteración en la base de datos. Sirve para supervisar el uso correcto de los accesos y rastrear el origen de cualquier modificación técnica o administrativa.
                            </p>
                        </div>

                        <div class="space-y-2">
                            <h4 class="font-bold text-slate-800 flex items-center"><i class='bx bx-list-check text-teal-600 mr-2 text-base'></i> ¿Qué información recopila?</h4>
                            <ul class="list-disc pl-10 text-xs space-y-1.5 leading-relaxed text-gray-500">
                                <li><strong>Usuario Responsable:</strong> El nombre de la persona que inició sesión y guardó los cambios.</li>
                                <li><strong>Tipo de Operación:</strong> Clasifica si fue una Creación, Modificación, Eliminación o Restauración.</li>
                                <li><strong>Rastreo Técnico:</strong> Almacena la dirección IP del equipo físico, fecha y hora precisa del movimiento.</li>
                                <li><strong>Trazabilidad de Datos:</strong> Muestra el estado anterior del registro frente al estado nuevo para auditorías.</li>
                            </ul>
                        </div>

                        <div class="bg-teal-50 border border-teal-100 rounded-xl p-3 text-xs text-teal-800 flex items-start">
                            <i class='bx bx-shield-quarter text-lg mr-2 mt-0.5 shrink-0'></i>
                            <p class="leading-relaxed">
                                <strong>Nota de Seguridad:</strong> Este registro está protegido contra manipulaciones. Los datos almacenados sirven como soporte técnico oficial ante revisiones institucionales o pérdidas accidentales de datos.
                            </p>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="w-full sm:w-auto justify-center rounded-lg bg-slate-800 hover:bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors text-center">
                            Entendido
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush