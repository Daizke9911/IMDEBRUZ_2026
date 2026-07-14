<div class="max-w-4xl mx-auto">
    
    {{-- CABECERA --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Registro de Atleta</h2>
                <p class="text-sm text-gray-500 mt-1">Creación del expediente deportivo paso a paso.</p>
            </div>
        </div>
        <button type="button" wire:click="verificarSalida" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-1'></i> Volver
        </button>
    </div>

    {{-- PANTALLA DE SELECCIÓN DE TIPO DE REGISTRO --}}
    @if(!$tipoRegistro)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4 mx-auto">
            <button type="button" wire:click="setTipoRegistro('cedulado')" class="bg-white p-8 rounded-2xl border-2 border-gray-100 hover:border-teal-500 shadow-sm hover:shadow-md transition group text-left">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i class='bx bx-id-card text-3xl text-teal-600'></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Atleta Cedulado</h3>
                <p class="text-gray-500 text-sm">El atleta posee documento de identidad. Permite buscarlo en la base de datos para agilizar el registro.</p>
            </button>

            <button type="button" wire:click="setTipoRegistro('no_cedulado')" class="bg-white p-8 rounded-2xl border-2 border-gray-100 hover:border-blue-500 shadow-sm hover:shadow-md transition group text-left">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i class='bx bx-child text-3xl text-blue-600'></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Atleta No Cedulado</h3>
                <p class="text-gray-500 text-sm">El atleta es menor de edad y aún no posee documento. Irás directamente a llenar sus datos.</p>
            </button>
        </div>
    @else

        {{-- BOTÓN PARA VOLVER A SELECCIONAR MODO --}}
        <div class="w-full flex justify-end">
            <div class="mb-4 bg-white rounded-xl px-2 w-fit">
                <button wire:click="verificarCambioRegistro" class="text-sm text-gray-500 hover:text-teal-600 font-medium flex items-center transition">
                    <i class='bx bx-undo mr-1 text-lg'></i> Cambiar método de registro
                </button>
            </div>
        </div>

        {{-- STEPPER DE PROGRESO --}}
        <div class="mb-4 relative bg-white rounded-xl w-full px-4 pt-4 pb-10 border border-gray-100 shadow-sm">
            <div class="max-w-2xl mx-auto relative">
                <div class="absolute left-0 top-5 w-full h-1 bg-gray-200 z-0 rounded"></div>
                <div class="absolute left-0 top-5 h-1 bg-teal-500 z-0 transition-all duration-500 rounded" style="width: {{ ($currentStep - 1) * 25 }}%"></div>
                
                <div class="flex justify-between relative z-10">
                    @foreach(['Personales', 'Deportivos', 'Académicos', 'Socioeconómico', 'Morfología'] as $index => $label)
                        <div class="flex flex-col items-center relative">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-white border-2 border-gray-200 text-gray-400') }}">
                                @if($currentStep > ($index + 1))
                                    <i class='bx bx-check text-xl'></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="max-lg:hidden text-[10px] font-bold mt-2 uppercase tracking-wider absolute top-12 whitespace-nowrap {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-400' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <form wire:submit="guardar">
            
            @if($tipoRegistro === 'cedulado')
                {{-- BUSCADOR DE CÉDULA --}}
                <div class="bg-slate-50 border border-gray-200 p-6 shadow-sm {{ $mostrarFormulario ? 'rounded-t-xl' : 'rounded-xl'}}">
                    <x-input-label value="Documento de Identidad *" class="text-sm font-bold text-gray-700 uppercase mb-2" />
                    <div class="flex flex-col lg:flex-row mb-2 gap-2 lg:gap-0">
                        <select wire:model="nacionalidad_id" class="rounded-md lg:rounded-r-none lg:rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-white w-full lg:w-24" @if($mostrarFormulario) disabled @endif>
                            <option value="">Nac.</option>
                            @foreach($nacionalidad_collection as $nacionalidad)
                                <option value="{{ $nacionalidad->id }}">{{ $nacionalidad->id === 1 ? 'V' : 'E' }}</option>
                            @endforeach
                        </select>
                        
                        <x-text-input wire:model="cedula" wire:keydown.enter.prevent="buscarPersona" maxlength="11" type="number" class="rounded-md lg:rounded-none block w-full" placeholder="Ej: 12345678" :disabled="$mostrarFormulario" />
                        
                        @if(!$mostrarFormulario)
                            <button type="button" wire:click="buscarPersona" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-md lg:rounded-l-none lg:rounded-r-md font-bold transition flex justify-center items-center shadow-sm w-full lg:w-auto" wire:loading.attr="disabled" wire:target="buscarPersona">
                                <span wire:loading.remove wire:target="buscarPersona" class="flex items-center"><i class='bx bx-search mr-2'></i> Buscar</span>
                                <span wire:loading wire:target="buscarPersona"><i class='bx bx-loader-alt animate-spin'></i></span>
                            </button>
                        @else
                            <button type="button" wire:click="$set('mostrarFormulario', false)" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2 rounded-md lg:rounded-l-none lg:rounded-r-md font-bold transition flex justify-center items-center shadow-sm w-full lg:w-auto">
                                <i class='bx bx-x mr-2'></i> Cambiar
                            </button>
                        @endif
                    </div>
                    
                    @if($tipoMensaje === 'info')
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mt-4">
                            <div class="flex items-center">
                                <i class='bx bx-info-circle text-blue-500 text-2xl mr-3'></i>
                                <p class="text-sm text-blue-800 font-medium pt-0.5">{{ $mensajeBusqueda }}</p>
                            </div>
                        </div>
                    @elseif($tipoMensaje === 'success')
                        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md mt-4">
                            <div class="flex items-center">
                                <i class='bx bx-check-circle text-emerald-500 text-2xl mr-3'></i>
                                <p class="text-sm text-emerald-800 font-medium pt-0.5">{{ $mensajeBusqueda }}</p>
                            </div>
                        </div>
                    @endif
                    
                    <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                    <x-input-error :messages="$errors->get('nacionalidad_id')" class="mt-2" />
                </div>
            @else
                {{-- AVISO NO CEDULADO --}}
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md shadow-sm mb-1">
                    <div class="flex items-center">
                        <i class='bx bx-info-circle text-blue-500 text-2xl mr-3'></i>
                        <p class="text-sm text-blue-800 font-medium pt-0.5">Modo de registro para menores sin cédula. Los datos del representante (Paso 4) son obligatorios.</p>
                    </div>
                </div>
            @endif

            @if($mostrarFormulario)
                <div class="bg-white {{$tipoRegistro === 'cedulado' ? 'rounded-b-xl' : 'rounded-xl'}} shadow-sm border border-gray-200 overflow-hidden" x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="p-6 sm:p-8">

                        {{-- ==================== PASO 1: DATOS PERSONALES ==================== --}}
                        @if($currentStep == 1)
                            <div x-data x-transition.opacity>
                                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-circle mr-2 text-teal-600'></i>1. Datos Personales</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    <div class="col-span-1 md:col-span-2 mb-2">
                                        <x-input-label value="Foto de Perfil (Opcional)" />
                                        <div class="mt-2 flex items-center space-x-6">
                                            
                                            <div class="shrink-0 h-24 w-24 bg-gray-100 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden">
                                                @if ($foto_perfil)
                                                    <img src="{{ $foto_perfil->temporaryUrl() }}" class="h-full w-full object-cover">
                                                @elseif ($foto_perfil_existente)
                                                    <img src="{{ Storage::url($foto_perfil_existente) }}" class="h-full w-full object-cover">
                                                @else
                                                    <i class='bx bx-user text-4xl text-gray-400'></i>
                                                @endif
                                            </div>

                                            <div>
                                                <label class="block">
                                                    <span class="sr-only">Elegir foto de perfil</span>
                                                    <input type="file" wire:model="foto_perfil" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors cursor-pointer" />
                                                </label>
                                                <p class="mt-1 text-xs text-gray-500">PNG, JPG o JPEG (Max. 2MB)</p>
                                                <x-input-error :messages="$errors->get('foto_perfil')" class="mt-2" />
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label value="Nombres *" />
                                        <x-text-input wire:model="nombre" type="text" class="block mt-1 w-full" />
                                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Apellidos *" />
                                        <x-text-input wire:model="apellido" type="text" class="block mt-1 w-full" />
                                        <x-input-error :messages="$errors->get('apellido')" class="mt-2" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Fecha de Nacimiento *" />
                                        <x-text-input wire:model.blur="fecha_nacimiento" type="date" class="block mt-1 w-full" />
                                        <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Género" />
                                        <select wire:model="genero_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm bg-white">
                                            <option value="">Seleccione...</option>
                                            @foreach($genero_collection as $gen) <option value="{{ $gen->id }}">{{ $gen->descripcion ?? $gen->nombre_genero }}</option> @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-2">
                                        <x-input-label value="Correo Electrónico (Opcional si es menor)" />
                                        <x-text-input wire:model="correo" type="email" class="block mt-1 w-full" />
                                        <x-input-error :messages="$errors->get('correo')" class="mt-2" />
                                    </div>
                                    
                                    {{-- COMUNIDAD --}}
                                    <div class="col-span-1">
                                        <div class="flex justify-between items-center mb-1">
                                            <x-input-label value="Comunidad o Sector" class="mb-0" />
                                            <button type="button" wire:click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                                <i class='bx bx-plus mr-1'></i> Añadir
                                            </button>
                                        </div>
                                        
                                        <x-select-search 
                                            wire:model="comunidad_id" 
                                            :options="$this->comunidades->map(fn($c) => ['id' => $c->id, 'nombre' => $c->comunidad . ' - ' . ($c->parroquia->parroquia ?? 'Sin parroquia')])" 
                                            placeholder="Seleccione una comunidad..."
                                            searchPlaceholder="Buscar comunidad..."
                                            color="teal" 
                                            wire:key="select-comunidad-{{ count($this->comunidades) }}"
                                        />

                                        <x-input-error :messages="$errors->get('comunidad_id')" class="mt-2" />
                                    </div>

                                    {{-- DIRECCIÓN --}}
                                    <div class="col-span-1">
                                        <x-input-label for="direccion" value="Dirección Específica" />
                                        <x-text-input wire:model="direccion" id="direccion" type="text" class="block mt-1 w-full py-3 align-top bg-white" placeholder="Ej: Calle 3, Casa Nro 4..." />
                                        <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- ==================== PASO 2: DATOS DEPORTIVOS ==================== --}}
                        @if($currentStep == 2)
                            <div x-data x-transition.opacity>
                                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-run mr-2 text-teal-600'></i>2. Datos Deportivos</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    {{-- DISCIPLINAS --}}
                                    <div class="col-span-1 md:col-span-2 bg-gray-50 p-5 rounded-lg border border-gray-200">
                                        <div class="flex justify-between items-center mb-3">
                                            <x-input-label value="Disciplinas Deportivas del Atleta *" class="mb-0 text-base" />
                                            <button type="button" wire:click="$dispatch('abrir-modal-disciplina')" class="text-[11px] bg-teal-100 text-teal-700 hover:bg-teal-200 px-2 py-1 rounded border border-teal-200 font-bold transition flex items-center">
                                                <i class='bx bx-plus lg:mr-1'></i> <p class="max-lg:hidden">Nueva Disciplina</p>
                                            </button>
                                        </div>
                                        
                                        {{-- Etiquetas Seleccionadas --}}
                                        <div class="flex flex-wrap gap-2 mb-4 min-h-[40px] p-2 bg-white rounded-md border border-dashed border-gray-300 items-center">
                                            @forelse($disciplinas_atleta as $disc_id)
                                                @php $disciplinaObj = $disciplina_collection->firstWhere('id', $disc_id); @endphp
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

                                        <x-select-search 
                                            wire:model.live="disciplina_seleccionada" 
                                            :options="$disciplina_collection->filter(fn($d) => !in_array($d->id, $disciplinas_atleta))->map(fn($d) => ['id' => $d->id, 'nombre' => mb_strtoupper($d->nombre_disciplina, 'UTF-8')])->values()" 
                                            placeholder="Seleccione para añadir a la lista..."
                                            searchPlaceholder="Filtrar disciplinas..."
                                            color="teal" 
                                            wire:key="select-disciplina-atleta-{{ count($disciplinas_atleta) }}-{{ count($disciplina_collection) }}"
                                        />

                                        <x-input-error :messages="$errors->get('disciplinas_atleta')" class="mt-3" />
                                    </div>

                                    {{-- CLUB --}}
                                    <div>
                                        <x-input-label value="Escuela o Club" />
                                        
                                        <x-select-search 
                                            wire:model.live="escuela_club_id" 
                                            :options="$escuela_club_collection" 
                                            labelField="nombre_escuela" 
                                            placeholder="Atleta Independiente / Sin Club"
                                            searchPlaceholder="Buscar escuela o club..."
                                            color="teal" 
                                        />
                                        
                                        {{-- Mostrar disciplinas del club seleccionado --}}
                                        @if(!empty($disciplinas_del_club))
                                            <div class="mt-2">
                                                <span class="text-xs font-semibold text-gray-600">Disciplinas que imparte este club:</span>
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @foreach($disciplinas_del_club as $disciplinaNombre)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                                            {{ strtoupper($disciplinaNombre) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($escuela_club_id && empty($disciplinas_del_club))
                                            <div class="mt-2 text-xs text-amber-600">
                                                <i class='bx bx-info-circle mr-1'></i> Este club no tiene disciplinas registradas aún.
                                            </div>
                                        @endif
                                    </div>

                                    {{-- ENTRENADORES --}}
                                    <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <div class="flex justify-between items-center mb-3">
                                            <x-input-label value="Entrenadores Asignados" class="mb-0" />
                                            <div class="flex space-x-2">
                                                <button type="button" wire:click="$dispatch('abrir-modal-entrenador')" class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded hover:bg-indigo-200 font-medium transition flex items-center">
                                                    <i class='bx bx-user-plus lg:mr-1'></i> <p class="max-lg:hidden">Nuevo Entrenador</p>
                                                </button>
                                                <button type="button" wire:click="addEntrenador" class="text-xs bg-teal-100 text-teal-700 px-3 py-1.5 rounded hover:bg-teal-200 font-medium transition flex items-center">
                                                    <i class='bx bx-list-plus lg:mr-1'></i> <p class="max-lg:hidden">Añadir Fila</p>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        @foreach($entrenadores_atleta as $index => $entrenadorItem)
                                            <div class="flex max-lg:flex-col items-center lg:space-x-2 mb-3">
                                                <div class="flex-1 max-lg:w-full">
                                                    <x-select-search 
                                                        wire:model="entrenadores_atleta.{{ $index }}.entrenador_id" 
                                                        :options="$entrenador_collection->map(fn($ent) => ['id' => $ent->id, 'nombre' => $ent->persona->nombre . ' ' . $ent->persona->apellido . ' (' . ($ent->disciplina->nombre_disciplina ?? 'N/A') . ')'])" 
                                                        placeholder="Seleccione entrenador..."
                                                        searchPlaceholder="Buscar entrenador..."
                                                        color="teal" 
                                                        wire:key="select-entrenador-{{ $index }}-{{ count($entrenador_collection) }}"
                                                    />
                                                </div>
                                                <div class="flex space-x-2 w-full lg:w-1/3 items-center">
                                                    <div>
                                                        <x-text-input wire:model="entrenadores_atleta.{{ $index }}.rol" type="text" placeholder="Rol (Ej: Principal)" class="w-full text-md mt-1 py-2" />
                                                    </div>
                                                    <button type="button" wire:click="removeEntrenador({{ $index }})" class="text-red-500 hover:text-red-700 transition mt-3">
                                                        <i class='bx bx-trash text-xl'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- ==================== PASO 3: ACADEMIA ==================== --}}
                        @if($currentStep == 3)
                            <div x-data x-transition.opacity>
                                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bxs-graduation mr-2 text-teal-600'></i>3. Información Académica</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    <div>
                                        <x-input-label value="Nivel Académico *" />
                                        <select wire:model="nivel_academico" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="">Seleccione...</option>
                                            <option value="primaria">Primaria</option><option value="secundaria">Secundaria</option>
                                            <option value="bachillerato">Bachillerato</option><option value="universidad">Universidad</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('nivel_academico')" class="mt-2" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Nombre de la Institución *" />
                                        <div class="mt-1">
                                            <x-select-search 
                                                wire:model="institucion_id" 
                                                :options="$instituciones_educativas->map(fn($i) => ['id' => $i->id, 'nombre' => mb_strtoupper($i->nombre_escuela, 'UTF-8')])" 
                                                placeholder="Seleccione..."
                                                searchPlaceholder="Buscar institución..."
                                                color="teal" 
                                            />
                                        </div>
                                        <x-input-error :messages="$errors->get('institucion_id')" class="mt-2" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Grado / Año" />
                                        <x-text-input wire:model="grado" type="text" class="block mt-1 w-full" placeholder="Ej: 3er Año / 5to Grado" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label value="Turno" />
                                        <select wire:model="turno" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="">Seleccione...</option>
                                            <option value="manana">Mañana</option><option value="tarde">Tarde</option>
                                            <option value="integral">Integral</option><option value="noche">Noche</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- ==================== PASO 4: SOCIOECONÓMICO ==================== --}}
                        @if($currentStep == 4)
                            <div x-data x-transition.opacity>
                                <div class="flex justify-between items-center border-b pb-2 mb-4">
                                    <h3 class="text-lg font-bold text-gray-800"><i class='bx bx-group mr-2 text-teal-600'></i>4. Grupo Familiar / Representantes</h3>
                                    @if(!$this->es_mayor_de_edad)
                                        <span class="bg-amber-100 text-amber-800 text-xs font-bold px-2 py-1 rounded border border-amber-200">Obligatorio: Menor de Edad</span>
                                    @endif
                                </div>
                                
                                {{-- GESTOR DE REPRESENTANTES --}}
                                <div class="mb-6">
                                    <div class="flex justify-between items-center mb-3">
                                        <h4 class="font-semibold text-sky-800 text-sm uppercase">Representantes / Familiares</h4>
                                        <button type="button" wire:click="addRepresentante" class="text-xs bg-sky-100 text-sky-700 px-3 py-1.5 rounded-lg hover:bg-sky-200 transition font-medium flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Añadir Familiar
                                        </button>
                                    </div>

                                    @foreach($representantes_atleta as $index => $rep)
                                        <div class="bg-sky-50 p-5 rounded-lg border border-sky-100 mb-4 relative">
                                            
                                            @if(count($representantes_atleta) > 1)
                                                <button type="button" wire:click="removeRepresentante({{ $index }})" class="absolute top-4 right-4 text-red-400 hover:text-red-600 transition" title="Eliminar este familiar">
                                                    <i class='bx bx-x-circle text-xl'></i>
                                                </button>
                                            @endif

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="col-span-1 md:col-span-2">
                                                    <x-input-label value="Cédula del Familiar" />
                                                    <div class="flex mt-1">
                                                        <select wire:model="representantes_atleta.{{ $index }}.nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-white w-24">
                                                            <option value="">Nac.</option>
                                                            @foreach($nacionalidad_collection as $nac) <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad) }}</option> @endforeach
                                                        </select>
                                                        <x-text-input wire:model.blur="representantes_atleta.{{ $index }}.cedula" wire:change="buscarRepresentante({{ $index }})" type="text" class="rounded-l-none block w-full bg-white" placeholder="Ej: 12345678" />
                                                    </div>
                                                    <x-input-error :messages="$errors->get('representantes_atleta.'.$index.'.cedula')" class="mt-2" />
                                                    @if($rep['personaExiste']) 
                                                        <span class="text-xs text-green-600 font-medium mt-1 inline-block"><i class='bx bx-check'></i> Familiar encontrado.</span> 
                                                    @endif
                                                </div>
                                                
                                                <div><x-input-label value="Nombres *" /><x-text-input wire:model="representantes_atleta.{{ $index }}.nombre" type="text" class="block mt-1 w-full bg-white" /><x-input-error :messages="$errors->get('representantes_atleta.'.$index.'.nombre')" class="mt-2" /></div>
                                                <div><x-input-label value="Apellidos *" /><x-text-input wire:model="representantes_atleta.{{ $index }}.apellido" type="text" class="block mt-1 w-full bg-white" /><x-input-error :messages="$errors->get('representantes_atleta.'.$index.'.apellido')" class="mt-2" /></div>
                                                <div><x-input-label value="Parentesco *" /><x-text-input wire:model="representantes_atleta.{{ $index }}.parentesco" type="text" placeholder="Ej: Madre, Padre, Tío..." class="block mt-1 w-full bg-white" /><x-input-error :messages="$errors->get('representantes_atleta.'.$index.'.parentesco')" class="mt-2" /></div>
                                                <div><x-input-label value="Profesión u Oficio" /><x-text-input wire:model="representantes_atleta.{{ $index }}.profesion_oficio" type="text" class="block mt-1 w-full bg-white" /></div>

                                                <div class="col-span-1 md:col-span-2 pt-2">
                                                    <label class="flex items-center text-sm font-medium text-gray-700 cursor-pointer">
                                                        <input type="checkbox" wire:model="representantes_atleta.{{ $index }}.es_representante_legal" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 w-4 h-4 mr-2">
                                                        Es Representante Legal (Responsable directo del menor)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- ==================== PASO 5: MORFOLOGÍA ==================== --}}
                        @if($currentStep == 5)
                            <div x-data x-transition.opacity>
                                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-body mr-2 text-teal-600'></i>5. Morfología y Tallas</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    
                                    <div>
                                        <x-input-label value="Tipo de Sangre" />
                                        <select wire:model="tipo_sangre" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                            <option value="">Seleccione...</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('tipo_sangre')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label value="Lateralidad" />
                                        <select wire:model="lateralidad" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                            <option value="">Seleccione...</option>
                                            <option value="Diestro">Diestro</option>
                                            <option value="Zurdo">Zurdo</option>
                                            <option value="Ambidiestro">Ambidiestro</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('lateralidad')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label value="Talla de Zapato" />
                                        <x-text-input wire:model="talla_zapato" type="text" class="block mt-1 w-full" />
                                    </div>
                                    <div>
                                        <x-input-label value="Talla Franela" />
                                        <x-text-input wire:model="talla_franela" type="text" class="block mt-1 w-full" />
                                    </div>
                                    <div>
                                        <x-input-label value="Talla Short" />
                                        <x-text-input wire:model="talla_short" type="text" class="block mt-1 w-full" />
                                    </div>
                                    <div>
                                        <x-input-label value="Talla Mono" />
                                        <x-text-input wire:model="talla_mono" type="text" class="block mt-1 w-full" />
                                    </div>
                                    <div>
                                        <x-input-label value="Talla Chaqueta" />
                                        <x-text-input wire:model="talla_chaqueta" type="text" class="block mt-1 w-full" />
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-3 bg-red-50 p-4 rounded-lg mt-2">
                                        <label class="flex items-center font-bold text-red-700 cursor-pointer">
                                            <input type="checkbox" wire:model.live="alergico_medicamentos" class="rounded border-red-300 text-red-600 focus:ring-red-500 w-5 h-5 mr-3">
                                            ¿Es alérgico a algún medicamento / condición médica?
                                        </label>
                                        
                                        @if($alergico_medicamentos)
                                            <div class="mt-3">
                                                <x-input-label value="Especifique las alergias *" />
                                                <x-text-input wire:model="especificacion_alergia" type="text" class="block mt-1 w-full border-red-300 focus:border-red-500 focus:ring-red-500" />
                                                <x-input-error :messages="$errors->get('especificacion_alergia')" class="mt-2" />
                                            </div>
                                        @endif
                                    </div>

                                    {{-- CUENTA DE USUARIO --}}
                                    <div class="col-span-1 md:col-span-3 pt-6 border-t border-gray-100 mt-2">
                                        <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-laptop text-teal-600 mr-2'></i>Acceso al Sistema Web</h4>
                                        
                                        @if($this->tiene_edad_para_cuenta && !empty($cedula))
                                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 hover:border-teal-300 transition-colors">
                                                <label class="flex items-center cursor-pointer">
                                                    <input type="checkbox" wire:model="crearUsuario" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500 w-5 h-5">
                                                    <div class="ml-3">
                                                        <span class="block font-medium text-slate-700">Otorgar acceso al sistema (Modo Atleta)</span>
                                                        <span class="block text-sm text-gray-500">Se creará un usuario con permisos de atleta. Su contraseña temporal será su número de cédula.</span>
                                                    </div>
                                                </label>
                                            </div>
                                        @else
                                            <div class="bg-amber-50 p-4 rounded-lg border border-amber-200 flex items-start">
                                                <i class='bx bx-info-circle text-amber-500 text-xl mr-3 mt-0.5'></i>
                                                <div>
                                                    <span class="block font-medium text-amber-800">No es posible otorgar acceso en este momento</span>
                                                    <span class="block text-sm text-amber-700 mt-1">
                                                        @if(empty($cedula)) El atleta debe tener un número de cédula registrado.
                                                        @elseif(!$this->tiene_edad_para_cuenta) El atleta es menor de 12 años y no cumple con la edad mínima. @endif
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- BOTONERA INFERIOR --}}
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                        <div>
                            @if($currentStep > 1)
                                <button type="button" wire:click="previousStep" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium transition flex items-center">
                                    <i class='bx bx-chevron-left mr-1 text-lg'></i> Atrás
                                </button>
                            @endif
                        </div>

                        <div class="flex space-x-3">
                            @if($currentStep >= 3)
                                @if($currentStep == 4 && !$this->es_mayor_de_edad)
                                    {{-- Oculto --}}
                                @else
                                    <button type="button" wire:click="omitirPaso" class="text-gray-500 hover:text-gray-800 px-4 py-2 font-medium transition flex items-center">
                                        Omitir este paso
                                    </button>
                                @endif
                            @endif

                            @if($currentStep < 5)
                                <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2 rounded-lg font-medium transition flex items-center">
                                    Siguiente <i class='bx bx-chevron-right ml-1 text-lg'></i>
                                </button>
                            @else
                                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md">
                                    <i class='bx bx-save mr-2'></i> Finalizar y Guardar
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </form>
    @endif

    <!-- MODAL DE CONFIRMACIÓN: CAMBIO DE MÉTODO DE REGISTRO -->
    <div x-data="{ modalCambio: false }" 
         @abrir-modal-confirmar-cambio-registro.window="modalCambio = true"
         x-show="modalCambio"
         style="display: none;"
         class="relative z-[70]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
         
        <!-- Fondo oscuro con difuminado -->
        <div x-show="modalCambio" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <!-- Panel del Modal -->
                <div x-show="modalCambio" 
                     @click.outside="modalCambio = false"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-amber-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-amber-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">¿Cambiar método de registro?</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Si cambias el método ahora, perderás todos los datos que has llenado en el formulario actual. ¿Estás seguro de que deseas continuar?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <!-- El botón "Sí, cambiar método" llama a la función de tu componente de Livewire mediante $wire -->
                        <button type="button" @click="modalCambio = false; $wire.cambiarTipoRegistro()" class="inline-flex w-full justify-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-amber-700 sm:ml-3 sm:w-auto transition">
                            Sí, cambiar método
                        </button>
                        <button type="button" @click="modalCambio = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition">
                            Cancelar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <livewire:components.modals.create-comunidades />
    <livewire:components.modals.create-disciplinas />
    <livewire:components.modals.create-entrenadores />
    <livewire:components.modals.confirmar-salida />

</div>