<x-ajustes-layout active="configuracion">
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                <i class='bx bxs-cog text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Configuración del Sistema</h3>
                <p class="text-xs text-gray-500">Personaliza la apariencia y el comportamiento de tu entorno de trabajo.</p>
            </div>
        </div>

        <div class="p-8">
            
            <form wire:submit.prevent="guardarConfiguracion" class="space-y-8">
                
                {{-- SECCIÓN DE APARIENCIA (TEMA DE COLOR) --}}
                <div>
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                        <i class='bx bx-palette mr-2 text-teal-600'></i> Apariencia e Interfaz
                    </h4>
                    
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Color Principal del Sistema</label>
                        <p class="text-xs text-gray-500 mb-4">Elige el color que prefieras para la barra superior, acentos y botones principales. Esto solo afectará tu cuenta.</p>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4">
                            
                            @foreach($coloresDisponibles as $key => $color)
                                <button type="button" 
                                        wire:click="seleccionarColor('{{ $key }}')"
                                        class="relative flex flex-col items-center justify-center p-3 rounded-xl border-2 transition-all duration-200 {{ $tema_color === $key ? $color['border'] . ' bg-white shadow-md scale-105' : 'border-transparent bg-white hover:bg-gray-100 shadow-sm' }}">
                                    
                                    {{-- El círculo de color --}}
                                    <div class="h-10 w-10 rounded-full mb-2 shadow-inner {{ $color['hex'] }}"></div>
                                    
                                    {{-- Nombre del color --}}
                                    <span class="text-xs font-bold text-center {{ $tema_color === $key ? $color['text'] : 'text-gray-500' }}">
                                        {{ $color['nombre'] }}
                                    </span>

                                    {{-- Checkmark de seleccionado --}}
                                    @if($tema_color === $key)
                                        <div class="absolute -top-2 -right-2 h-6 w-6 {{ $color['hex'] }} rounded-full border-2 border-white flex items-center justify-center shadow-sm">
                                            <i class='bx bx-check text-white text-sm'></i>
                                        </div>
                                    @endif
                                </button>
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- AQUI PODREMOS AGREGAR MÁS CONFIGURACIONES LUEGO (Ej: Notificaciones, Idioma, etc) --}}

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardarConfiguracion">
                        <span wire:loading.remove wire:target="guardarConfiguracion"><i class='bx bx-save mr-2'></i> Guardar Configuración</span>
                        <span wire:loading wire:target="guardarConfiguracion"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                    </button>
                </div>
            </form>

            <hr class="my-10 border-gray-200">

            {{-- NUEVA SECCIÓN: IMÁGENES DEL LOGIN --}}
            <div>
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                    <i class='bx bx-images mr-2 text-teal-600'></i> Galería del Login
                </h4>
                
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                    <p class="text-xs text-gray-500 mb-6">Administra las 3 imágenes que se muestran de forma rotativa en la pantalla principal de inicio de sesión.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @foreach([1, 2, 3] as $numero)
                            <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm flex flex-col items-center">
                                <span class="text-sm font-bold text-gray-700 mb-2">Imagen {{ $numero }}</span>
                                
                                {{-- Miniatura --}}
                                <div class="w-full h-32 bg-gray-100 rounded-lg overflow-hidden shadow-inner mb-3 relative group">
                                    <img src="{{ $this->fotosActuales[$numero] }}" class="w-full h-full object-cover transition duration-300 group-hover:scale-105" alt="Miniatura {{ $numero }}">
                                    
                                    {{-- Botón overlay al hacer hover --}}
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                        <button type="button" wire:click="abrirModalFoto({{ $numero }})" class="bg-white text-gray-900 text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-gray-100 flex items-center shadow-md">
                                            <i class='bx bx-refresh text-lg mr-1'></i> Cambiar
                                        </button>
                                    </div>
                                </div>
                                
                                {{-- Botón secundario por si están en teléfono y no tienen hover --}}
                                <button type="button" wire:click="abrirModalFoto({{ $numero }})" class="w-full text-center text-sm text-teal-600 hover:text-teal-700 font-bold border border-teal-200 bg-teal-50 hover:bg-teal-100 py-2 rounded-lg transition-colors">
                                    Reemplazar Imagen
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- EL MODAL DE CONFIRMACIÓN Y SUBIDA (Superpuesto a toda la pantalla) --}}
    @if($modalImagenAbierto)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50 backdrop-blur-sm">
            <div class="relative w-full max-w-md p-4">
                <div class="relative bg-white rounded-2xl shadow-xl">
                    
                    {{-- Cabecera del modal --}}
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 rounded-t-2xl">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <i class='bx bx-image-add mr-2 text-teal-600 text-xl'></i> 
                            Actualizar Imagen {{ $numeroFotoActualizar }}
                        </h3>
                        <button type="button" wire:click="cerrarModalFoto" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                    
                    {{-- Cuerpo del modal --}}
                    <div class="p-6">
                        <form wire:submit.prevent="guardarNuevaFoto">
                            <p class="text-sm text-gray-500 mb-4">Selecciona el nuevo archivo desde tu dispositivo. Se recomienda formato horizontal.</p>
                            
                            {{-- Input tipo Drag & Drop --}}
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 relative overflow-hidden {{ $errors->has('nuevaFoto') ? 'border-red-400' : 'border-gray-300' }}">
                                    
                                    {{-- Previsualización de la imagen si ya se cargó una --}}
                                    @if($nuevaFoto)
                                        <img src="{{ $nuevaFoto->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover opacity-50">
                                        <div class="relative z-10 bg-white/80 px-3 py-1 rounded-md text-center shadow-sm">
                                            <p class="text-sm font-bold text-gray-800"><i class='bx bx-check-circle text-teal-600 mr-1'></i>Lista para guardar</p>
                                        </div>
                                    @else
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6 text-gray-500">
                                            <i class='bx bx-cloud-upload text-4xl mb-2 text-gray-400'></i>
                                            <p class="mb-1 text-sm"><span class="font-bold">Clic para subir</span> o arrastra el archivo</p>
                                            <p class="text-xs">JPG, PNG o WEBP (Max 2MB)</p>
                                        </div>
                                    @endif
                                    
                                    <input type="file" class="hidden" wire:model="nuevaFoto" accept="image/*" />
                                </label>
                            </div>
                            
                            @error('nuevaFoto') 
                                <span class="text-red-500 text-xs font-bold mt-2 block"><i class='bx bx-error-circle'></i> {{ $message }}</span> 
                            @enderror

                            {{-- Botones de acción --}}
                            <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-gray-100">
                                <button type="button" wire:click="cerrarModalFoto" class="flex-1 bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 font-bold rounded-lg text-sm px-5 py-2.5 text-center transition">
                                    Cancelar
                                </button>
                                <button type="submit" class="flex-1 text-white bg-teal-600 hover:bg-teal-700 font-bold rounded-lg text-sm px-5 py-2.5 text-center transition flex justify-center items-center shadow-md" wire:loading.attr="disabled" wire:target="nuevaFoto, guardarNuevaFoto">
                                    <span wire:loading.remove wire:target="guardarNuevaFoto">Confirmar Cambio</span>
                                    <span wire:loading wire:target="guardarNuevaFoto"><i class='bx bx-loader-alt animate-spin mr-2'></i> Procesando...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
            
        </div>
    </div>

</x-ajustes-layout>