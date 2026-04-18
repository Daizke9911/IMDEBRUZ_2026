
<div class="max-w-4xl mx-auto py-8 px-4">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Nuevo Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">La contraseña temporal será el número de cédula del usuario.</p>
        </div>
        <a href="{{ route('personas.entrenadores.index') }}" class="text-gray-500 hover:text-gray-700 transition" wire:navigate>
            <i class='bx bx-arrow-back mr-1'></i> Volver
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form wire:submit="guardar" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2 mb-6">
                    <x-input-label value="Foto de Perfil (Opcional)" />
                    
                    <div class="mt-2 flex items-center space-x-6">
                        <div class="shrink-0 h-24 w-24 bg-gray-100 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden">
                            @if ($foto_perfil)
                                <img src="{{ $foto_perfil->temporaryUrl() }}" class="h-full w-full object-cover">
                            @else
                                <i class='bx bx-user text-4xl text-gray-400'></i>
                            @endif
                        </div>

                        <div>
                            <label class="block">
                                <span class="sr-only">Elegir foto de perfil</span>
                                <input type="file" wire:model="foto_perfil" accept="image/*"
                                    class="block w-full text-sm text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-teal-50 file:text-teal-700
                                    hover:file:bg-teal-100 transition-colors
                                    cursor-pointer" />
                            </label>
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG o JPEG (Max. 2MB)</p>
                            <x-input-error :messages="$errors->get('foto_perfil')" class="mt-2" />
                        </div>
                        
                        <div wire:loading wire:target="foto_perfil" class="text-sm text-teal-600 font-medium flex items-center">
                            <i class='bx bx-loader-alt animate-spin mr-1'></i> Procesando imagen...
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
                            <option value="">Operadora</option>
                            @foreach($prefijo_collection as $prefijo)
                                <option value="{{ $prefijo->id }}">{{ $prefijo->codigo_operadora }}</option>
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
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-medium transition flex items-center" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="guardar">Registrar Entrenador</span>
                    <span wire:loading wire:target="guardar">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>