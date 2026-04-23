<div class="max-w-4xl mx-auto py-8 px-4">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registro de Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">Creación del perfil técnico y profesional paso a paso.</p>
        </div>
        <a href="{{ route('personas.entrenadores.index') }}" class="text-gray-500 hover:text-gray-700 transition flex items-center" wire:navigate>
            <i class='bx bx-arrow-back mr-1'></i> Volver
        </a>
    </div>

    {{-- STEPPER DE PROGRESO (BUG VISUAL REPARADO) --}}
    <div class="mb-12 max-w-sm mx-auto relative">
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="p-6 sm:p-8">
            
            {{-- PASO 1: DATOS PERSONALES --}}
            @if($currentStep == 1)
                <div x-data="{ mostrarOpcionales: false }" x-transition.opacity>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class='bx bx-user-circle mr-2 text-teal-600'></i>1. Datos Básicos</h3>
                    
                    {{-- DATOS OBLIGATORIOS --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1 md:col-span-2 mb-2">
                            <x-input-label value="Foto de Perfil (Opcional)" />
                            <div class="mt-2 flex items-center space-x-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                                <div class="shrink-0 h-20 w-20 bg-white rounded-full border-2 border-teal-500 p-0.5 flex items-center justify-center overflow-hidden">
                                    @if ($foto_perfil) <img src="{{ $foto_perfil->temporaryUrl() }}" class="h-full w-full object-cover rounded-full">
                                    @else <i class='bx bx-user text-3xl text-gray-300'></i> @endif
                                </div>
                                <div class="flex-1">
                                    <input type="file" wire:model="foto_perfil" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer" />
                                    <x-input-error :messages="$errors->get('foto_perfil')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <x-input-label value="Documento de Identidad *" />
                            <div class="flex mt-1">
                                <select wire:model="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                    <option value="">Nac.</option>
                                    @foreach($nacionalidad_collection as $nac) <option value="{{ $nac->id }}">{{ strtoupper($nac->nombre_nacionalidad) }}</option> @endforeach
                                </select>
                                <x-text-input wire:model.blur="cedula" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                            </div>
                            <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                            @if($personaExiste) <span class="text-xs text-sky-600 font-medium mt-1 inline-block"><i class='bx bx-info-circle'></i> Datos autocompletados desde el sistema.</span> @endif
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

                        <div class="col-span-1 md:col-span-2">
                            <x-input-label value="Disciplina Deportiva Principal" />
                            <select wire:model="disciplina_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500">
                                <option value="">Seleccione...</option>
                                @foreach($disciplina_collection as $disc) 
                                    <option value="{{ $disc->id }}">{{ strtoupper($disc->nombre_disciplina) }}</option> 
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                        </div>

                        {{-- SECCIÓN DE CREACIÓN DE CUENTA DE USUARIO (Movido al Paso 1) --}}
                        <div class="col-span-1 md:col-span-2 pt-4 border-t border-gray-100 mt-2">
                            <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-laptop text-teal-600 mr-2'></i>Acceso al Sistema Web</h4>
                            
                            @if(!empty($cedula))
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 hover:border-teal-300 transition-colors">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="crearUsuario" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500 w-5 h-5">
                                        <div class="ml-3">
                                            <span class="block font-bold text-slate-800">Otorgar acceso al sistema (Rol: Entrenador)</span>
                                            <span class="block text-sm text-gray-600">Se creará un usuario con permisos técnicos. Su contraseña temporal será su número de cédula.</span>
                                        </div>
                                    </label>
                                </div>
                            @else
                                <div class="bg-amber-50 p-4 rounded-lg border border-amber-200 flex items-start">
                                    <i class='bx bx-info-circle text-amber-500 text-xl mr-3 mt-0.5'></i>
                                    <div>
                                        <span class="block font-bold text-amber-800">No es posible otorgar acceso en este momento</span>
                                        <span class="block text-sm text-amber-700 mt-1">
                                            El entrenador debe tener un número de cédula válido ingresado arriba para usarlo como credencial.
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- BOTÓN DESPLEGABLE PARA DATOS OPCIONALES --}}
                    <div class="mt-8 mb-4 flex justify-center border-t border-gray-100 pt-6">
                        <button type="button" @click="mostrarOpcionales = !mostrarOpcionales" class="text-teal-700 hover:text-teal-900 font-medium text-sm flex items-center bg-teal-50 hover:bg-teal-100 px-6 py-2.5 rounded-full transition-all border border-teal-100 shadow-sm">
                            <span x-text="mostrarOpcionales ? 'Ocultar campos opcionales' : 'Añadir datos de contacto y demografía (Opcional)'"></span>
                            <i class='bx text-xl ml-2' :class="mostrarOpcionales ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
                        </button>
                    </div>

                    {{-- CONTENEDOR DE DATOS OPCIONALES --}}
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
                                        @foreach($prefijo_collection as $pre) <option value="{{ $pre->id }}">{{ $pre->codigo_operadora }}</option> @endforeach
                                    </select>
                                    <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full bg-white" />
                                </div>
                                <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                            </div>
                            
                            <div class="col-span-1 md:col-span-2">
                                <x-input-label value="Dirección" />
                                <x-text-input wire:model="direccion" type="text" class="block mt-1 w-full bg-white" />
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
                
                {{-- Botón de Guardar SIEMPRE VISIBLE --}}
                <button type="button" wire:click="guardar" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar">
                    <span wire:loading.remove wire:target="guardar">
                        <i class='bx bx-save mr-2'></i> @if($currentStep == 1) Guardar Rápido @else Finalizar Registro @endif
                    </span>
                    <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                </button>
            </div>
        </div>

    </div>
</div>