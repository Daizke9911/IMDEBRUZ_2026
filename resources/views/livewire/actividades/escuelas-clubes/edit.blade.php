<div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-slate-100 flex flex-col max-h-[90vh]">
                
                {{-- CABECERA Y STEPPER --}}
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 shrink-0">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800" id="modal-title">Editar Institución o Club</h3>
                            <p class="text-sm text-slate-500">Actualiza la información deportiva y administrativa.</p>
                        </div>
                        <button wire:click="$set('abierto', false)" class="text-slate-400 hover:text-red-500 transition-colors">
                            <i class='bx bx-x text-3xl'></i>
                        </button>
                    </div>

                    {{-- Stepper Visual --}}
                    <div class="flex items-center justify-between relative max-w-2xl mx-auto px-4">
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-slate-200 z-0"></div>
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-teal-500 z-0 transition-all duration-300" style="width: {{ ($currentStep - 1) * 50 }}%"></div>
                        
                        @foreach(['Identificación', 'Ubicación', 'Perfil Deportivo'] as $index => $label)
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-300 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-slate-200 text-slate-500') }}">
                                    @if($currentStep > ($index + 1)) <i class='bx bx-check text-lg'></i> @else {{ $index + 1 }} @endif
                                </div>
                                <span class="text-[10px] font-medium mt-1 hidden sm:block {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-slate-500' }}">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- CUERPO DEL MODAL (Scrolleable) --}}
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-white" x-data="{ tipoOrg: @entangle('tipo') }">
                    
                    {{-- PASO 1: IDENTIFICACIÓN --}}
                    @if($currentStep == 1)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-id-card mr-2 text-teal-600'></i>1. Clasificación e Identificación</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                <div class="col-span-1 md:col-span-2 flex items-center space-x-6 bg-slate-50 p-4 rounded-lg border border-slate-100">
                                    <div class="relative group shrink-0">
                                        <div class="h-20 w-20 rounded-full border-2 border-teal-500 p-0.5 object-cover overflow-hidden bg-white">
                                            @if ($logo_url_nuevo) <img src="{{ $logo_url_nuevo->temporaryUrl() }}" class="h-full w-full rounded-full object-cover">
                                            @elseif ($logo_url) <img src="{{ asset('storage/' . $logo_url) }}" class="h-full w-full rounded-full object-cover">
                                            @else <div class="h-full w-full flex items-center justify-center bg-slate-100"><i class='bx bx-buildings text-3xl text-slate-400'></i></div> @endif
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Cambiar Logo / Escudo</label>
                                        <input type="file" wire:model="logo_url_nuevo" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer" />
                                        @error('logo_url_nuevo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Tipo de Organización *</label>
                                    <select wire:model.live="tipo" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                        <option value="club">Club Deportivo</option>
                                        <option value="escuela_deportiva">Escuela de Iniciación</option>
                                        <option value="institucion_educativa">Institución Educativa (Colegio/Liceo)</option>
                                        <option value="empresa">Empresa / Corporación</option>
                                        <option value="organizacion_comunal">Organización Comunal</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                    @error('tipo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Sector *</label>
                                    <select wire:model="sector" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                        <option value="publico">Público (Dependencia del Estado)</option>
                                        <option value="privado">Privado</option>
                                        <option value="mixto">Mixto / Subvencionado</option>
                                    </select>
                                    @error('sector') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <label class="block text-sm font-medium text-slate-700">Nombre Oficial *</label>
                                    <input type="text" wire:model="nombre_escuela" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                    @error('nombre_escuela') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">
                                        <span x-text="tipoOrg === 'institucion_educativa' ? 'Código DEA' : 'RIF'"></span>
                                    </label>
                                    <input type="text" wire:model="identificador_legal" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Fecha de Fundación</label>
                                    <input type="date" wire:model="fecha_fundacion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <label class="block text-sm font-medium text-slate-700">Descripción / Reseña</label>
                                    <textarea wire:model="descripcion" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm"></textarea>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 2: UBICACIÓN Y CONTACTO (MODIFICADO) --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-map-pin mr-2 text-teal-600'></i>2. Instalación y Contacto</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                <div class="col-span-1 md:col-span-2">
                                    <div class="flex justify-between items-center mb-1">
                                        <label class="block text-sm font-medium text-slate-700">Instalación Deportiva Base</label>
                                        <button type="button" wire:click="abrirModalInstalacion" class="text-[11px] bg-sky-50 text-sky-700 hover:bg-sky-100 px-2 py-0.5 rounded border border-sky-200 font-bold transition flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Nueva Instalación
                                        </button>
                                    </div>
                                    <div class="border border-slate-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                                            <i class='bx bx-search text-slate-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchInstalacion" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Buscar instalación deportiva..." />
                                        </div>
                                        <select wire:model="instalacion_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">Seleccione la instalación...</option>
                                            @foreach($this->instalaciones as $inst)
                                                <option value="{{ $inst->id }}">{{ $inst->nombre_instalacion }} ({{ $inst->comunidad->comunidad ?? 'Sin Comunidad' }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('instalacion_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    <p class="text-[10px] text-slate-500 mt-1">Vincular una instalación asignará automáticamente la Comunidad y Parroquia a la organización.</p>
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Dirección / Oficina Administrativa</label>
                                    <input type="text" wire:model="direccion" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Teléfono Institucional</label>
                                    <input type="text" wire:model="telefono_contacto" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Correo Electrónico</label>
                                    <input type="email" wire:model="correo_contacto" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 3: PERFIL DEPORTIVO --}}
                    @if($currentStep == 3)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-football mr-2 text-teal-600'></i>3. Perfil Deportivo y Técnico</h4>
                            <div class="grid grid-cols-1 gap-5">
                                
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                                    <label class="block text-sm font-bold text-slate-800 mb-3 uppercase tracking-wider">Disciplinas Impartidas</label>
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                        @foreach($disciplinas_collection as $disc) 
                                            <label class="inline-flex items-center cursor-pointer hover:bg-white p-2 rounded-md transition-colors border border-transparent hover:border-slate-200 shadow-sm">
                                                <input type="checkbox" wire:model="disciplinas_club" value="{{ $disc->id }}" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 w-5 h-5">
                                                <span class="ml-3 text-sm text-slate-700 font-medium">{{ strtoupper($disc->nombre_disciplina) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('disciplinas_club') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                                </div>

                                <div class="p-4 rounded-lg border border-sky-100 bg-sky-50">
                                    <label class="block text-sm font-bold text-sky-800 mb-1">Director General / Encargado</label>
                                    <select wire:model="encargado_id" class="block w-full md:w-1/2 rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm bg-white">
                                        <option value="">Sin asignar / No registrado</option>
                                        @foreach($entrenadores_collection as $entrenador)
                                            <option value="{{ $entrenador->id }}">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-3 mt-2">
                                        <label class="block text-sm font-bold text-slate-800 uppercase tracking-wider">Cuerpo Técnico</label>
                                        <button type="button" wire:click="addEntrenador" class="text-xs bg-teal-100 text-teal-700 px-3 py-1.5 rounded-lg hover:bg-teal-200 font-bold transition flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Añadir
                                        </button>
                                    </div>
                                    @foreach($entrenadores_club as $index => $entrenadorItem)
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm">
                                            <div class="flex-1">
                                                <label class="block text-xs text-slate-500 mb-1">Entrenador</label>
                                                <select wire:model="entrenadores_club.{{ $index }}.entrenador_id" class="w-full rounded-md border-slate-300 text-sm focus:border-teal-500">
                                                    <option value="">Seleccione entrenador...</option>
                                                    @foreach($entrenadores_collection as $ent) 
                                                        <option value="{{ $ent->id }}">{{ $ent->persona->nombre }} {{ $ent->persona->apellido }} ({{ $ent->disciplina->nombre_disciplina ?? 'Multi' }})</option> 
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="sm:w-1/3">
                                                <label class="block text-xs text-slate-500 mb-1">Cargo / Rol</label>
                                                <input type="text" wire:model="entrenadores_club.{{ $index }}.rol" placeholder="Ej: Asistente" class="w-full rounded-md border-slate-300 text-sm focus:border-teal-500" />
                                            </div>
                                            <div class="sm:pt-5 flex justify-end">
                                                <button type="button" wire:click="removeEntrenador({{ $index }})" class="text-red-400 hover:text-red-600 transition-colors p-2" title="Remover">
                                                    <i class='bx bx-trash text-xl'></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    @endif

                </div>

                {{-- FOOTER / BOTONERA --}}
                <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex items-center justify-between shrink-0">
                    <div>
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep" class="text-slate-600 bg-white border border-slate-300 hover:bg-slate-100 px-4 py-2 rounded-lg font-medium transition flex items-center">
                                <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                            </button>
                        @else
                            <button type="button" wire:click="$set('abierto', false)" class="text-slate-500 hover:text-slate-800 px-4 py-2 font-medium transition">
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

                        <button type="button" wire:click="actualizar" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="actualizar, logo_url_nuevo">
                            <span wire:loading.remove wire:target="actualizar"><i class='bx bx-save mr-2'></i> Guardar Cambios</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL DE CREACIÓN RÁPIDA DE INSTALACIÓN (Sobrepuesto z-[60]) --}}
    <div x-data="{ open: @entangle('modalInstalacion') }" x-show="open" class="relative z-[60]" aria-labelledby="modal-title-instalacion" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" x-transition class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-sky-100">
                    
                    <div class="bg-sky-50 px-6 py-4 border-b border-sky-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-sky-900 flex items-center"><i class='bx bx-map-pin mr-2 text-sky-600'></i> Registrar Instalación Rápida</h3>
                        <button wire:click="$set('modalInstalacion', false)" class="text-sky-400 hover:text-red-500"><i class='bx bx-x text-2xl'></i></button>
                    </div>
                    
                    <div class="px-6 py-6 overflow-y-auto max-h-[70vh]">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-slate-700">Nombre de la Instalación *</label>
                                <input type="text" wire:model="nueva_instalacion_nombre" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Ej: Cancha Múltiple La Paz" />
                                @error('nueva_instalacion_nombre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700">Comunidad Perteneciente *</label>
                                <select wire:model="nueva_instalacion_comunidad_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm">
                                    <option value="">Seleccione una comunidad...</option>
                                    @foreach($comunidades_collection as $com)
                                        <option value="{{ $com->id }}">{{ $com->comunidad }}</option>
                                    @endforeach
                                </select>
                                @error('nueva_instalacion_comunidad_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700">Dirección Específica</label>
                                <input type="text" wire:model="nueva_instalacion_direccion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Opcional..." />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700">Descripción / Detalles</label>
                                <textarea wire:model="nueva_instalacion_descripcion" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 sm:text-sm" placeholder="Condiciones, tipo de suelo, etc..."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end space-x-3">
                        <button type="button" wire:click="$set('modalInstalacion', false)" class="bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-lg font-medium transition text-sm">
                            Cancelar
                        </button>
                        <button type="button" wire:click="guardarInstalacionRapida" class="bg-sky-600 hover:bg-sky-700 text-white px-5 py-2 rounded-lg font-bold shadow-sm transition text-sm" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="guardarInstalacionRapida"><i class='bx bx-check mr-1'></i> Crear Instalación</span>
                            <span wire:loading wire:target="guardarInstalacionRapida"><i class='bx bx-loader-alt animate-spin mr-1'></i> Guardando...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>