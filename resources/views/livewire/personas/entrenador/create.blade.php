<div class="max-w-4xl mx-auto">
    
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Registro de Entrenador</h2>
                <p class="text-sm text-gray-500 mt-1">Creación del perfil técnico y profesional paso a paso.</p>
            </div>
        </div>
        {{-- Si hay una URL original válida, mostramos el botón --}}
        <button wire:click="verificarSalida" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    {{-- STEPPER DE PROGRESO (BUG VISUAL REPARADO) --}}
    @if($mostrarFormulario)
        <div class="mb-12 relative bg-white rounded-xl w-full">
            <div class="max-w-sm mx-auto">
                {{-- Barra de fondo gris --}}
                <div class="absolute left-0 top-5 w-full h-1 bg-gray-200 z-0 rounded"></div>
                {{-- Barra de progreso animada --}}
                <div class="absolute left-0 top-5 h-1 bg-teal-500 z-0 transition-all duration-500 rounded" style="width: {{ ($currentStep === 1) ? '0%' : '100%' }}"></div>
                
                <div class="flex justify-between relative z-10">
                    @foreach(['Datos Personales', 'Perfil Profesional'] as $index => $label)
                        <div class="flex flex-col items-center">
                            {{-- Círculo --}}
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $currentStep > ($index + 1) ? 'bg-teal-600 text-white' : ($currentStep == ($index + 1) ? 'bg-teal-500 text-white ring-4 ring-teal-100' : 'bg-gray-200 text-gray-500') }}">
                                @if($currentStep > ($index + 1))
                                    <i class='bx bx-check text-xl'></i>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            {{-- Texto --}}
                            <span class="text-xs font-bold mt-2 uppercase tracking-wider absolute top-12 whitespace-nowrap {{ $currentStep == ($index + 1) ? 'text-teal-700' : 'text-gray-500' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="guardar" class="space-y-6">
        
        {{-- SECCIÓN 1: BUSCADOR DE CÉDULA (Siempre visible) --}}
        <div class="bg-slate-50 rounded-xl border border-gray-200 p-6 mt-6 shadow-sm">
            <x-input-label value="Documento de Identidad *" class="text-sm font-bold text-gray-700 uppercase mb-2" />
            <div class="flex flex-col lg:flex-row mb-2 gap-2 lg:gap-0">
                <select wire:model="nacionalidad_id" class="rounded-md lg:rounded-r-none lg:rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-white w-full lg:w-24" @if($mostrarFormulario) disabled @endif>
                    <option value="">Nac.</option>
                    @foreach($nacionalidad_collection as $nacionalidad)
                        <option value="{{ $nacionalidad->id }}">{{ $nacionalidad->id === 1 ? 'V' : 'E' }}</option>
                    @endforeach
                </select>
                
                <x-text-input wire:model="cedula" wire:keydown.enter.prevent="buscarPersona" maxlength="11" type="text" class="rounded-md lg:rounded-none block w-full" placeholder="Ej: 12345678" :disabled="$mostrarFormulario" />
                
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

        {{-- SECCIÓN 2: FORMULARIO DESPLEGABLE (Oculto hasta buscar) --}}
        @if($mostrarFormulario)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 sm:p-8">
                    
                    {{-- PASO 1: DATOS PERSONALES --}}
                    @if($currentStep == 1)
                        <div x-data="{ mostrarOpcionales: false }" x-transition.opacity>
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-circle mr-2 text-teal-600'></i>1. Datos Básicos</h3>
                            
                            {{-- DATOS OBLIGATORIOS --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                
                                <div class="col-span-1 md:col-span-2 mb-2">
                                    <x-input-label value="Foto de Perfil (Opcional)" />
                                    <div class="mt-2 flex items-center space-x-6">
                                        
                                        <div class="shrink-0 h-24 w-24 bg-gray-100 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden">
                                            @if ($foto_perfil)
                                                {{-- 1. Si el usuario seleccionó una foto NUEVA ahorita --}}
                                                <img src="{{ $foto_perfil->temporaryUrl() }}" class="h-full w-full object-cover">
                                            @elseif ($foto_perfil_existente)
                                                {{-- 2. Si la persona YA EXISTE y tiene foto en BD --}}
                                                <img src="{{ Storage::url($foto_perfil_existente) }}" class="h-full w-full object-cover">
                                            @else
                                                {{-- 3. Si no hay nada, muestra tu ícono por defecto --}}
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

                                {{-- DISCIPLINA CON BUSCADOR --}}
                                <div class="col-span-1 md:col-span-2">
                                    <div class="flex justify-between items-center mb-1">
                                        <x-input-label value="Disciplina Deportiva Principal *" class="mb-0" />
                                        <button type="button" wire:click="$dispatch('abrir-modal-disciplina')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                            <i class='bx bx-plus mr-1'></i> Nueva Disciplina
                                        </button>
                                    </div>
                                    <div class="border border-gray-300 rounded-md bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden">
                                        <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                                            <i class='bx bx-search text-gray-400 text-lg'></i>
                                            <input wire:model.live.debounce.300ms="searchDisciplina" type="text" class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2" placeholder="Filtrar disciplinas..." />
                                        </div>
                                        <select wire:model="disciplina_id" class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5">
                                            <option value="">Seleccione una disciplina...</option>
                                            @foreach($this->disciplinasFiltradas as $disc) 
                                                <option value="{{ $disc->id }}">{{ strtoupper($disc->nombre_disciplina) }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                                </div>

                                {{-- ACCESO AL SISTEMA --}}
                                <div class="col-span-1 md:col-span-2 pt-4 border-t border-gray-100 mt-2">
                                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-laptop text-teal-600 mr-2'></i>Acceso al Sistema Web</h4>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 hover:border-teal-300 transition-colors">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" wire:model="crearUsuario" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500 w-5 h-5">
                                            <div class="ml-3">
                                                <span class="block font-bold text-slate-800">Otorgar acceso al sistema (Rol: Entrenador)</span>
                                                <span class="block text-sm text-gray-600">Se creará un usuario con permisos técnicos. Su contraseña temporal será su número de cédula.</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- BOTÓN DESPLEGABLE OPCIONALES --}}
                            <div class="mt-8 mb-4 flex justify-center border-t border-gray-100 pt-6">
                                <button type="button" @click="mostrarOpcionales = !mostrarOpcionales" class="text-teal-700 hover:text-teal-900 font-medium text-sm flex items-center bg-teal-50 hover:bg-teal-100 px-6 py-2.5 rounded-full transition-all border border-teal-100 shadow-sm">
                                    <span x-text="mostrarOpcionales ? 'Ocultar campos opcionales' : 'Añadir datos de contacto y demografía (Opcional)'"></span>
                                    <i class='bx text-xl ml-2' :class="mostrarOpcionales ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
                                </button>
                            </div>

                            {{-- DATOS OPCIONALES --}}
                            <div x-show="mostrarOpcionales" x-transition.duration.300ms style="display: none;">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-xl border border-slate-200">
                                    
                                    <div class="col-span-1 md:col-span-2">
                                        <x-input-label value="Correo Electrónico" />
                                        <x-text-input wire:model="correo" type="email" class="block mt-1 w-full bg-white" />
                                        <x-input-error :messages="$errors->get('correo')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label value="Fecha de Nacimiento" />
                                        <x-text-input wire:model="fecha_nacimiento" type="date" class="block mt-1 w-full bg-white" />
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
                                        <x-input-label value="Número de Teléfono" />
                                        <div class="flex mt-1">
                                            <select wire:model="prefijo_id" class="rounded-l-md border-gray-300 shadow-sm bg-white">
                                                <option value="">Op.</option>
                                                @foreach($prefijo_collection as $pre) <option value="{{ $pre->id }}">0{{ $pre->codigo_operadora }}</option> @endforeach
                                            </select>
                                            <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full bg-white" />
                                        </div>
                                        <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                                    </div>
                                    
                                    {{-- COMUNIDAD CON COMPONENTE --}}
                                    <div class="col-span-1">
                                        <div class="flex justify-between items-center mb-1">
                                            <x-input-label value="Comunidad o Sector" class="mb-0" />
                                            <button type="button" wire:click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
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
                                                    <option value="{{ $comunidad->id }}">{{ $comunidad->comunidad }} - {{$comunidad->parroquia->parroquia}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-input-error :messages="$errors->get('comunidad_id')" class="mt-2" />
                                    </div>

                                    <div class="col-span-1">
                                        <x-input-label for="direccion" value="Dirección Específica" />
                                        <textarea wire:model="direccion" maxlength="150" id="direccion" class="block mt-1 w-full h-[88px] pt-2 align-top rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Ej: Calle 3, Casa Nro 4..." style="max-height: 150px; max-width: 100%;"></textarea>
                                        <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- PASO 2: PERFIL PROFESIONAL --}}
                    @if($currentStep == 2)
                        <div x-data x-transition.opacity>
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="text-lg font-bold text-gray-800"><i class='bx bx-medal mr-2 text-teal-600'></i>2. Perfil Profesional</h3>
                                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded border border-gray-200">Opcional</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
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
                                    <p class="text-xs text-gray-500 mb-2">Avales técnicos o académicos que posee (separados por coma).</p>
                                    <textarea wire:model="certificaciones" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 bg-white"></textarea>
                                    <x-input-error :messages="$errors->get('certificaciones')" class="mt-2" />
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
                        @if($currentStep < $totalSteps)
                            <button type="button" wire:click="nextStep" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded-lg font-medium transition flex items-center shadow-sm">
                                Siguiente Paso <i class='bx bx-chevron-right ml-1 text-lg'></i>
                            </button>
                        @endif
                        
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar">
                            <span wire:loading.remove wire:target="guardar">
                                <i class='bx bx-save mr-2'></i> @if($currentStep == 1) Guardar Rápido @else Finalizar Registro @endif
                            </span>
                            <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </form>

    <livewire:components.modals.create-comunidades />
    <livewire:components.modals.create-disciplinas />
    <livewire:components.modals.confirmar-salida />

</div>