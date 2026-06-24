<div x-data="{ showHelp: false }">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Gestión de Anuncios</h2>
            <p class="text-sm text-gray-500">Administra los anuncios del sistema deportivo</p>
        </div>
        
        <div class="flex items-center gap-2">
            <a href="{{ route('agenda-deportiva.anuncio.create')}}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex justify-center items-center shadow-sm font-medium w-full sm:w-auto">
                <i class='bx bx-plus text-xl mr-2'></i> 
                <span class="whitespace-nowrap">Nuevo Anuncio</span>
            </a>

            <button @click="showHelp = true" class="flex items-center justify-center h-10 w-10 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-blue-600 hover:border-blue-400 shadow-sm transition-all focus:outline-none shrink-0" title="¿Cómo funciona este módulo?">
                <i class='bx bx-info-circle text-xl'></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($anuncios as $anuncio)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-300">
                
                <div class="h-48 w-full relative bg-gray-100 flex-shrink-0">
                    @if($anuncio->ruta_imagen)
                        <img src="{{ Storage::url($anuncio->ruta_imagen) }}" alt="{{ $anuncio->titulo }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                            <i class='bx bx-image text-5xl mb-2 opacity-50'></i>
                            <span class="text-sm font-medium">Sin imagen destacada</span>
                        </div>
                    @endif

                    <div class="absolute top-3 right-3">
                        @if($anuncio->esta_activo && ($anuncio->expira_el === null || $anuncio->expira_el >= now()))
                            <span class="px-3 py-1 bg-green-500/90 backdrop-blur-sm text-white text-xs font-bold rounded-full shadow-sm">
                                Activo
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-500/90 backdrop-blur-sm text-white text-xs font-bold rounded-full shadow-sm">
                                Inactivo / Expirado
                            </span>
                        @endif
                    </div>
                </div>

                <div x-data="{ expandido: false }" class="p-5 flex flex-col flex-grow">
                    <div class="mb-2">
                        @if($anuncio->tipo === 'info')
                            <span class="text-xs font-semibold text-blue-700 bg-blue-100 px-2 py-1 rounded-md">Información</span>
                        @elseif($anuncio->tipo === 'advertencia')
                            <span class="text-xs font-semibold text-yellow-700 bg-yellow-100 px-2 py-1 rounded-md">Advertencia</span>
                        @elseif($anuncio->tipo === 'exito')
                            <span class="text-xs font-semibold text-green-700 bg-green-100 px-2 py-1 rounded-md">Éxito</span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 leading-tight mb-2">
                        {{ $anuncio->titulo }}
                    </h3>
                    
                    <div class="flex flex-col flex-grow mb-4">
                        <p class="text-sm text-gray-600 transition-all duration-200" :class="expandido ? '' : 'line-clamp-3'">
                            {{ $anuncio->descripcion }}
                        </p>
                        
                        @if(mb_strlen($anuncio->descripcion) > 120)
                            <button @click="expandido = !expandido" class="text-xs font-bold text-blue-600 hover:text-blue-800 mt-1 text-left focus:outline-none inline-flex items-center gap-0.5">
                                <span x-text="expandido ? 'Ver menos' : 'Más...'"></span>
                            </button>
                        @endif
                    </div>

                    <div class="text-xs text-gray-500 mb-4 flex items-center">
                        <i class='bx bx-time-five mr-1 text-lg'></i>
                        Expira: <span class="font-medium ml-1">{{ $anuncio->expira_el ? $anuncio->expira_el->format('d/m/Y h:i A') : 'Sin fecha límite' }}</span>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-between items-center mt-auto">
                        <div>
                            @if($anuncio->url_accion)
                                <a href="{{ $anuncio->url_accion }}" target="_blank" class="flex items-center text-sm text-gray-500 hover:text-blue-600 transition-colors" title="Probar enlace">
                                    <i class='bx bx-link-external text-xl mr-1'></i> Enlace
                                </a>
                            @else
                                <span class="text-sm text-gray-300"><i class='bx bx-link text-xl'></i></span>
                            @endif
                        </div>
                        
                        <div class="flex space-x-2">
                            <button wire:click="$dispatch('editar-anuncio', { id: {{ $anuncio->id }} })" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Editar anuncio">
                                <i class='bx bx-edit text-xl'></i>
                            </button>
                            <button wire:click="confirmarEliminacion({{ $anuncio->id }})" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Eliminar anuncio">
                                <i class='bx bx-trash text-xl'></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $anuncios->links() }}
    </div>

    <livewire:agenda-deportiva.anuncio.edit />

    {{--MODAL PARA ELIMINAR--}}
    <div x-data="{ open: @entangle('modalEliminar') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/25 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-error text-2xl text-red-600'></i>
                            </div>
                            
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Eliminar Anuncio</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás completamente seguro de que deseas eliminar el anuncio <strong>"{{ $tituloAnuncioAEliminar }}"</strong>? Esta acción borrará el registro del sistema y eliminará su imagen asociada del servidor. <br><br> <span class="font-bold text-red-600">Esta acción no se puede deshacer.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="eliminar" type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="eliminar">Sí, eliminar</span>
                            <span wire:loading wire:target="eliminar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                        </button>
                        <button wire:click="cerrarModalEliminar" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{---MODAL DE AYUDA--}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <i class='bx bx-news text-2xl text-blue-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo de Anuncios</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-bullhorn text-blue-500'></i> Visualización Principal
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este módulo te permite crear comunicados, avisos y alertas. Es muy importante tener en cuenta que <strong>los anuncios activos se mostrarán directamente en las pantallas de inicio</strong> de los usuarios. Sirven para mantener informada a la comunidad sobre eventos, mantenimientos o actualizaciones del sistema.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Tipos de Anuncios</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 uppercase">Información</span></div>
                                        <p class="text-xs text-gray-600">Noticias generales, recordatorios o novedades. Suelen ser de color azul.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-yellow-100 text-yellow-800 uppercase">Advertencia</span></div>
                                        <p class="text-xs text-gray-600">Mantenimientos del sistema, alertas importantes o acciones que requieren precaución. Color amarillo.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-green-100 text-green-800 uppercase">Éxito</span></div>
                                        <p class="text-xs text-gray-600">Nuevas metas logradas, módulos inaugurados o buenas noticias. Color verde.</p>
                                    </div>
                                </div>
                            </section>

                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-time-five text-blue-500'></i> Estado y Fecha de Expiración
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed mb-2">
                                    Un anuncio dejará de mostrarse automáticamente en la pantalla de inicio si ocurre una de estas dos cosas:
                                </p>
                                <ul class="list-disc pl-5 text-sm text-gray-600 space-y-1">
                                    <li>Desactivas el anuncio manualmente presionando el botón "Editar".</li>
                                    <li>La <strong>fecha de expiración</strong> que le asignaste ha llegado a su límite.</li>
                                </ul>
                                <p class="text-xs text-gray-500 mt-2 italic">
                                    *Nota: Si dejas la fecha de expiración en blanco, el anuncio se mostrará de forma indefinida hasta que lo desactives.
                                </p>
                            </section>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>