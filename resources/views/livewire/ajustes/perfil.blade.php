<x-ajustes-layout active="perfil">
    
    <!-- Agregamos x-data para manejar el estado del modal -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ modalImagen: false }" @keydown.escape.window="modalImagen = false">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <i class='bx bxs-user-detail text-2xl text-teal-600 mr-3'></i>
                <h3 class="text-lg font-bold text-gray-800">Información Personal</h3>
            </div>
            <span class="bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full border border-teal-200 uppercase tracking-wider">
                {{ $cargo }}
            </span>
        </div>

        <form wire:submit.prevent="actualizarPerfil" class="p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="col-span-1 md:col-span-2 flex items-center space-x-6 mb-4">
                    <!-- Ajustes en el contenedor de la imagen -->
                    <div class="relative group shrink-0">
                        <div class="h-24 w-24 rounded-full border-2 border-teal-500 p-0.5 object-cover overflow-hidden bg-gray-50 shadow-sm {{ ($foto_perfil_nueva || $foto_perfil) ? 'cursor-pointer hover:scale-105 transition-transform duration-300 ring-2 ring-transparent hover:ring-teal-300' : '' }}"
                             @if($foto_perfil_nueva || $foto_perfil) @click="modalImagen = true" title="Ver foto ampliada" @endif>
                            
                            @if ($foto_perfil_nueva) 
                                <img src="{{ $foto_perfil_nueva->temporaryUrl() }}" class="h-full w-full rounded-full object-cover">
                            @elseif ($foto_perfil) 
                                <img src="{{ asset('storage/' . $foto_perfil) }}" class="h-full w-full rounded-full object-cover">
                            @else 
                                <div class="h-full w-full flex items-center justify-center">
                                    <i class='bx bx-user text-4xl text-gray-300'></i>
                                </div> 
                            @endif
                        </div>
                        <div wire:loading wire:target="foto_perfil_nueva" class="absolute inset-0 bg-white/60 flex items-center justify-center rounded-full">
                            <i class='bx bx-loader-alt animate-spin text-teal-600 text-3xl'></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-gray-700 mb-1">Foto de Perfil</h4>
                        <input type="file" wire:model="foto_perfil_nueva" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer" />
                        <x-input-error :messages="$errors->get('foto_perfil_nueva')" class="mt-2" />
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-input-label value="Documento de Identidad" />
                    <x-text-input type="text" value="{{ $cedula_completa }}" class="block mt-1 w-full bg-gray-100 text-gray-500 cursor-not-allowed" disabled />
                    <p class="text-[11px] text-gray-400 mt-1"><i class='bx bx-lock-alt'></i> Este dato es inmodificable. Contacte al director si requiere corrección.</p>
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
                
                <div class="col-span-1 md:col-span-2 mt-4 pt-4 border-t border-gray-100">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-contact mr-1 text-teal-600'></i> Datos de Contacto</h4>
                </div>

                <div class="col-span-1">
                    <x-input-label value="Correo Electrónico *" />
                    <x-text-input wire:model="correo" type="email" class="block mt-1 w-full" />
                    <x-input-error :messages="$errors->get('correo')" class="mt-2" />
                </div>
                
                <div class="col-span-1">
                    <x-input-label value="Teléfono Móvil" />
                    <div class="flex mt-1">
                        <select wire:model="prefijo_id" class="rounded-l-md border-gray-300 shadow-sm bg-gray-50">
                            <option value="">Op.</option>
                            @foreach($prefijo_collection as $pre) <option value="{{ $pre->id }}">{{ $pre->codigo_operadora }}</option> @endforeach
                        </select>
                        <x-text-input wire:model="telefono" type="text" class="rounded-l-none block w-full" />
                    </div>
                    <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                </div>
                
                <div class="col-span-1 md:col-span-2">
                    <x-input-label value="Dirección de Residencia" />
                    <x-text-input wire:model="direccion" type="text" class="block mt-1 w-full" />
                    <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                </div>

            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="actualizarPerfil, foto_perfil_nueva">
                    <span wire:loading.remove wire:target="actualizarPerfil"><i class='bx bx-save mr-2'></i> Guardar Cambios</span>
                    <span wire:loading wire:target="actualizarPerfil"><i class='bx bx-loader-alt animate-spin mr-2'></i> Actualizando...</span>
                </button>
            </div>
            
        </form>

        {{-- MODAL PARA VER IMAGEN EXPANDIDA --}}
        @if ($foto_perfil_nueva || $foto_perfil)
            <template x-teleport="body">
                <div x-show="modalImagen" 
                     style="display: none;"
                     class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                     
                    <!-- Botón de cerrar -->
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex absolute top-[calc(37px)] right-20 items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                            ESC
                        </span>
                        <button @click="modalImagen = false" class="absolute top-6 right-6 text-white hover:text-teal-400 transition transform hover:scale-110 focus:outline-none">
                            <i class='bx bx-x text-5xl'></i>
                        </button>
                    </div>
    
                    <!-- Imagen agrandada -->
                    <img @click.outside="modalImagen = false" 
                         @keydown.window.escape="modalImagen = false"
                         src="{{ $foto_perfil_nueva ? $foto_perfil_nueva->temporaryUrl() : asset('storage/' . $foto_perfil) }}" 
                         alt="Foto de Perfil" 
                         class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl ring-4 ring-white/10"
                         x-show="modalImagen"
                         x-transition:enter="transition ease-out duration-300 delay-75"
                         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95">
                </div>
            </template>
        @endif

    </div>

</x-ajustes-layout>