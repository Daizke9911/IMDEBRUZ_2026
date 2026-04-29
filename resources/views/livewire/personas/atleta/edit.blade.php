<div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-5xl border border-gray-100 flex flex-col max-h-[90vh]">
                
                {{-- CABECERA Y STEPPER --}}
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-200 shrink-0">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" id="modal-title">Editar Expediente de Atleta</h3>
                            <p class="text-sm text-gray-500">Actualiza la información del atleta paso a paso.</p>
                        </div>
                        <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors">
                            <i class='bx bx-x text-3xl'></i>
                        </button>
                    </div>

                    {{-- Stepper Visual --}}
                    <div class="flex items-center justify-between relative px-4">
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 z-0"></div>
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-teal-500 z-0 transition-all duration-300" style="width: {{ ($currentStep - 1) * 25 }}%"></div>
                        
                        @foreach(['Personales', 'Deportivos', 'Académicos', 'Socioeconómico', 'Morfología'] as $index => $label)
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-300 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-gray-200 text-gray-500') }}">
                                    @if($currentStep > ($index + 1)) <i class='bx bx-check text-lg'></i> @else {{ $index + 1 }} @endif
                                </div>
                                <span class="text-[10px] font-medium mt-1 hidden sm:block {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-500' }}">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- CUERPO DEL MODAL (Scrolleable) --}}
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-white">
                    
                    {{-- PASO 1: DATOS PERSONALES --}}
                    @if($currentStep == 1)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-circle mr-2 text-teal-600'></i>Datos Personales</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                <div class="col-span-1 md:col-span-2 flex items-center space-x-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                                    <div class="relative group shrink-0">
                                        <div class="h-20 w-20 rounded-full border-2 border-teal-500 p-0.5 object-cover overflow-hidden bg-white">
                                            @if ($foto_perfil_nueva) <img src="{{ $foto_perfil_nueva->temporaryUrl() }}" class="h-full w-full rounded-full object-cover">
                                            @elseif ($foto_perfil) <img src="{{ asset('storage/' . $foto_perfil) }}" class="h-full w-full rounded-full object-cover">
                                            @else <div class="h-full w-full flex items-center justify-center bg-gray-100"><i class='bx bx-user text-3xl text-gray-400'></i></div> @endif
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

                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Documento de Identidad" />
                                    <div class="flex mt-1">
                                        <select wire:model="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 bg-gray-50"><option value="">Nac.</option>@foreach($nacionalidad_collection as $nac) <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad) }}</option> @endforeach</select>
                                        <x-text-input wire:model="cedula" type="text" class="rounded-l-none block w-full" placeholder="Dejar vacío si no tiene" />
                                    </div>
                                    <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                                </div>

                                <div><x-input-label value="Nombres" /><x-text-input wire:model="nombre" type="text" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('nombre')" class="mt-2" /></div>
                                <div><x-input-label value="Apellidos" /><x-text-input wire:model="apellido" type="text" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('apellido')" class="mt-2" /></div>
                                <div><x-input-label value="Fecha de Nacimiento" /><x-text-input wire:model="fecha_nacimiento" type="date" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" /></div>
                                <div><x-input-label value="Género" /><select wire:model="genero_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Seleccione...</option>@foreach($genero_collection as $gen) <option value="{{ $gen->id }}">{{ $gen->descripcion ?? $gen->nombre_genero }}</option> @endforeach</select></div>
                                
                                <div class="col-span-1 md:col-span-2"><x-input-label value="Correo Electrónico" /><x-text-input wire:model="correo" type="email" class="block mt-1 w-full" /><x-input-error :messages="$errors->get('correo')" class="mt-2" /></div>
                                <div class="col-span-1 md:col-span-2">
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
                                                <option value="{{ $comunidad->id }}">{{ $comunidad->comunidad }}</option>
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

                    {{-- PASO 2: DEPORTIVOS --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-run mr-2 text-teal-600'></i>Datos Deportivos</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                
                                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <x-input-label value="Disciplinas Deportivas a las que pertenece el atleta *" class="mb-3 text-base" />
                                    
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                        @foreach($disciplina_collection as $disc) 
                                            <label class="inline-flex items-center cursor-pointer hover:bg-white p-2 rounded-md transition-colors border border-transparent hover:border-gray-200 shadow-sm">
                                                <input type="checkbox" wire:model="disciplinas_atleta" value="{{ $disc->id }}" class="rounded border-gray-300 text-teal-600 shadow-sm focus:border-teal-300 focus:ring focus:ring-teal-200 focus:ring-opacity-50 w-5 h-5">
                                                <span class="ml-3 text-sm text-gray-700 font-medium">{{ strtoupper($disc->nombre_disciplina) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <x-input-error :messages="$errors->get('disciplinas_atleta')" class="mt-3" />
                                </div>

                                <div>
                                    <x-input-label value="Escuela o Club" />
                                    <select wire:model="escuela_club_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Independiente / Sin Club</option>@foreach($escuela_club_collection as $club) <option value="{{ $club->id }}">{{ $club->nombre_escuela }}</option> @endforeach</select>
                                </div>
                                <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <div class="flex justify-between items-center mb-3">
                                        <x-input-label value="Entrenadores Asignados" class="mb-0" />
                                        <button type="button" wire:click="addEntrenador" class="text-xs bg-teal-100 text-teal-700 px-2 py-1 rounded hover:bg-teal-200"><i class='bx bx-plus'></i> Añadir</button>
                                    </div>
                                    @foreach($entrenadores_atleta as $index => $entrenadorItem)
                                        <div class="flex items-center space-x-2 mb-2">
                                            <select wire:model="entrenadores_atleta.{{ $index }}.entrenador_id" class="flex-1 rounded-md border-gray-300 text-sm">
                                                <option value="">Seleccione entrenador...</option>
                                                @foreach($entrenador_collection as $ent) 
                                                    <option value="{{ $ent->id }}">{{ $ent->persona->nombre }} {{ $ent->persona->apellido }} ({{ $ent->disciplina->nombre_disciplina ?? 'N/A' }})</option> 
                                                @endforeach
                                            </select>
                                            <x-text-input wire:model="entrenadores_atleta.{{ $index }}.rol" type="text" placeholder="Rol" class="w-1/3 text-sm" />
                                            <button type="button" wire:click="removeEntrenador({{ $index }})" class="text-red-500 hover:text-red-700"><i class='bx bx-trash text-lg'></i></button>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-span-1 md:col-span-2"><x-input-label value="Observaciones Médicas/Deportivas" /><textarea wire:model="observaciones" rows="3" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"></textarea></div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 3: ACADEMIA --}}
                    @if($currentStep == 3)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bxs-graduation mr-2 text-teal-600'></i>Información Académica</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div><x-input-label value="Nivel Académico" /><select wire:model="nivel_academico" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">No cursa / Seleccione...</option><option value="primaria">Primaria</option><option value="secundaria">Secundaria</option><option value="bachillerato">Bachillerato</option><option value="universidad">Universidad</option></select></div>
                                <div><x-input-label value="Nombre de la Institución" /><x-text-input wire:model="nombre_institucion" type="text" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Grado / Año" /><x-text-input wire:model="grado" type="text" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Turno" /><select wire:model="turno" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Seleccione...</option><option value="manana">Mañana</option><option value="tarde">Tarde</option><option value="integral">Integral</option><option value="noche">Noche</option></select></div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 4: SOCIO-ECONÓMICO --}}
                    @if($currentStep == 4)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-home-heart mr-2 text-teal-600'></i>Socio-Económico y Familiares</h4>
                            
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-3">
                                    <h5 class="font-semibold text-sky-800 text-sm uppercase">Grupo Familiar</h5>
                                    <button type="button" wire:click="addRepresentante" class="text-xs bg-sky-100 text-sky-700 px-3 py-1.5 rounded-lg hover:bg-sky-200 transition font-medium flex items-center"><i class='bx bx-plus mr-1'></i> Añadir Familiar</button>
                                </div>
                                @foreach($representantes_atleta as $index => $rep)
                                    <div class="bg-sky-50 p-4 rounded-lg border border-sky-100 mb-4 relative">
                                        @if(count($representantes_atleta) > 1) <button type="button" wire:click="removeRepresentante({{ $index }})" class="absolute top-4 right-4 text-red-400 hover:text-red-600"><i class='bx bx-x-circle text-xl'></i></button> @endif
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="col-span-1 md:col-span-2">
                                                <x-input-label value="Cédula" />
                                                <div class="flex mt-1"><select wire:model="representantes_atleta.{{ $index }}.nacionalidad_id" class="rounded-l-md border-gray-300 bg-white"><option value="">Nac.</option>@foreach($nacionalidad_collection as $nac) <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad) }}</option> @endforeach</select><x-text-input wire:model.blur="representantes_atleta.{{ $index }}.cedula" wire:change="buscarRepresentante({{ $index }})" type="text" class="rounded-l-none block w-full bg-white" placeholder="Ej: 12345678" /></div>
                                                <x-input-error :messages="$errors->get('representantes_atleta.'.$index.'.cedula')" class="mt-2" />
                                            </div>
                                            <div><x-input-label value="Nombres" /><x-text-input wire:model="representantes_atleta.{{ $index }}.nombre" type="text" class="block mt-1 w-full bg-white" /></div>
                                            <div><x-input-label value="Apellidos" /><x-text-input wire:model="representantes_atleta.{{ $index }}.apellido" type="text" class="block mt-1 w-full bg-white" /></div>
                                            <div><x-input-label value="Parentesco" /><x-text-input wire:model="representantes_atleta.{{ $index }}.parentesco" type="text" class="block mt-1 w-full bg-white" /></div>
                                            <div><x-input-label value="Profesión u Oficio" /><x-text-input wire:model="representantes_atleta.{{ $index }}.profesion_oficio" type="text" class="block mt-1 w-full bg-white" /></div>
                                            <div class="col-span-1 md:col-span-2"><label class="flex items-center text-sm font-medium text-gray-700 cursor-pointer"><input type="checkbox" wire:model="representantes_atleta.{{ $index }}.es_representante_legal" class="rounded border-gray-300 text-teal-600 w-4 h-4 mr-2">Es Representante Legal</label></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <h5 class="font-semibold text-gray-700 mb-3 text-sm uppercase border-t pt-4">Entorno</h5>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div><x-input-label value="Condición de Vivienda" /><select wire:model="condicion_vivienda" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Seleccione...</option><option value="Propia">Propia</option><option value="Alquilada">Alquilada</option><option value="Prestada">Prestada</option><option value="Otro">Otro</option></select></div>
                                <div><x-input-label value="Material de Vivienda" /><select wire:model="material_vivienda" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"><option value="">Seleccione...</option><option value="Concreto/Ladrillo/Tabique">Concreto / Ladrillo</option><option value="Madera/Lámina/Otros">Madera / Zinc / Otros</option></select></div>
                                <div><x-input-label value="Ingreso Familiar (Bs)" /><x-text-input wire:model="ingreso_familiar_mensual" type="number" step="0.01" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Número de Hermanos" /><x-text-input wire:model="numero_hermanos" type="number" class="block mt-1 w-full" /></div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 5: MORFOLOGÍA --}}
                    @if($currentStep == 5)
                        <div x-data x-transition.opacity>
                            <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-body mr-2 text-teal-600'></i>Morfología y Tallas</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div><x-input-label value="Estatura (Mts)" /><x-text-input wire:model="estatura" type="number" step="0.01" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Peso (Kg)" /><x-text-input wire:model="peso" type="number" step="0.1" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Talla Zapato" /><x-text-input wire:model="talla_zapato" type="text" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Talla Franela" /><x-text-input wire:model="talla_franela" type="text" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Talla Short" /><x-text-input wire:model="talla_short" type="text" class="block mt-1 w-full" /></div>
                                <div><x-input-label value="Talla Mono" /><x-text-input wire:model="talla_mono" type="text" class="block mt-1 w-full" /></div>
                                
                                <div class="col-span-1 md:col-span-3 bg-red-50 p-4 rounded-lg mt-2">
                                    <label class="flex items-center font-bold text-red-700 cursor-pointer"><input type="checkbox" wire:model.live="alergico_medicamentos" class="rounded border-red-300 text-red-600 w-5 h-5 mr-3">¿Es alérgico a algún medicamento?</label>
                                    @if($alergico_medicamentos)
                                        <div class="mt-3"><x-input-label value="Especifique las alergias *" /><x-text-input wire:model="especificacion_alergia" type="text" class="block mt-1 w-full border-red-300 focus:border-red-500" /><x-input-error :messages="$errors->get('especificacion_alergia')" class="mt-2" /></div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- FOOTER / BOTONERA --}}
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
                        
                        {{-- BOTÓN SIGUIENTE (Se oculta en el último paso) --}}
                        @if($currentStep < $totalSteps)
                            <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                                Siguiente <i class='bx bx-chevron-right ml-1 text-lg'></i>
                            </button>
                        @endif

                        {{-- BOTÓN GUARDAR (Siempre visible) --}}
                        <button type="button" wire:click="actualizar" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="actualizar">
                            <span wire:loading.remove wire:target="actualizar"><i class='bx bx-save mr-2'></i> Guardar Cambios</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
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