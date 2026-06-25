<div x-data="{ open: @entangle('open') }" @keydown.escape.window="if(!document.body.classList.contains('modal-disciplina-open')) open = false">
    
    <div x-show="open" 
         style="display: none"
         class="fixed inset-0 z-[100] bg-gray-900/10 transition-opacity backdrop-blur-sm"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
    </div>

    <div x-show="open" 
         style="display: none"
         @click.self="open = false" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0"
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
         
        <div class="bg-white rounded-xl shadow-xl transform transition-all sm:max-w-2xl w-full overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class='bx bx-calendar-event text-blue-600 text-2xl'></i>
                    Registrar Nueva Actividad
                </h3>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                        ESC
                    </span>
                    <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>
            </div>

            <div class="px-6 py-6 max-h-[80vh] overflow-y-auto">
                <form wire:submit="save">
                    
                    @if($actividad_padre_id)
                        <div class="mb-5 bg-sky-50 p-4 rounded-xl border border-sky-100 flex items-center gap-3">
                            <div class="w-10 h-10 bg-sky-100 rounded-full flex items-center justify-center text-sky-600 shadow-sm flex-shrink-0">
                                <i class='bx bx-git-branch text-xl'></i>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-sky-600 uppercase tracking-wider">Subactividad Vinculada</span>
                                <span class="block text-sm text-gray-700 mt-0.5">Esta actividad se registrará como una fase, etapa o partido del evento principal seleccionado.</span>
                            </div>
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-1">Título de la Actividad *</label>
                            <input type="text" wire:model="titulo" id="titulo" placeholder="Ej. Campeonato Regional..."
                                   class="w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all" />
                            @error('titulo') <span class="text-red-500 text-xs mt-1"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="nomenclatura_id" class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Evento *</label>
                            <select wire:model="nomenclatura_id" id="nomenclatura_id"
                                    class="w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all bg-white">
                                <option value="">Seleccione una clasificación...</option>
                                @foreach($nomenclaturas as $nom)
                                    <option value="{{ $nom->id }}">{{ $nom->descripcion }} ({{ $nom->codigo }})</option>
                                @endforeach
                            </select>
                            @error('nomenclatura_id') <span class="text-red-500 text-xs mt-1"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="fecha_inicio" class="block text-sm font-semibold text-gray-700 mb-1">Fecha de Inicio</label>
                            <input type="date" wire:model="fecha_inicio" id="fecha_inicio"
                                    min="{{ $agendaAnio }}-01-01" max="{{ $agendaAnio }}-12-31"
                                   class="w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all" />
                            @error('fecha_inicio') <span class="text-red-500 text-xs mt-1"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="fecha_fin" class="block text-sm font-semibold text-gray-700 mb-1">Fecha de Culminación</label>
                            <input type="date" wire:model="fecha_fin" id="fecha_fin"
                                    min="{{ $agendaAnio }}-01-01" max="{{ $agendaAnio }}-12-31"
                                   class="w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all" />
                            @error('fecha_fin') <span class="text-red-500 text-xs mt-1"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Descripción y Detalles Adicionales</label>
                        
                        <div wire:ignore 
                            x-data="{
                                content: @entangle('descripcion'),
                                quill: null
                            }"
                            x-init="
                                quill = new Quill($refs.editor, {
                                    theme: 'snow',
                                    placeholder: 'Escribe los detalles, reglas o notas del evento aquí...',
                                    modules: {
                                        toolbar: [
                                            ['bold', 'italic', 'underline', 'strike'], // Formato de texto
                                            [{ 'list': 'ordered'}, { 'list': 'bullet' }], // Listas
                                            [{ 'align': [] }], // Alineación
                                            ['clean'] // Limpiar formato
                                        ]
                                    }
                                });

                                // 1. Escuchar cambios dentro del editor y actualizar Livewire
                                quill.on('text-change', function () {
                                    content = quill.root.innerHTML;
                                });

                                // 2. Escuchar cambios desde Livewire (ej. al abrir el modal de Editar o limpiar el form) y pintar el editor
                                $watch('content', (value) => {
                                    if (value !== quill.root.innerHTML) {
                                        quill.root.innerHTML = value || '';
                                    }
                                });
                            ">
                            
                            <div x-ref="editor" class="bg-white text-gray-700 transition-all"></div>
                        </div>
                        
                        @error('descripcion') <span class="text-red-500 text-xs mt-1"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror
                    </div>

                    <!-- Panel Inteligente para Control de Asistencia y Disciplinas -->
                    <div x-data="{ requiresAuth: @entangle('requiere_asistencia') }" 
                         class="border border-blue-100 rounded-xl transition-all duration-300" 
                         :class="requiresAuth ? 'bg-white shadow-sm ring-1 ring-blue-500' : 'bg-blue-50/50'">
                        
                        <!-- Toggle Principal -->
                        <div class="flex items-center gap-3 p-4">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="requiresAuth" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                            <div>
                                <span class="block text-sm font-bold text-gray-800">Requerir Asistencia por Disciplina</span>
                                <span class="block text-xs text-gray-500">Habilita el pase de lista y selecciona a las disciplinas participantes.</span>
                            </div>
                        </div>

                        <!-- Selector y Buscador de Disciplinas (Se muestra solo si el toggle está activo) -->
                        <div x-show="requiresAuth" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            style="display: none;">
                            
                            <div class="p-4 border-t border-blue-50 bg-white rounded-b-xl">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Disciplinas Autorizadas *</label>
                                
                                <div class="flex flex-col sm:flex-row gap-2 relative" x-data="{ openSearch: false }">
                                    
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                        </div>
                                        <input type="text" 
                                            wire:model.live.debounce.300ms="busquedaDisciplina" 
                                            @focus="openSearch = true" 
                                            @click.away="openSearch = false"
                                            class="pl-10 w-full rounded-lg border border-gray-300 py-2.5 px-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all" 
                                            placeholder="Buscar disciplina..." autocomplete="off" />
                                        
                                        <div x-show="openSearch && $wire.busquedaDisciplina !== null" 
                                            style="display: none"
                                            class="absolute z-20 w-full mt-1 bg-white rounded-lg shadow-xl border border-gray-100 max-h-48 overflow-y-auto">
                                            @if($this->disciplinasDisponibles->isEmpty())
                                                <div class="p-3 text-sm text-gray-500 text-center">No hay disciplinas disponibles o ya están todas agregadas.</div>
                                            @else
                                                <ul class="py-1">
                                                    @foreach($this->disciplinasDisponibles as $disciplina)
                                                        <li>
                                                            <button type="button" 
                                                                    wire:click="agregarDisciplina({{ $disciplina->id }})" 
                                                                    @click="openSearch = false"
                                                                    class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition-colors capitalize font-medium">
                                                                {{ $disciplina->nombre_disciplina }}
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-2">
                                        <button type="button" 
                                                wire:click="seleccionarTodasLasDisciplinas"
                                                class="flex-1 sm:flex-none bg-blue-50 border border-blue-200 hover:bg-blue-100 text-blue-700 font-semibold py-2.5 px-3 rounded-lg transition-colors flex items-center justify-center gap-1 shadow-sm whitespace-nowrap" title="Seleccionar todas las disciplinas">
                                            <i class='bx bx-check-double text-lg'></i> <span class="hidden sm:inline">Todas</span>
                                        </button>

                                        <button type="button" 
                                                wire:click="$dispatch('abrir-modal-disciplina')"
                                                class="flex-1 sm:flex-none bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 px-3 rounded-lg transition-colors flex items-center justify-center gap-1 shadow-sm whitespace-nowrap" title="Registrar nueva disciplina">
                                            <i class='bx bx-plus text-lg'></i> <span class="hidden sm:inline">Nueva</span>
                                        </button>
                                    </div>
                                </div>
                                @error('disciplinasSeleccionadas') <span class="text-red-500 text-xs mt-1 block"><i class='bx bx-error-circle'></i> {{ $message }}</span> @enderror

                                <div class="mt-5">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                                            Seleccionadas ({{ count($disciplinasSeleccionadas) }})
                                        </span>
                                        
                                        @if(count($disciplinasSeleccionadas) > 0)
                                            <button type="button" wire:click="removerTodasLasDisciplinas" class="text-xs text-red-500 hover:text-red-700 font-bold flex items-center gap-1 transition-colors focus:outline-none">
                                                <i class='bx bx-trash'></i> Vaciar lista
                                            </button>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        @forelse($this->disciplinasSeleccionadasDatos as $discSel)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-blue-100 text-blue-800 border border-blue-200 shadow-sm transition-all capitalize">
                                                {{ $discSel->nombre_disciplina }}
                                                <button type="button" wire:click="removerDisciplina({{ $discSel->id }})" class="hover:text-red-600 hover:bg-blue-200 rounded-full p-0.5 transition-colors focus:outline-none">
                                                    <i class='bx bx-x text-base leading-none'></i>
                                                </button>
                                            </span>
                                        @empty
                                            <span class="text-sm text-gray-400 italic mt-1 block">Aún no has seleccionado ninguna disciplina. Búscala arriba o selecciona "Todas".</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <span wire:loading.remove wire:target="save">Guardar Actividad</span>
                            <span wire:loading wire:target="save">
                                <i class='bx bx-loader-alt animate-spin'></i> Guardando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>