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

                <div class="pt-4 flex justify-end border-t border-gray-100">
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardarConfiguracion">
                        <span wire:loading.remove wire:target="guardarConfiguracion"><i class='bx bx-save mr-2'></i> Guardar Configuración</span>
                        <span wire:loading wire:target="guardarConfiguracion"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                    </button>
                </div>
            </form>
            
        </div>
    </div>

</x-ajustes-layout>