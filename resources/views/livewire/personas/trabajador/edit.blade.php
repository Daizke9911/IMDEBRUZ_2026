<div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">

    <livewire:components.modals.create-cargos />
    <livewire:components.modals.create-comunidades />

    <div x-show="open" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-gray-100">
                
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800" id="modal-title">Editar Trabajador</h3>
                    <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                <form wire:submit="actualizar">
                    <div class="px-6 py-4">
                        
                        <div class="flex flex-col items-center pb-6 mb-4 border-b border-gray-100">
                            <x-input-label value="Foto de Perfil" class="mb-2 w-full text-left" />
                            
                            <div class="flex items-center space-x-6 w-full">
                                <div class="relative group">
                                    <div class="h-24 w-24 rounded-full border-2 border-teal-500 p-1 object-cover overflow-hidden bg-gray-100">
                                        @if ($foto_perfil_nueva)
                                            <img src="{{ $foto_perfil_nueva->temporaryUrl() }}" class="h-full w-full rounded-full object-cover">
                                        @elseif ($foto_perfil)
                                            <img src="{{ asset('storage/' . $foto_perfil) }}" class="h-full w-full rounded-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center bg-gray-200">
                                                <i class='bx bx-user text-4xl text-gray-400'></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div wire:loading wire:target="foto_perfil_nueva" class="absolute inset-0 bg-white/50 flex items-center justify-center rounded-full">
                                        <i class='bx bx-loader-alt animate-spin text-teal-600 text-2xl'></i>
                                    </div>
                                </div>

                                <div class="flex-1">
                                    <label class="block">
                                        <input type="file" wire:model="foto_perfil_nueva" accept="image/*"
                                            class="block w-full text-sm text-slate-500
                                            file:mr-4 file:py-2 file:px-4
                                            file:rounded-full file:border-0
                                            file:text-sm file:font-semibold
                                            file:bg-teal-50 file:text-teal-700
                                            hover:file:bg-teal-100 transition-colors
                                            cursor-pointer" />
                                    </label>
                                    <p class="mt-2 text-xs text-gray-500">Puedes subir una nueva foto para reemplazar la actual (JPG, PNG, máx 2MB).</p>
                                    <x-input-error :messages="$errors->get('foto_perfil_nueva')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                                <x-input-label value="Documento de Identidad" />
                                <div class="flex mt-1">
                                    <select wire:model="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                        <option value="">Nac.</option>
                                        @foreach($nacionalidad_collection as $nacionalidad)
                                            <option value="{{ $nacionalidad->id }}">{{ $nacionalidad->id === 1 ? 'V' : 'E' }}</option>
                                        @endforeach
                                    </select>
                                    <x-text-input wire:model="cedula" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                                </div>
                                <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                                <x-input-error :messages="$errors->get('nacionalidad_id')" class="mt-2" />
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
                                        <option value="{{ $genero->id }}">{{ ucfirst($genero->descripcion) }}</option>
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
                                    <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                                </div>
                                <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                                <x-input-error :messages="$errors->get('prefijo_id')" class="mt-2" />
                            </div>

                            {{-- COMUNIDAD CON COMPONENTE --}}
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
                                <x-text-input wire:model="direccion" id="direccion" type="text" class="block mt-1 w-full py-3 align-top" placeholder="Ej: Casa Nro 4..." />
                                <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                            </div>

                            {{-- DATOS LABORALES (CARGO SELECT CON COMPONENTE) --}}
                            <div class="col-span-1 md:col-span-2 pt-4 border-t border-gray-100">
                                <h3 class="text-md font-bold text-slate-800 mb-3">Datos Laborales</h3>
                                
                                <div class="flex justify-between items-center mb-1">
                                    <x-input-label value="Cargo / Puesto de Trabajo *" class="mb-0" />
                                    <button type="button" wire:click="$dispatch('abrir-modal-cargo')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                                        <i class='bx bx-plus mr-1'></i> Nuevo Cargo
                                    </button>
                                </div>
                                
                                <x-select-search 
                                    wire:model="cargo_id" 
                                    :options="$this->cargosFiltrados->map(fn($c) => ['id' => $c->id, 'nombre' => ucfirst($c->nombre_cargo)])" 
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
                                        <span class="block text-sm text-gray-500">Se creará un usuario con rol de Administrador. Su contraseña temporal será su número de cédula.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100 mt-6">
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="actualizar"><i class='bx bx-save mr-2'></i> Guardar Cambios</span>
                                <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                            </button> 
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>