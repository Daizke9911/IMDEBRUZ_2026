<div x-data="{ open: @entangle('modalEdit') }" x-show="open" class="relative z-[70]" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    
    <div x-show="open" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            
            <div x-show="open" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">
                
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                            <i class='bx bx-edit text-xl'></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Editar Anuncio</h3>
                    </div>
                    <button wire:click="cerrarModal" class="text-gray-400 hover:text-gray-600 transition-colors bg-gray-50 hover:bg-gray-100 p-1.5 rounded-lg">
                        <i class='bx bx-x text-2xl'></i>
                    </button>
                </div>

                <form wire:submit.prevent="actualizar">
                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Título del anuncio</label>
                                    <input type="text" wire:model="titulo" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    @error('titulo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mensaje</label>
                                    <textarea wire:model="descripcion" rows="4" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-y"></textarea>
                                    @error('descripcion') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipo</label>
                                        <select wire:model="tipo" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            <option value="info">Información</option>
                                            <option value="advertencia">Advertencia</option>
                                            <option value="exito">Éxito</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Estado</label>
                                        <select wire:model="esta_activo" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Enlace del botón (Opcional)</label>
                                    <input type="url" wire:model="url_accion" placeholder="https://..." class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>

                            <div class="space-y-5">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha límite (Opcional)</label>
                                    <input type="datetime-local" wire:model="expira_el" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Imagen Destacada</label>
                                    
                                    <div class="relative w-full h-40 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden flex items-center justify-center mb-3">
                                        @if($imagen)
                                            <img src="{{ $imagen->temporaryUrl() }}" class="w-full h-full object-cover">
                                            <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded shadow-sm">Nueva</span>
                                        @elseif($imagen_actual)
                                            <img src="{{ Storage::url($imagen_actual) }}" class="w-full h-full object-cover">
                                            <span class="absolute top-2 left-2 bg-gray-800/70 text-white text-xs font-bold px-2 py-1 rounded backdrop-blur-sm">Actual</span>
                                        @else
                                            <div class="text-center text-gray-400">
                                                <i class='bx bx-image text-3xl mb-1'></i>
                                                <p class="text-xs font-medium">Sin imagen</p>
                                            </div>
                                        @endif
                                    </div>

                                    <div x-data="{ isUploading: false, progress: 0 }"
                                         x-on:livewire-upload-start="isUploading = true"
                                         x-on:livewire-upload-finish="isUploading = false"
                                         x-on:livewire-upload-error="isUploading = false"
                                         x-on:livewire-upload-progress="progress = $event.detail.progress">
                                        
                                        <div class="flex items-center justify-center w-full">
                                            <label for="imagen-edit" class="flex flex-col items-center justify-center w-full h-12 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors">
                                                <div class="flex items-center gap-2">
                                                    <i class='bx bx-upload text-gray-500'></i>
                                                    <p class="text-sm text-gray-600 font-medium"><span class="text-blue-600 font-semibold">Haz clic</span> para cambiar la imagen</p>
                                                </div>
                                                <input id="imagen-edit" wire:model="imagen" type="file" class="hidden" accept="image/*" />
                                            </label>
                                        </div>

                                        <div x-show="isUploading" class="mt-2" style="display: none;">
                                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                                <div class="bg-blue-500 h-1.5 rounded-full transition-all duration-300" x-bind:style="`width: ${progress}%`"></div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('imagen') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                            </div>
                        </div>

                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100 rounded-b-2xl">
                        <button type="button" wire:click="cerrarModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 shadow-sm transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition-colors flex items-center" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="actualizar">Guardar cambios</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>