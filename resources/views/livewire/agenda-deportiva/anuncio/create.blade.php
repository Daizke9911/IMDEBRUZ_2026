<div class="min-h-screen pb-12 pt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Nuevo Anuncio</h2>
                    <p class="text-sm text-gray-500 mt-1">Crea y previsualiza el comunicado.</p>
                </div>
            </div>
            {{-- Si hay una URL original válida, mostramos el botón --}}
            <a href="{{ route('agenda-deportiva.anuncio.index') }}" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <form wire:submit.prevent="guardar" class="lg:col-span-7 space-y-6">
                
                <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="text-base font-semibold text-gray-900 mb-5 pb-3 border-b border-gray-100">
                        Detalles del Comunicado
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Título del anuncio</label>
                            <input type="text" wire:model.live.debounce.500ms="titulo" 
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" 
                                placeholder="Ej. Actualización importante del sistema">
                            @error('titulo') <span class="text-red-500 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Mensaje</label>
                            <textarea wire:model.live.debounce.500ms="descripcion" rows="4" 
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors resize-y" 
                                placeholder="Redacta el contenido detallado aquí..."></textarea>
                            @error('descripcion') <span class="text-red-500 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="text-base font-semibold text-gray-900 mb-5 pb-3 border-b border-gray-100">
                        Configuración
                    </h3>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Tipo de alerta</label>
                        <div class="grid grid-cols-3 gap-3 sm:gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" wire:model.live="tipo" value="info" class="peer sr-only">
                                <div class="px-3 py-3 sm:py-4 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-1 peer-checked:ring-blue-500 transition-all text-center">
                                    <i class='bx bx-info-circle text-2xl text-blue-500 mb-1'></i>
                                    <p class="text-xs font-medium text-gray-600 peer-checked:text-blue-700">Información</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" wire:model.live="tipo" value="advertencia" class="peer sr-only">
                                <div class="px-3 py-3 sm:py-4 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:ring-1 peer-checked:ring-yellow-500 transition-all text-center">
                                    <i class='bx bx-error text-2xl text-yellow-500 mb-1'></i>
                                    <p class="text-xs font-medium text-gray-600 peer-checked:text-yellow-700">Advertencia</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" wire:model.live="tipo" value="exito" class="peer sr-only">
                                <div class="px-3 py-3 sm:py-4 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:ring-1 peer-checked:ring-green-500 transition-all text-center">
                                    <i class='bx bx-check-shield text-2xl text-green-500 mb-1'></i>
                                    <p class="text-xs font-medium text-gray-600 peer-checked:text-green-700">Éxito</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha límite (Opcional)</label>
                            <x-date-picker-wheel 
                                wireModel="expira_el" 
                                name="expira_el"
                                yearStart="2020" 
                                yearEnd="2130" 
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Enlace del botón (Opcional)</label>
                            <input type="url" wire:model.live.debounce.500ms="url_accion" placeholder="https://..." class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <span class="block text-sm font-medium text-gray-900">Anuncio Activo</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Será visible en el sistema inmediatamente.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model.live="esta_activo" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-sm"
                     x-data="{ isUploading: false, progress: 0 }"
                     x-on:livewire-upload-start="isUploading = true"
                     x-on:livewire-upload-finish="isUploading = false"
                     x-on:livewire-upload-error="isUploading = false"
                     x-on:livewire-upload-progress="progress = $event.detail.progress">
                    
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Imagen Destacada</span>
                        <span class="text-xs font-normal text-gray-400 bg-gray-100 px-2 py-0.5 rounded">Opcional</span>
                    </h3>

                    <div class="relative border border-dashed border-gray-300 hover:border-gray-400 rounded-lg bg-gray-50/50 transition-colors p-8 flex flex-col items-center justify-center text-center">
                        <input type="file" wire:model="imagen" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                        
                        <i class='bx bx-image text-3xl text-gray-400 mb-2'></i>
                        <p class="text-sm font-medium text-gray-700">Haz clic o arrastra un archivo</p>
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG hasta 2MB</p>
                    </div>

                    <div x-show="isUploading" class="mt-4" style="display: none;">
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div class="bg-blue-500 h-1.5 rounded-full transition-all duration-300" x-bind:style="`width: ${progress}%`"></div>
                        </div>
                    </div>
                    @error('imagen') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('agenda-deportiva.anuncio.index') }}" wire:navigate class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 shadow-sm transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition-colors flex items-center" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="guardar">Guardar anuncio</span>
                        <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                    </button>
                </div>

            </form>

            <div class="lg:col-span-5 hidden lg:block sticky top-8">
                <div class="mb-3 flex items-center text-gray-500">
                    <i class='bx bx-show mr-2 text-lg'></i>
                    <span class="text-sm font-medium uppercase tracking-wider">Vista Previa</span>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                    
                    <div class="h-48 w-full relative bg-gray-100 flex-shrink-0 border-b border-gray-100">
                        @if($imagen)
                            <img src="{{ $imagen->temporaryUrl() }}" class="w-full h-full object-cover">
                            <button type="button" wire:click="$set('imagen', null)" class="absolute top-2 left-2 bg-white/90 text-red-600 p-1.5 rounded-md shadow-sm hover:bg-red-50 transition-colors z-20 border border-gray-200">
                                <i class='bx bx-trash text-sm'></i>
                            </button>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                <i class='bx bx-image text-4xl mb-1 opacity-40'></i>
                                <span class="text-xs font-medium opacity-60">Sin imagen</span>
                            </div>
                        @endif

                        <div class="absolute top-3 right-3 z-10">
                            @if($esta_activo)
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-md uppercase tracking-wide border border-green-200">Activo</span>
                            @else
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md uppercase tracking-wide border border-gray-200">Inactivo</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-grow">
                        <div class="mb-3">
                            @if($tipo === 'info')
                                <span class="text-[11px] font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-2 py-0.5 rounded-md">Información</span>
                            @elseif($tipo === 'advertencia')
                                <span class="text-[11px] font-semibold text-yellow-700 bg-yellow-50 border border-yellow-100 px-2 py-0.5 rounded-md">Advertencia</span>
                            @elseif($tipo === 'exito')
                                <span class="text-[11px] font-semibold text-green-700 bg-green-50 border border-green-100 px-2 py-0.5 rounded-md">Éxito</span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-gray-900 leading-tight mb-2 break-words">
                            {{ $titulo ?: 'Título del anuncio' }}
                        </h3>
                        
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-grow break-words">
                            {{ $descripcion ?: 'La descripción de tu anuncio aparecerá aquí...' }}
                        </p>

                        @if($expira_el)
                            <div class="text-xs text-gray-500 mb-4 flex items-center font-medium">
                                <i class='bx bx-time-five mr-1.5'></i>
                                Expira: {{ \Carbon\Carbon::parse($expira_el)->format('d/m/Y h:i A') }}
                            </div>
                        @endif

                        <div class="pt-4 border-t border-gray-100 flex justify-between items-center mt-auto">
                            <div>
                                @if($url_accion)
                                    <span class="flex items-center text-sm font-medium text-blue-600">
                                        Enlace <i class='bx bx-link-external ml-1'></i>
                                    </span>
                                @else
                                    <span class="text-sm text-gray-300"><i class='bx bx-link'></i></span>
                                @endif
                            </div>
                            <div class="flex space-x-1 opacity-40">
                                <span class="p-1.5"><i class='bx bx-edit text-lg'></i></span>
                                <span class="p-1.5"><i class='bx bx-trash text-lg'></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>