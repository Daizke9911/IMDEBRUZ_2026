<div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-gray-100 flex flex-col max-h-[90vh]">
                
                {{-- CABECERA Y STEPPER --}}
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 shrink-0">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" id="modal-title">Expediente del Entrenador</h3>
                            <p class="text-sm text-gray-500">Gestión de datos personales y perfil profesional.</p>
                        </div>
                        <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors">
                            <i class='bx bx-x text-3xl'></i>
                        </button>
                    </div>

                    {{-- Stepper Visual --}}
                    <div class="flex items-center justify-center relative px-12">
                        <div class="absolute left-1/4 right-1/4 top-1/2 transform -translate-y-1/2 h-1 bg-gray-200 z-0"></div>
                        <div class="absolute left-1/4 top-1/2 transform -translate-y-1/2 h-1 bg-teal-500 z-0 transition-all duration-300" style="width: {{ ($currentStep - 1) * 50 }}%"></div>
                        
                        <div class="flex justify-between w-full z-10 max-w-sm mx-auto">
                            @foreach(['Datos Personales', 'Perfil Profesional'] as $index => $label)
                                <div class="relative flex flex-col items-center bg-slate-50 px-2">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-300 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-gray-200 text-gray-500') }}">
                                        @if($currentStep > ($index + 1)) <i class='bx bx-check text-lg'></i> @else {{ $index + 1 }} @endif
                                    </div>
                                    <span class="text-[11px] font-bold mt-2 uppercase tracking-wider {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-500' }}">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- CUERPO DEL MODAL --}}
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-white">
                    
                    {{-- PASO 1: DATOS PERSONALES --}}
                    @if($currentStep == 1)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-circle mr-2 text-teal-600'></i>Datos Personales</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                {{-- FOTO DE PERFIL --}}
                                <div class="col-span-1 md:col-span-2 flex items-center space-x-6 bg-gray-50 p-4 rounded-lg border border-gray-100 mb-2">
                                    <div class="relative group shrink-0">
                                        <div class="h-20 w-20 rounded-full border-2 border-teal-500 p-0.5 object-cover overflow-hidden bg-white">
                                            @if ($foto_perfil_nueva) <img src="{{ $foto_perfil_nueva->temporaryUrl() }}" class="h-full w-full rounded-full object-cover">
                                            @elseif ($foto_perfil) <img src="{{ asset('storage/' . $foto_perfil) }}" class="h-full w-full rounded-full object-cover">
                                            @else <div class="h-full w-full flex items-center justify-center bg-gray-100"><i class='bx bx-user text-3xl text-gray-400'></i></div> @endif
                                        </div>
                                        <div wire:loading wire:target="foto_perfil_nueva" class="absolute inset-0 bg-white/60 flex items-center justify-center rounded-full">
                                            <i class='bx bx-loader-alt animate-spin text-teal-600 text-2xl'></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <label class="block">
                                            <span class="sr-only">Cambiar foto</span>
                                            <input type="file" wire:model="foto_perfil_nueva" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer" />
                                        </label>
                                        <x-input-error :messages="$errors->get('foto_perfil_nueva')" class="mt-2" />
                                    </div>
                                </div>

                                {{-- IDENTIDAD --}}
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Documento de Identidad *" />
                                    <div class="flex mt-1">
                                        <select wire:model="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 bg-gray-50"><option value="">Nac.</option>@foreach($nacionalidad_collection as $nac) <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad) }}</option> @endforeach</select>
                                        <x-text-input wire:model="cedula" type="text" class="rounded-l-none block w-full" />
                                    </div>
                                    <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                                </div>

                                <div><x-input-label value="Nombres *" /><x-text-input wire:model="nombre" type="text" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('nombre')" class="mt-2" /></div>
                                <div><x-input-label value="Apellidos *" /><x-text-input wire:model="apellido" type="text" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('apellido')" class="mt-2" /></div>
                                
                                <div><x-input-label value="Correo Electrónico" /><x-text-input wire:model="correo" type="email" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('correo')" class="mt-2" /></div>
                                <div><x-input-label value="Fecha de Nacimiento" /><x-text-input wire:model="fecha_nacimiento" type="date" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" /></div>
                                
                                <div><x-input-label value="Género" /><select wire:model="genero_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Seleccione...</option>@foreach($genero_collection as $gen) <option value="{{ $gen->id }}">{{ $gen->descripcion ?? $gen->nombre_genero }}</option> @endforeach</select></div>
                                
                                <div>
                                    <x-input-label value="Número de Teléfono" />
                                    <div class="flex mt-1">
                                        <select wire:model="prefijo_id" class="rounded-l-md border-gray-300 shadow-sm bg-gray-50"><option value="">Op.</option>@foreach($prefijo_collection as $pre) <option value="{{ $pre->id }}">{{ $pre->codigo_operadora }}</option> @endforeach</select>
                                        <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full" />
                                    </div>
                                </div>
                                
                                {{-- COMUNIDAD CON BUSCADOR --}}
                                <div class="col-span-1">
                                    <div class="flex justify-between items-center mb-1">
                                        <x-input-label value="Comunidad o Sector" class="mb-0" />
                                        <button type="button" wire:click="abrirModalComunidad" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Añadir
                                        </button>
                                    </div>
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchComunidad" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar comunidad..." />
                                        </div>
                                        <select wire:model="comunidad_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">Seleccione una comunidad...</option>
                                            @foreach($this->comunidades as $comunidad)
                                                <option value="{{ $comunidad->id }}">{{ $comunidad->comunidad }} - {{ $comunidad->parroquia->parroquia }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('comunidad_id')" class="mt-2" />
                                </div>

                                {{-- DIRECCIÓN --}}
                                <div class="col-span-1">
                                    <x-input-label for="direccion" value="Dirección Específica" />
                                    <x-text-input wire:model="direccion" id="direccion" type="text" class="block mt-1 w-full h-[88px] pt-2 align-top" placeholder="Ej: Casa Nro 4..." />
                                    <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 2: DATOS PROFESIONALES (ENTRENADOR) --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-medal mr-2 text-teal-600'></i>Perfil Profesional</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Disciplina Deportiva Principal *" />
                                    <select wire:model="disciplina_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                                        <option value="">Seleccione...</option>
                                        @foreach($disciplina_collection as $disc) 
                                            <option value="{{ $disc->id }}">{{ strtoupper($disc->nombre_disciplina) }}</option> 
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label value="Años de Experiencia" />
                                    <div class="relative">
                                        <x-text-input wire:model="experiencia_anios" type="number" min="0" max="50" class="block mt-1 w-full pr-12" />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">Años</div>
                                    </div>
                                    <x-input-error :messages="$errors->get('experiencia_anios')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label value="Fecha de Ingreso a IMDEBRUZ" />
                                    <x-text-input wire:model="fecha_ingreso_entrenador" type="date" class="block mt-1 w-full" />
                                    <x-input-error :messages="$errors->get('fecha_ingreso_entrenador')" class="mt-2" />
                                </div>

                                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <x-input-label value="Certificaciones, Títulos o Cursos" class="mb-1" />
                                    <p class="text-xs text-gray-500 mb-2">Liste los avales técnicos o académicos que posee el entrenador (separados por coma o renglón).</p>
                                    <textarea wire:model="certificaciones" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-white"></textarea>
                                    <x-input-error :messages="$errors->get('certificaciones')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- FOOTER / BOTONERA --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between shrink-0">
                    <div>
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium transition flex items-center">
                                <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                            </button>
                        @else
                            <button type="button" wire:click="$set('abierto', false)" class="text-gray-500 hover:text-gray-800 px-4 py-2 font-medium transition">
                                Cancelar
                            </button>
                        @endif
                    </div>

                    <div class="flex space-x-3">
                        @if($currentStep < $totalSteps)
                            <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                                Siguiente <i class='bx bx-chevron-right ml-1 text-lg'></i>
                            </button>
                        @endif

                        {{-- El botón Guardar siempre visible (Mejor UX para ediciones rápidas) --}}
                        <button type="button" wire:click="actualizar" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="actualizar, foto_perfil_nueva">
                            <span wire:loading.remove wire:target="actualizar"><i class='bx bx-save mr-2'></i> Guardar Cambios</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    {{-- MODAL SOBRE MODAL: CREAR COMUNIDAD RÁPIDA --}}
    <div x-data="{ open: @entangle('modalComunidad') }" x-show="open" class="relative z-[60]" aria-labelledby="modal-title-comunidad" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-100">
                    
                    <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center"><i class='bx bx-buildings mr-2 text-teal-600'></i> Registrar Comunidad Rápida</h3>
                        <button type="button" wire:click="$set('modalComunidad', false)" class="text-gray-400 hover:text-red-500"><i class='bx bx-x text-2xl'></i></button>
                    </div>
                    
                    <div class="px-6 py-6 overflow-y-auto max-h-[70vh]">
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <x-input-label value="1. Seleccione la Parroquia *" />
                                <button type="button" wire:click="$toggle('mostrarFormParroquia')" class="text-xs text-blue-600 hover:underline font-bold">¿La parroquia no existe? Créala aquí</button>
                            </div>
                            
                            <div x-data="{ showParroquia: @entangle('mostrarFormParroquia') }">
                                <div x-show="showParroquia" x-collapse>
                                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-4 shadow-inner">
                                        <h4 class="text-xs font-bold text-blue-800 uppercase mb-3"><i class='bx bx-map-alt mr-1'></i> Nueva Parroquia</h4>
                                        <div class="grid grid-cols-1 gap-4">
                                            <div>
                                                <x-text-input wire:model="nueva_parroquia_nombre" type="text" class="block w-full text-sm" placeholder="Nombre de la Parroquia *" />
                                                <x-input-error :messages="$errors->get('nueva_parroquia_nombre')" class="mt-1 text-xs" />
                                            </div>
                                            <div><textarea wire:model="nueva_parroquia_descripcion" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" placeholder="Descripción"></textarea></div>
                                            <div class="flex justify-end"><button type="button" wire:click="guardarParroquiaRapida" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm font-bold shadow-sm" wire:loading.attr="disabled">Guardar Parroquia</button></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <select wire:model="nueva_parroquia_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                                <option value="">Seleccione una parroquia...</option>
                                @foreach($parroquias_collection as $parroquia)
                                    <option value="{{ $parroquia->id }}">{{ $parroquia->parroquia }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('nueva_parroquia_id')" class="mt-2" />
                        </div>

                        <div class="space-y-4 pt-4 border-t border-gray-100">
                            <x-input-label value="2. Datos de la Comunidad" class="text-sm font-bold text-gray-700 uppercase" />
                            <div><x-text-input wire:model="nueva_comunidad_nombre" type="text" class="block w-full" placeholder="Nombre de la Comunidad *" /><x-input-error :messages="$errors->get('nueva_comunidad_nombre')" class="mt-2" /></div>
                            <div><textarea wire:model="nueva_comunidad_descripcion" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="Descripción (Opcional)"></textarea></div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('modalComunidad', false)" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium text-sm">Cancelar</button>
                        <button type="button" wire:click="guardarComunidadRapida" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm text-sm" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="guardarComunidadRapida"><i class='bx bx-check mr-1'></i> Registrar</span>
                            <span wire:loading wire:target="guardarComunidadRapida">Guardando...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>