<div x-data="{ open: @entangle('abierto') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    
    <div x-show="open" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                
                <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <h3 class="text-xl font-bold text-gray-800" id="modal-title">Editar Entrenador</h3>
                        
                        {{-- Distintivo Visual del Estado del Perfil --}}
                        @if($perfil_completo)
                            <span class="px-2 py-1 text-xs font-semibold rounded-md bg-green-100 text-green-800 border border-green-200">
                                <i class='bx bx-check-shield mr-1'></i> Perfil Completo
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-md bg-amber-100 text-amber-800 border border-amber-200">
                                <i class='bx bx-error-circle mr-1'></i> Perfil Básico
                            </span>
                        @endif
                    </div>

                    <button wire:click="$set('abierto', false)" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                <form wire:submit="actualizar">
                    <div class="px-6 py-4">
                        
                        {{-- BLOQUE 1: FOTO DE PERFIL (Solo si el perfil está completo) --}}
                        @if($perfil_completo)
                            <div class="flex flex-col items-center pb-6 border-b border-gray-100 mb-6">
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
                                            <span class="sr-only">Cambiar foto</span>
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
                        @endif

                        {{-- BLOQUE 2: DATOS BÁSICOS Y EXTENDIDOS (Grid Formato) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            {{-- Siempre Visibles --}}
                            <div class="col-span-1 md:col-span-2">
                                <x-input-label value="Documento de Identidad" />
                                <div class="flex mt-1">
                                    <select wire:model="nacionalidad_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                        <option value="">Nacionalidad</option>
                                        @foreach($nacionalidad_collection as $nacionalidad)
                                            <option value="{{ $nacionalidad->id }}">{{ strtoupper($nacionalidad->nombre_nacionalidad) }}</option>
                                        @endforeach
                                    </select>
                                    <x-text-input wire:model="cedula" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                                </div>
                                <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                                <x-input-error :messages="$errors->get('nacionalidad_id')" class="mt-2" />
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
                                <x-input-label value="Disciplina Deportiva" />
                                <select wire:model="disciplina_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                    <option value="">Seleccione una disciplina...</option>
                                    @foreach($disciplina_collection as $disciplina)
                                        <option value="{{ $disciplina->id }}">{{ strtoupper($disciplina->nombre_disciplina) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                            </div>

                            {{-- Visibles solo si el perfil está completo --}}
                            @if($perfil_completo)
                                <div class="col-span-1 md:col-span-2 mt-2 pt-4 border-t border-gray-100">
                                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Información de Contacto y Personal</h4>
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
                                            <option value="{{ $genero->id }}">{{ $genero->descripcion ?? $genero->nombre_genero }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('genero_id')" class="mt-2" />
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label value="Número de Teléfono" />
                                    <div class="flex mt-1">
                                        <select wire:model="prefijo_id" class="rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                                            <option value="">Operadora</option>
                                            @foreach($prefijo_collection as $prefijo)
                                                <option value="{{ $prefijo->id }}">0{{ $prefijo->codigo_operadora }}</option>
                                            @endforeach
                                        </select>
                                        <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                                    </div>
                                    <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                                    <x-input-error :messages="$errors->get('prefijo_id')" class="mt-2" />
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label for="direccion" value="Dirección" />
                                    <x-text-input wire:model="direccion" id="direccion" type="text" class="block mt-1 w-full" />
                                    <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3 border-t border-gray-100">
                        <button type="button" wire:click="$set('abierto', false)" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors flex items-center" wire:loading.attr="disabled" wire:target="actualizar, foto_perfil_nueva">
                            <span wire:loading.remove wire:target="actualizar">Guardar Cambios</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>