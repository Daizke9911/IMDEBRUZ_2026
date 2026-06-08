<div class="max-w-5xl mx-auto">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Institución o Club</h2>
            <p class="text-sm text-gray-500 mt-1">Sigue los pasos para dar de alta a una nueva organización deportiva o educativa.</p>
        </div>
        <button 
            x-data 
            @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    {{-- STEPPER DE PROGRESO --}}
    <div class="mb-8">
        <div class="flex items-center justify-between relative max-w-3xl mx-auto">
            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 z-0"></div>
            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-teal-500 z-0 transition-all duration-500" style="width: {{ ($currentStep - 1) * 50 }}%"></div>
            
            @foreach(['Identificación', 'Ubicación y Contacto', 'Perfil Deportivo'] as $index => $label)
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-500 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-gray-200 text-gray-500') }}">
                        @if($currentStep > ($index + 1))
                            <i class='bx bx-check text-xl'></i>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    <span class="text-xs font-medium mt-2 hidden sm:block {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-500' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- CONTENEDOR DEL FORMULARIO --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 sm:p-8">
            
            {{-- PASO 1: IDENTIFICACIÓN --}}
            @if($currentStep == 1)
                <div x-data x-transition.opacity>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-id-card mr-2 text-teal-600'></i>1. Clasificación e Identificación</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1 md:col-span-2 flex items-center space-x-6 bg-slate-50 p-4 rounded-lg border border-slate-100">
                            <div class="shrink-0 h-20 w-20 bg-white rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
                                @if ($logo_url) <img src="{{ $logo_url->temporaryUrl() }}" class="h-full w-full object-cover">
                                @else <i class='bx bx-buildings text-3xl text-slate-400'></i> @endif
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Logo o Escudo Institucional</label>
                                <input type="file" wire:model="logo_url" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer" />
                                <x-input-error :messages="$errors->get('logo_url')" class="mt-1" />
                            </div>
                        </div>

                        <div class="col-span-1">
                            <x-input-label for="tipo_organizacion_id" value="Tipo de Organización *" />
                            <div class="mt-2 relative">
                                <select wire:model="tipo_organizacion_id" id="tipo_organizacion_id" class="block w-full rounded-lg border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-slate-700 shadow-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-colors">
                                    <option value="">Seleccione el tipo...</option>
                                    @foreach($tipos_organizacion_collection as $tipoOrg)
                                        <option value="{{ $tipoOrg->id }}">{{ $tipoOrg->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('tipo_organizacion_id')" class="mt-2" />
                        </div>

                        <div class="col-span-1">
                            <x-input-label for="naturaleza_juridica_id" value="Naturaleza Jurídica / Sector *" />
                            <div class="mt-2 relative">
                                <select wire:model="naturaleza_juridica_id" id="naturaleza_juridica_id" class="block w-full rounded-lg border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-slate-700 shadow-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-colors">
                                    <option value="">Seleccione el sector legal...</option>
                                    @foreach($naturalezas_juridicas_collection as $naturaleza)
                                        <option value="{{ $naturaleza->id }}">{{ $naturaleza->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('naturaleza_juridica_id')" class="mt-2" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700">Nombre Oficial de la Organización *</label>
                            <input type="text" wire:model="nombre_escuela" placeholder="Ej: Escuela de Béisbol Los Tigres" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('nombre_escuela')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">
                                Identificador Legal (RIF / Código DEA) - Opcional
                            </label>
                            <input type="text" wire:model="identificador_legal" placeholder="Ej: J-12345678-9" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('identificador_legal')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Fecha de Fundación</label>
                            <input type="date" wire:model="fecha_fundacion" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('fecha_fundacion')" class="mt-1" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="checkbox" wire:model="club_legal" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 w-5 h-5">
                                <span class="text-sm font-medium text-slate-700">¿Posee personalidad jurídica legalmente constituida?</span>
                            </label>
                            <p class="text-xs text-slate-500 mt-1">Marcar si el club o institución está registrado legalmente (RIF, acta constitutiva, etc.)</p>
                            <x-input-error :messages="$errors->get('club_legal')" class="mt-1" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700">Descripción / Reseña (Opcional)</label>
                            <textarea wire:model="descripcion" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm" placeholder="Breve reseña..."></textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
                        </div>
                    </div>
                </div>
            @endif

            {{-- PASO 2: UBICACIÓN Y CONTACTO (MODIFICADO PARA INSTALACIONES) --}}
            @if($currentStep == 2)
                <div x-data x-transition.opacity>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-map-pin mr-2 text-teal-600'></i>2. Instalación y Contacto</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1 md:col-span-2">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-slate-700">Instalación Deportiva Base</label>
                                <button type="button" x-data @click="$dispatch('abrir-modal-instalacion')" class="text-[11px] bg-sky-50 text-sky-700 hover:bg-sky-100 px-2 py-0.5 rounded border border-sky-200 font-bold transition flex items-center">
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
                            <x-input-error :messages="$errors->get('instalacion_id')" class="mt-1" />
                            <p class="text-[10px] text-slate-500 mt-1">Vincular una instalación asignará automáticamente la Comunidad y Parroquia a la organización.</p>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Dirección / Oficina Administrativa (Opcional)</label>
                            <input type="text" wire:model="direccion" class="block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm" placeholder="Especificar oficina o si es diferente a la instalación..." />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Teléfono Institucional</label>
                            <input type="text" wire:model="telefono_contacto" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm" placeholder="Ej: 0414-1234567">
                            <x-input-error :messages="$errors->get('telefono_contacto')" class="mt-1" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Correo Electrónico Institucional</label>
                            <input type="email" wire:model="correo_contacto" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm" placeholder="Ej: contacto@escuela.edu.ve">
                            <x-input-error :messages="$errors->get('correo_contacto')" class="mt-1" />
                        </div>
                    </div>
                </div>
            @endif

            {{-- PASO 3: PERFIL DEPORTIVO --}}
            @if($currentStep == 3)
                <div x-data x-transition.opacity>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2"><i class='bx bx-football mr-2 text-teal-600'></i>3. Perfil Deportivo y Equipo Técnico</h3>
                    <div class="grid grid-cols-1 gap-6">
                        
                        {{-- MULTIPLES DISCIPLINAS (estilo chips) --}}
                        <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                            <div class="flex justify-between items-center mb-3">
                                <label class="block text-sm font-bold text-slate-800 uppercase tracking-wider">Disciplinas que se imparten *</label>
                                <button type="button" wire:click="$dispatch('abrir-modal-disciplina')" class="text-[11px] bg-teal-100 text-teal-700 hover:bg-teal-200 px-2 py-1 rounded border border-teal-200 font-bold transition flex items-center">
                                    <i class='bx bx-plus mr-1'></i> Nueva Disciplina
                                </button>
                            </div>
                            
                            {{-- Etiquetas Seleccionadas --}}
                            <div class="flex flex-wrap gap-2 mb-4 min-h-[40px] p-2 bg-white rounded-md border border-dashed border-gray-300 items-center">
                                @forelse($disciplinas_club as $disc_id)
                                    @php $disciplinaObj = $disciplinas_collection->firstWhere('id', $disc_id); @endphp
                                    @if($disciplinaObj)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-teal-100 text-teal-800 border border-teal-200 shadow-sm">
                                            {{ strtoupper($disciplinaObj->nombre_disciplina) }}
                                            <button type="button" wire:click="removerDisciplina({{ $disc_id }})" class="ml-2 inline-flex items-center justify-center w-4 h-4 rounded-full text-teal-400 hover:text-white hover:bg-teal-600 transition-colors focus:outline-none">
                                                <i class='bx bx-x text-lg'></i>
                                            </button>
                                        </span>
                                    @endif
                                @empty
                                    <span class="text-sm text-gray-400 italic px-2">No se han seleccionado disciplinas...</span>
                                @endforelse
                            </div>

                            {{-- Select con Buscador --}}
                            <div class="border border-slate-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                <div class="flex items-center px-3 border-b border-slate-200 bg-slate-50">
                                    <i class='bx bx-search text-slate-400 text-lg'></i>
                                    <input wire:model.live.debounce.300ms="searchDisciplina" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar disciplinas..." />
                                </div>
                                <select wire:model.live="disciplina_seleccionada" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                    <option value="">Seleccione para añadir a la lista...</option>
                                    @foreach($this->disciplinasFiltradas as $disc) 
                                        <option value="{{ $disc->id }}" @if(in_array($disc->id, $disciplinas_club)) disabled @endif>
                                            {{ strtoupper($disc->nombre_disciplina) }} @if(in_array($disc->id, $disciplinas_club)) (Ya seleccionada) @endif
                                        </option> 
                                    @endforeach
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('disciplinas_club')" class="mt-2" />
                        </div>

                        {{-- ENCARGADO PRINCIPAL --}}
                        <div class="p-4 rounded-lg border border-sky-100 bg-sky-50">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-bold text-sky-800">Director General / Encargado Principal (Dueño)</label>
                                <button type="button" x-data @click="$dispatch('abrir-modal-entrenador')" 
                                        class="text-[11px] bg-sky-100 text-sky-700 hover:bg-sky-200 px-2 py-0.5 rounded border border-sky-200 font-bold transition flex items-center">
                                    <i class='bx bx-plus mr-1'></i> Nuevo Entrenador
                                </button>
                            </div>
                            <p class="text-xs text-sky-600 mb-3">La persona legal o administrativamente responsable de la institución.</p>
                            <select wire:model="encargado_id" class="block w-full md:w-1/2 rounded-md border-slate-300 shadow-sm focus:border-teal-500 sm:text-sm bg-white">
                                <option value="">Sin asignar / No registrado en sistema</option>
                                @foreach($entrenadores_collection as $entrenador)
                                    <option value="{{ $entrenador->id }}">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('encargado_id')" class="mt-1" />
                        </div>

                        {{-- MÚLTIPLES ENTRENADORES DINÁMICOS --}}
                        <div>
                            <div class="flex justify-between items-center mb-3 mt-2">
                                <label class="block text-sm font-bold text-slate-800 uppercase tracking-wider">Cuerpo Técnico / Entrenadores</label>
                                <button type="button" wire:click="addEntrenador" class="text-xs bg-teal-100 text-teal-700 px-3 py-1.5 rounded-lg hover:bg-teal-200 font-bold transition flex items-center">
                                    <i class='bx bx-plus mr-1'></i> Añadir Fila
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
                                        <input type="text" wire:model="entrenadores_club.{{ $index }}.rol" placeholder="Ej: Prep. Físico, Asistente..." class="w-full rounded-md border-slate-300 text-sm focus:border-teal-500" />
                                    </div>
                                    <x-input-error :messages="$errors->get('entrenadores_club.'.$index.'.rol')" class="mt-1" />
                                    <div class="sm:pt-5 flex justify-end">
                                        <button type="button" wire:click="removeEntrenador({{ $index }})" class="text-red-400 hover:text-red-600 transition-colors p-2" title="Remover de la lista">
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

        {{-- BOTONERA INFERIOR --}}
        <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex items-center justify-between">
            <div>
                @if($currentStep > 1)
                    <button type="button" wire:click="previousStep" class="text-slate-600 bg-white border border-slate-300 hover:bg-slate-100 px-4 py-2 rounded-lg font-medium transition flex items-center">
                        <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                    </button>
                @endif
            </div>
            <div class="flex space-x-3">
                @if($currentStep < $totalSteps)
                    <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                        Siguiente <i class='bx bx-chevron-right ml-1 text-lg'></i>
                    </button>
                @else
                    <button type="button" wire:click="guardar" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar, logo_url">
                        <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2'></i> Finalizar Registro</span>
                        <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL EXTERNO PARA CREAR INSTALACIONES --}}
    <livewire:components.modals.create-instalaciones />
    <livewire:components.modals.create-entrenadores />
</div>