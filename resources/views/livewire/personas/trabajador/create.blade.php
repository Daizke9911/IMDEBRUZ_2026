<div class="max-w-4xl mx-auto">
    
    <livewire:components.modals.create-cargos />
    <livewire:components.modals.create-comunidades />
    <livewire:components.modals.confirmar-salida />

    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Registrar Nuevo Trabajador</h2>
                <p class="text-sm text-gray-500 mt-1">La contraseña temporal será el número de cédula del trabajador.</p>
            </div>
        </div>
        <button wire:click="verificarSalida" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <form wire:submit="guardar">
        
        {{-- SECCIÓN 1: BUSCADOR DE CÉDULA --}}
        <div class="bg-slate-50 border border-gray-200 p-6 mt-6 {{ $mostrarFormulario ? 'rounded-t-xl' : 'rounded-xl'}}">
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
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md">
                    <div class="flex items-center">
                        <i class='bx bx-info-circle text-blue-500 text-2xl mr-3'></i>
                        <p class="text-sm text-blue-800 font-medium pt-0.5">{{ $mensajeBusqueda }}</p>
                    </div>
                </div>
            @elseif($tipoMensaje === 'success')
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md">
                    <div class="flex items-center">
                        <i class='bx bx-check-circle text-emerald-500 text-2xl mr-3'></i>
                        <p class="text-sm text-emerald-800 font-medium pt-0.5">{{ $mensajeBusqueda }}</p>
                    </div>
                </div>
            @endif
            <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
            <x-input-error :messages="$errors->get('nacionalidad_id')" class="mt-2" />
        </div>

        {{-- SECCIÓN 2: FORMULARIO --}}
        @if($mostrarFormulario)
            <div x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
                <div class="bg-white rounded-b-xl shadow-sm border border-gray-200 p-6 mb-6">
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
                                        <input type="file" wire:model="foto_perfil" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-colors cursor-pointer" />
                                    </label>
                                    <x-input-error :messages="$errors->get('foto_perfil')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="nombre" value="Nombres" />
                            <x-text-input wire:model="nombre" id="nombre" type="text" class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="apellido" value="Apellidos" />
                            <x-text-input wire:model="apellido" id="apellido" type="text" class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('apellido')" class="mt-2" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <x-input-label for="correo" value="Correo Electrónico" />
                            <x-text-input wire:model="correo" id="correo" type="email" class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('correo')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="fecha_nacimiento" value="Fecha de Nacimiento" />
                            <x-text-input wire:model="fecha_nacimiento" id="fecha_nacimiento" type="date" class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="genero" value="Género" />
                            <select wire:model="genero_id" id="genero" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                <option value="">Seleccione un género</option>
                                @foreach($genero_collection as $genero)
                                    <option value="{{ $genero->id }}">{{ $genero->descripcion }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('genero_id')" class="mt-2" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <x-input-label value="Número de Teléfono" />
                            <div class="flex mt-1">
                                <select wire:model="prefijo_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                    <option value="">Op.</option>
                                    @foreach($prefijo_collection as $prefijo)
                                        <option value="{{ $prefijo->id }}">0{{ $prefijo->codigo_operadora }}</option>
                                    @endforeach
                                </select>
                                <x-text-input wire:model="telefono" type="text" maxlength="8" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                            </div>
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>

                        {{-- COMUNIDAD CON COMPONENTE --}}
                        <div class="col-span-1">
                            <div class="flex justify-between items-center mb-1">
                                <x-input-label value="Comunidad o Sector" class="mb-0" />
                                <button type="button" x-data @click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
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
                            <x-text-input wire:model="direccion" id="direccion" type="text" class="block mt-1 w-full py-3 align-top" placeholder="Ej: Casa Nro 4..." />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex items-center">
                                <i class="bx bx-briefcase text-4xl text-blue-400 bg-white rounded-full p-1 border-2 border-blue-500 mr-2"></i>
                                <h3 class="text-lg font-bold text-slate-800">Datos Laborales</h3>
                            </div>

                            {{-- CARGO CON COMPONENTE --}}
                            <div class="col-span-1 md:col-span-2">
                                <div class="flex justify-between items-center mb-1">
                                    <x-input-label value="Cargo / Puesto de Trabajo *" class="mb-0" />
                                    <button type="button" x-data @click="$dispatch('abrir-modal-cargo')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Nuevo Cargo
                                    </button>
                                </div>
                                
                                <x-select-search 
                                    wire:model="cargo_id" 
                                    :options="$this->cargosFiltrados->map(fn($c) => ['id' => $c->id, 'nombre' => $c->nombre_cargo])" 
                                    placeholder="Seleccione un cargo..."
                                    searchPlaceholder="Buscar cargo..."
                                    color="teal" 
                                    wire:key="select-cargo-{{ count($this->cargosFiltrados) }}"
                                />
                                <x-input-error :messages="$errors->get('cargo_id')" class="mt-2" />
                            </div>

                            <div class="col-span-1 md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="crearUsuario" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500 w-5 h-5">
                                    <div class="ml-3">
                                        <span class="block font-medium text-slate-700">Otorgar acceso administrativo al sistema</span>
                                        <span class="block text-sm text-gray-500">Se creará un usuario con rol de Administrador. Su contraseña temporal será su número de cédula con un máximo de 2 días para iniciar sesión.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100 mt-6">
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2'></i> Confirmar y Registrar</span>
                                <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                            </button> 
                        </div>
                    </div>
                </div>
            @endif
    </form>

</div>