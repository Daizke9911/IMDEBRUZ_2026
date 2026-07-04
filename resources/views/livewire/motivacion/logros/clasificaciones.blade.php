<div x-data="{ open: false }">
    
    <!-- ENCABEZADO CON BOTÓN DE AYUDA -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Clasificaciones del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Configuración administrativa de los catálogos y métricas deportivas.</p>
        </div>
        
        <div class="flex items-center">
            <!-- BOTÓN DE AYUDA MINIMALISTA -->
            <button @click="open = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                <i class='bx bx-info-circle text-xl p-1'></i>
            </button>
        </div>
    </div>

    <!-- PESTAÑAS DE NAVEGACIÓN -->
    <div class="block lg:flex justify-between border-b border-gray-200 pb-4 mb-6">
        <div class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit shadow-sm">
            <a href="{{ route('motivacion.logros.index') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-trophy mr-2 text-lg opacity-70'></i> Logros
            </a>
            
            <a href="{{ route('motivacion.logros.ranking') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-award mr-2 text-lg opacity-70'></i> Ranking
            </a>
            
            <!-- Pestaña Activa -->
            <a href="{{ route('motivacion.logros.clasificaciones') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold bg-white text-teal-600 shadow-sm transition-all duration-300">
                <i class='bx bx-list-ul mr-2 text-lg'></i> Niveles y Posiciones
            </a>
            
            <a href="{{ route('motivacion.logros.estadisticas') }}" wire:navigate 
            class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
            </a>
        </div>
    </div>

    <!-- PANEL DUAL (CSS GRID) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- COLUMNA 1: NIVELES -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-slate-700 flex items-center">
                    <i class='bx bx-layer text-teal-600 text-xl mr-2'></i> Niveles de Logro
                </h3>
                <button wire:click="abrirModalNivel" class="text-xs bg-teal-100 text-teal-700 hover:bg-teal-200 px-3 py-1.5 rounded-lg font-bold transition flex items-center">
                    <i class='bx bx-plus mr-1'></i> Nuevo
                </button>
            </div>
            <div class="p-0 flex-1 overflow-y-auto">
                <ul class="divide-y divide-gray-100">
                    @forelse($this->niveles as $nivel)
                        <li class="flex items-center justify-between p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-4 h-4 rounded-full border border-gray-200 shadow-inner" style="background-color: {{ $nivel->color_hex }}"></span>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $nivel->nombre }}</p>
                                    <p class="text-xs text-gray-500">{{ $nivel->logros_count }} logros registrados</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button wire:click="abrirModalNivel({{ $nivel->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Editar">
                                    <i class='bx bx-edit text-xl'></i>
                                </button>
                                
                                @if($nivel->logros_count > 0)
                                    <!-- Botón Deshabilitado -->
                                    <button disabled class="p-1.5 text-gray-300 cursor-not-allowed rounded-lg transition-colors" title="No se puede eliminar: Está siendo usado en {{ $nivel->logros_count }} logro(s)">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                @else
                                    <!-- Botón Habilitado -->
                                    <button wire:click="confirmarEliminacion('nivel', {{ $nivel->id }})" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Eliminar Nivel">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="p-8 text-center text-gray-500 italic text-sm">No hay niveles registrados.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- COLUMNA 2: POSICIONES -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-slate-700 flex items-center">
                    <i class='bx bx-medal text-teal-600 text-xl mr-2'></i> Posiciones y Puntuación
                </h3>
                <button wire:click="abrirModalPosicion" class="text-xs bg-teal-100 text-teal-700 hover:bg-teal-200 px-3 py-1.5 rounded-lg font-bold transition flex items-center">
                    <i class='bx bx-plus mr-1'></i> Nueva
                </button>
            </div>
            <div class="p-0 flex-1 overflow-y-auto">
                <ul class="divide-y divide-gray-100">
                    @forelse($this->posiciones as $posicion)
                        <li class="flex items-center justify-between p-4 hover:bg-gray-50 transition-colors">
                            <div>
                                <p class="font-bold text-slate-800">{{ $posicion->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $posicion->logros_count }} logros registrados</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex flex-col items-center justify-center bg-amber-50 border border-amber-200 text-amber-700 rounded-lg px-3 py-1 w-16" title="Peso Estadístico">
                                    <span class="text-[10px] font-bold uppercase">Peso</span>
                                    <span class="font-black text-lg leading-tight">{{ $posicion->peso_estadistico }}</span>
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="abrirModalPosicion({{ $posicion->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Editar">
                                        <i class='bx bx-edit text-xl'></i>
                                    </button>
                                    
                                    @if($posicion->logros_count > 0)
                                        <!-- Botón Deshabilitado -->
                                        <button disabled class="p-1.5 text-gray-300 cursor-not-allowed rounded-lg transition-colors" title="No se puede eliminar: Está siendo usado en {{ $posicion->logros_count }} logro(s)">
                                            <i class='bx bx-trash text-xl'></i>
                                        </button>
                                    @else
                                        <!-- Botón Habilitado -->
                                        <button wire:click="confirmarEliminacion('posicion', {{ $posicion->id }})" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Eliminar Posición">
                                            <i class='bx bx-trash text-xl'></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="p-8 text-center text-gray-500 italic text-sm">No hay posiciones registradas.</li>
                    @endforelse
                </ul>
            </div>
        </div>

    </div>

    <!-- MODAL DE NIVEL -->
    <div x-data="{ open: @entangle('modalNivel') }" x-show="open" class="relative z-50" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto flex min-h-full items-end justify-center p-4 text-center sm:items-center">
            <div x-show="open" @click.outside="$wire.modalNivel = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-md">
                <form wire:submit.prevent="guardarNivel">
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">{{ $nivel_id ? 'Editar Nivel' : 'Nuevo Nivel' }}</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Nivel *</label>
                            <input type="text" wire:model="nivel_nombre" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500" placeholder="Ej: Nacional">
                            @error('nivel_nombre') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Color de Etiqueta *</label>
                            <div class="flex items-center gap-3">
                                <input type="color" wire:model="nivel_color" class="h-10 w-16 p-1 bg-white border border-gray-300 rounded-md cursor-pointer">
                                <span class="text-sm font-mono text-gray-500">{{ $nivel_color }}</span>
                            </div>
                            @error('nivel_color') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-teal-700">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DE POSICIÓN -->
    <div x-data="{ open: @entangle('modalPosicion') }" x-show="open" class="relative z-50" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto flex min-h-full items-end justify-center p-4 text-center sm:items-center">
            <div x-show="open" @click.outside="$wire.modalPosicion = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-md">
                <form wire:submit.prevent="guardarPosicion">
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">{{ $posicion_id ? 'Editar Posición' : 'Nueva Posición' }}</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Clasificación / Posición *</label>
                            <input type="text" wire:model="posicion_nombre" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500" placeholder="Ej: Medalla de Oro">
                            @error('posicion_nombre') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Peso Estadístico (Puntos) *</label>
                            <input type="number" wire:model="posicion_peso" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                            <p class="text-[10px] text-gray-500 mt-1">Este valor se sumará para calcular el rendimiento de los entrenadores.</p>
                            @error('posicion_peso') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-teal-700">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN -->
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-[60]" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 flex min-h-full items-center justify-center p-4 text-center">
            <div x-show="open" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-sm">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 mb-4">
                        <i class='bx bx-error text-2xl text-red-600'></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Eliminar Clasificación</h3>
                    <p class="text-sm text-gray-500 mt-2">¿Estás seguro de eliminar <strong>"{{ $nombreAEliminar }}"</strong> del catálogo? Esta acción no se puede deshacer.</p>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button wire:click="ejecutarEliminacion" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700 sm:ml-3 sm:w-auto">Sí, eliminar</button>
                    <button @click="open = false" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE AYUDA (DISEÑO REPLICADO) -->
    <div x-show="open" @keydown.escape.window="open = false"
         class="relative z-[70]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="open = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-list-ul text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Clasificaciones</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="open = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            <section>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    En este panel puedes configurar las etiquetas y valores que se utilizarán al registrar los éxitos deportivos. Estas configuraciones afectarán directamente la tabla de posiciones en la pestaña <strong>Ranking</strong>.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Catálogos Disponibles</h4>
                                <div class="grid gap-4">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-teal-100 text-teal-800 uppercase">Niveles</span></div>
                                        <p class="text-xs text-gray-600">Sirven para categorizar la magnitud del evento (Ej: Municipal, Estadal, Nacional). Puedes asignarles un color hexadecimal para identificarlos rápidamente de manera visual en todo el sistema.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800 uppercase">Posición y Peso</span></div>
                                        <p class="text-xs text-gray-600">Definen el lugar obtenido (Ej: Medalla de Oro). El <strong>Peso Estadístico</strong> representa la cantidad de puntos que vale este logro. El sistema sumará estos puntos de manera automática.</p>
                                    </div>
                                </div>
                            </section>
                            
                            <div class="flex gap-3 p-3 bg-red-50 border border-red-100 rounded-lg">
                                <i class='bx bx-shield-quarter text-xl text-red-600'></i>
                                <p class="text-xs text-red-800 leading-tight">
                                    <strong>Protección de Datos:</strong> El sistema no te permitirá eliminar un Nivel o una Posición si esta ya fue asignada a un logro existente, protegiendo así la integridad del historial.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="open = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>