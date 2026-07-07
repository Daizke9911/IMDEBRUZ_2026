<div class="max-w-4xl mx-auto">
    
    <!-- HEADER -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registro de Éxito Deportivo</h2>
            <p class="text-sm text-gray-500 mt-1">Registra logros individuales, de equipo o condecoraciones institucionales.</p>
        </div>
        <button 
            x-data 
            @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <!-- STEPPER DE PROGRESO (3 PASOS) -->
    @if($mostrarFormulario)
        <div class="mb-10 relative bg-white rounded-xl w-full px-4 pt-4 pb-10 border border-gray-100 shadow-sm">
            <div class="max-w-2xl mx-auto relative">
                <div class="absolute left-0 top-5 w-full h-1 bg-gray-200 z-0 rounded"></div>
                <div class="absolute left-0 top-5 h-1 bg-teal-500 z-0 transition-all duration-500 rounded" style="width: {{ ($currentStep - 1) * 50 }}%"></div>
                
                <div class="flex justify-between relative z-10">
                    @foreach(['Protagonistas', 'Contexto Deportivo', 'Detalles del Éxito'] as $index => $label)
                        <div class="flex flex-col items-center relative">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-white border-2 border-gray-200 text-gray-400') }}">
                                @if($currentStep > ($index + 1))
                                    <i class='bx bx-check text-xl'></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="text-[10px] font-bold mt-2 uppercase tracking-wider absolute top-12 whitespace-nowrap {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-400' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="guardar" class="space-y-6">
        
        @if($mostrarFormulario)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 sm:p-8">
                    
                    {{-- PASO 1: PROTAGONISTAS Y NATURALEZA --}}
                    @if($currentStep == 1)
                        <div x-data x-transition.opacity>
                            <h3 class="text-lg font-bold text-gray-800 mb-5 border-b pb-2"><i class='bx bx-group mr-2 text-teal-600'></i>1. Naturaleza y Protagonistas</h3>
                            
                            <!-- TIPO DE LOGRO -->
                            <div class="mb-6 flex gap-4">
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" wire:model.live="tipo_logro" value="individual" class="peer sr-only">
                                    <div class="p-4 rounded-lg border-2 transition-all {{ $tipo_logro == 'individual' ? 'border-teal-500 bg-teal-50/50' : 'border-gray-200 hover:border-teal-200 bg-white' }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $tipo_logro == 'individual' ? 'bg-teal-100 text-teal-600' : 'bg-gray-100 text-gray-400' }}"><i class='bx bx-user text-xl'></i></div>
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-sm">Logro Individual</h4>
                                                <p class="text-[11px] text-gray-500">Un solo atleta protagonista.</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex-1 relative cursor-pointer group">
                                    <input type="radio" wire:model.live="tipo_logro" value="club" class="peer sr-only">
                                    <div class="p-4 rounded-lg border-2 transition-all {{ $tipo_logro == 'club' ? 'border-indigo-500 bg-indigo-50/50' : 'border-gray-200 hover:border-indigo-200 bg-white' }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $tipo_logro == 'club' ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-400' }}"><i class='bx bx-shield-quarter text-xl'></i></div>
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-sm">Logro de Club / Grupal</h4>
                                                <p class="text-[11px] text-gray-500">Equipos o premios institucionales.</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <!-- FORMULARIO INDIVIDUAL -->
                            @if($tipo_logro === 'individual')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in-up">
                                    <!-- Atleta -->
                                    <div class="col-span-1 md:col-span-2">
                                        <div class="flex justify-between items-center mb-1">
                                            <x-input-label value="Atleta Protagonista *" class="mb-0" />
                                            <!-- Botón para modal de creación rápida -->
                                            <button type="button" wire:click="$dispatch('abrir-modal-atleta')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center shadow-sm">
                                                <i class='bx bx-plus mr-1'></i> Nuevo Atleta
                                            </button>
                                        </div>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                                <input wire:model.live.debounce.300ms="searchAtleta" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar atleta..." />
                                            </div>
                                            <select wire:model.live="atleta_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                                <option value="">Seleccione un atleta...</option>
                                                @foreach($this->atletasFiltrados as $atleta) 
                                                    <option value="{{ $atleta->id }}">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }} (V-{{ $atleta->persona->cedula }})</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-input-error :messages="$errors->get('atleta_id')" class="mt-1" />
                                    </div>
                                    
                                    <!-- Entrenador -->
                                    <div class="col-span-1 md:col-span-2 relative">
                                        <div class="flex justify-between items-center mb-1">
                                            <x-input-label value="Entrenador a Cargo (Opcional)" class="mb-0" />
                                            <span class="text-[10px] text-gray-500">Entrenadores vinculados al atleta</span>
                                        </div>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden {{ empty($atleta_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                            <select wire:model="entrenador_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($atleta_id))>
                                                <option value="">{{ empty($atleta_id) ? 'Seleccione un atleta primero...' : 'Seleccione el entrenador...' }}</option>
                                                @foreach($this->entrenadoresFiltrados as $entrenador) 
                                                    <option value="{{ $entrenador->id }}">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <div wire:loading wire:target="atleta_id" class="absolute right-4 top-9 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                        <x-input-error :messages="$errors->get('entrenador_id')" class="mt-1" />
                                    </div>
                                </div>
                            @endif

                            <!-- FORMULARIO CLUB / GRUPAL -->
                            @if($tipo_logro === 'club')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in-up">
                                    <!-- Club -->
                                    <div class="col-span-1 md:col-span-2">
                                        <x-input-label value="Escuela o Club Protagonista *" class="mb-1" />
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden">
                                            <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                                <i class='bx bx-search text-gray-400 text-lg'></i>
                                                <input wire:model.live.debounce.300ms="searchClub" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar escuela/club..." />
                                            </div>
                                            <select wire:model.live="escuela_club_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                                <option value="">Seleccione la organización...</option>
                                                @foreach($this->clubesFiltrados as $club) 
                                                    <option value="{{ $club->id }}">{{ $club->nombre_escuela }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-input-error :messages="$errors->get('escuela_club_id')" class="mt-1" />
                                    </div>

                                    <!-- Entrenador del Club -->
                                    <div class="col-span-1 relative">
                                        <x-input-label value="Entrenador a Cargo *" class="mb-1" />
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden {{ empty($escuela_club_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                            <select wire:model="entrenador_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($escuela_club_id))>
                                                <option value="">Seleccione entrenador...</option>
                                                @foreach($this->entrenadoresFiltrados as $entrenador) 
                                                    <option value="{{ $entrenador->id }}">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <div wire:loading wire:target="escuela_club_id" class="absolute right-4 top-9 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                        <x-input-error :messages="$errors->get('entrenador_id')" class="mt-1" />
                                    </div>

                                    <!-- Disciplina Opcional -->
                                    <div class="col-span-1 relative">
                                        <div class="flex justify-between items-center mb-1">
                                            <x-input-label value="Disciplina Específica" class="mb-0" />
                                        </div>
                                        <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden {{ empty($escuela_club_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                            <select wire:model.live="disciplina_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($escuela_club_id))>
                                                <option value="">Omitir (Todas las disciplinas)</option>
                                                @foreach($this->disciplinasClub as $disciplina) 
                                                    <option value="{{ $disciplina->id }}">{{ $disciplina->nombre_disciplina }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Plantilla de Atletas (Checkboxes) -->
                                    <div class="col-span-1 md:col-span-2 border border-indigo-100 rounded-xl bg-indigo-50/30 p-5 mt-2 {{ empty($escuela_club_id) ? 'hidden' : '' }}">
                                        
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 pb-3 border-b border-indigo-100 gap-3">
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-sm">Selección de Plantilla (Opcional)</h4>
                                                <p class="text-[11px] text-gray-500">Atletas que contribuyeron y recibirán puntos.</p>
                                            </div>
                                            
                                            <div class="flex flex-col items-start sm:items-end gap-2">
                                                <label class="flex items-center gap-2 cursor-pointer group">
                                                    <input type="checkbox" wire:model.live="logro_institucional" class="rounded text-indigo-600 focus:ring-indigo-500 w-4 h-4 shadow-sm border-gray-300">
                                                    <span class="text-xs font-bold text-indigo-700 group-hover:text-indigo-800">Premio Institucional (Sin atletas)</span>
                                                </label>
                                                
                                                @if(!$logro_institucional)
                                                    <label class="flex items-center gap-2 cursor-pointer group">
                                                        <input type="checkbox" wire:model.live="seleccionarTodos" class="rounded text-teal-600 focus:ring-teal-500 w-4 h-4 shadow-sm border-gray-300">
                                                        <span class="text-xs font-bold text-slate-600 group-hover:text-slate-800">Seleccionar Todos</span>
                                                    </label>
                                                @endif
                                            </div>
                                        </div>

                                        @if(!$logro_institucional)
                                            <div class="max-h-56 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 pr-2">
                                                @forelse($this->atletasClubFiltrados as $atleta)
                                                    <label class="flex items-center gap-3 p-2.5 bg-white border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/50 transition-colors shadow-sm">
                                                        <input type="checkbox" wire:model="atletas_seleccionados" value="{{ $atleta->id }}" class="rounded text-indigo-600 focus:ring-indigo-500 w-4 h-4 shadow-sm border-gray-300 mt-0.5">
                                                        <div class="flex flex-col min-w-0">
                                                            <span class="text-xs font-bold text-slate-700 leading-tight truncate">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                                                            <span class="text-[10px] text-gray-500">V-{{ $atleta->persona->cedula }}</span>
                                                        </div>
                                                    </label>
                                                @empty
                                                    <div class="col-span-full py-6 text-center text-sm text-gray-400 bg-white rounded-lg border border-dashed border-gray-200">
                                                        <i class='bx bx-info-circle text-lg mb-1 block'></i> No hay atletas inscritos bajo estos filtros.
                                                    </div>
                                                @endforelse
                                            </div>
                                            <x-input-error :messages="$errors->get('atletas_seleccionados')" class="mt-2" />
                                        @else
                                            <div class="py-6 text-center text-sm text-indigo-600 bg-white/50 rounded-lg border border-dashed border-indigo-200 font-medium flex items-center justify-center">
                                                <i class='bx bx-buildings text-xl mr-2'></i> Este logro se asignará únicamente al historial del Club.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                        </div>
                    @endif

                    {{-- PASO 2: CONTEXTO DEPORTIVO --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <h3 class="text-lg font-bold text-gray-800 mb-5 border-b pb-2"><i class='bx bx-calendar-event mr-2 text-teal-600'></i>2. Contexto Deportivo</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- AGENDA ANUAL -->
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Agenda Anual Institucional (Opcional)" class="mb-1" />
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchAgenda" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar por año..." />
                                        </div>
                                        <select wire:model.live="agenda_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">El éxito no pertenece a una agenda...</option>
                                            @foreach($this->agendasFiltradas as $agenda) 
                                                <option value="{{ $agenda->id }}">Agenda Año {{ $agenda->anio }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- ACTIVIDAD -->
                                <div class="col-span-1 md:col-span-2 relative">
                                    <x-input-label value="Actividad / Evento Específico (Opcional)" class="mb-1" />
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm overflow-hidden {{ empty($agenda_id) ? 'opacity-60 bg-gray-100' : '' }}">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchActividad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar evento..." @disabled(empty($agenda_id)) />
                                        </div>
                                        <select wire:model.live="actividad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5" @disabled(empty($agenda_id))>
                                            <option value="">{{ empty($agenda_id) ? 'Seleccione una agenda primero...' : 'Seleccione el evento...' }}</option>
                                            @foreach($this->actividadesFiltradas as $actividad) 
                                                <option value="{{ $actividad->id }}">{{ $actividad->titulo }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <div wire:loading wire:target="agenda_id" class="absolute right-4 top-10 text-teal-600"><i class='bx bx-loader-alt animate-spin text-xl'></i></div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 3: DETALLES DEL ÉXITO --}}
                    @if($currentStep == 3)
                        <div x-data x-transition.opacity>
                            <h3 class="text-lg font-bold text-gray-800 mb-5 border-b pb-2"><i class='bx bx-medal mr-2 text-teal-600'></i>3. Detalles del Éxito</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Título Específico del Logro *" />
                                    <x-text-input wire:model="titulo" type="text" class="block mt-1 w-full text-sm" placeholder="Ej: 1er Lugar - Campeonato Municipal..." />
                                    <x-input-error :messages="$errors->get('titulo')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label value="Nivel Competitivo *" />
                                    <select wire:model="nivel_logro_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm bg-white">
                                        <option value="">Seleccione...</option>
                                        @foreach($niveles as $nivel) <option value="{{ $nivel->id }}">{{ $nivel->nombre }}</option> @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('nivel_logro_id')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label value="Posición / Clasificación *" />
                                    <select wire:model="posicion_logro_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm bg-white">
                                        <option value="">Seleccione...</option>
                                        @foreach($posiciones as $posicion) <option value="{{ $posicion->id }}">{{ $posicion->nombre }}</option> @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('posicion_logro_id')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label value="Fecha de Obtención *" />
                                    <div class="relative">
                                        <x-text-input wire:model="fecha_obtencion" type="date" class="block mt-1 w-full text-sm" />
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-1">Se autocompleta si en el paso anterior seleccionaste un evento.</p>
                                    <x-input-error :messages="$errors->get('fecha_obtencion')" class="mt-1" />
                                </div>

                                <div class="col-span-1 md:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                    <x-input-label value="Descripción y Notas (Opcional)" class="mb-1" />
                                    <textarea wire:model="descripcion" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 text-sm bg-white" placeholder="Contexto, marcas de tiempo, o detalles relevantes..."></textarea>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- BOTONERA INFERIOR --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <div>
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg font-bold text-sm transition flex items-center shadow-sm">
                                <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                            </button>
                        @endif
                    </div>

                    <div class="flex space-x-3">
                        @if($currentStep < $totalSteps)
                            <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded-lg font-bold text-sm transition flex items-center shadow-sm">
                                Siguiente <i class='bx bx-chevron-right ml-1 text-lg'></i>
                            </button>
                        @endif
                        
                        @if($currentStep == $totalSteps)
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar">
                                <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2'></i> Confirmar Registro</span>
                                <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </form>

    <livewire:components.modals.create-atletas />
</div>