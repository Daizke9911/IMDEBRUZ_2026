<div class="p-6 flex justify-center w-full items-start min-h-[80vh]" 
     x-data="{ 
        tab: 'export', 
        isDragging: false,
        fileHover() { this.isDragging = true; },
        fileLeave() { this.isDragging = false; },
        fileDrop(e) { 
            this.isDragging = false; 
            if (e.dataTransfer.files.length > 0) {
                $refs.fileInput.files = e.dataTransfer.files;
                $refs.fileInput.dispatchEvent(new Event('change'));
            }
        }
     }">
    
    <div class="max-w-3xl w-full space-y-6">

        {{-- ALERTAS GLOBALES --}}
        @if($message)
            <div class="p-4 rounded-xl border {{ $messageType === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' }} shadow-sm flex items-center justify-between"
                 x-data="{ show: true }" x-show="show" x-transition.opacity x-init="setTimeout(() => show = false, 6000)">
                <div class="flex items-center">
                    <i class='bx {{ $messageType === 'success' ? 'bx-check-circle text-emerald-500' : 'bx-error-circle text-red-500' }} text-2xl mr-3'></i>
                    <span class="font-medium text-sm">{{ $message }}</span>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600"><i class='bx bx-x text-xl'></i></button>
            </div>
        @endif

        {{-- CONTENEDOR PRINCIPAL --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            
            {{-- CABECERA Y TABS --}}
            <div class="px-8 pt-8 pb-4 border-b border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Gestión de Base de Datos</h2>
                
                {{-- Selector de Pestañas Minimalista --}}
                <div class="flex p-1 bg-gray-50/80 rounded-xl border border-gray-100 max-w-md mx-auto relative">
                    <button @click="tab = 'export'" 
                            :class="tab === 'export' ? 'bg-white shadow-sm text-slate-800 ring-1 ring-gray-200/50' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50'" 
                            class="flex-1 py-2.5 rounded-lg font-medium text-sm transition-all duration-200 flex items-center justify-center">
                        <i class='bx bx-export mr-2 text-lg'></i> Exportar
                    </button>
                    <button @click="tab = 'import'" 
                            :class="tab === 'import' ? 'bg-white shadow-sm text-slate-800 ring-1 ring-gray-200/50' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50'" 
                            class="flex-1 py-2.5 rounded-lg font-medium text-sm transition-all duration-200 flex items-center justify-center">
                        <i class='bx bx-import mr-2 text-lg'></i> Importar
                    </button>
                </div>
            </div>

            <div class="p-8">
                {{-- ========================================== --}}
                {{-- PESTAÑA: EXPORTAR --}}
                {{-- ========================================== --}}
                <div x-show="tab === 'export'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                    
                    <p class="text-gray-500 text-center text-sm mb-8">
                        Genera un respaldo de toda la información del sistema. Selecciona el formato de salida deseado.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Tarjeta SQL --}}
                        <button type="button" wire:click="exportDatabase('sql')" wire:loading.attr="disabled"
                                class="group relative flex flex-col items-center justify-center p-8 bg-white border-2 border-gray-100 rounded-2xl hover:border-blue-400 hover:shadow-md hover:bg-blue-50/30 transition-all text-left disabled:opacity-60 disabled:cursor-not-allowed">
                            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <i class='bx bxs-file-doc text-3xl'></i>
                            </div>
                            <h3 class="font-bold text-gray-800 text-lg mb-1">Respaldo SQL</h3>
                            <p class="text-xs text-gray-500 text-center">Ideal para restauraciones rápidas y migraciones de servidor.</p>
                        </button>

                        {{-- Tarjeta JSON --}}
                        <button type="button" wire:click="exportDatabase('json')" wire:loading.attr="disabled"
                                class="group relative flex flex-col items-center justify-center p-8 bg-white border-2 border-gray-100 rounded-2xl hover:border-green-400 hover:shadow-md hover:bg-green-50/30 transition-all text-left disabled:opacity-60 disabled:cursor-not-allowed">
                            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <i class='bx bxs-file-json text-3xl'></i>
                            </div>
                            <h3 class="font-bold text-gray-800 text-lg mb-1">Respaldo JSON</h3>
                            <p class="text-xs text-gray-500 text-center">Estructura legible, ideal para auditorías y análisis de datos.</p>
                        </button>
                    </div>

                    <div wire:loading wire:target="exportDatabase" class="mt-6 flex justify-center items-center text-sm font-medium text-teal-600 bg-teal-50 py-3 rounded-lg border border-teal-100">
                        <i class='bx bx-loader-alt bx-spin mr-2 text-xl'></i> Generando respaldo, por favor espera...
                    </div>
                </div>

                {{-- ========================================== --}}
                {{-- PESTAÑA: IMPORTAR --}}
                {{-- ========================================== --}}
                <div x-show="tab === 'import'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                    
                    {{-- Advertencia estilo Danger Zone --}}
                    <div class="mb-8 flex items-start p-4 bg-amber-50 border border-amber-200 rounded-xl">
                        <i class='bx bx-error-circle text-amber-500 text-2xl mr-3 mt-0.5'></i>
                        <div>
                            <h4 class="text-sm font-bold text-amber-800 uppercase tracking-wide">Zona de Peligro</h4>
                            <p class="text-sm text-amber-700 mt-1">
                                La importación <strong>sobrescribirá y eliminará</strong> todos los datos actuales del sistema. Esta acción es irreversible.
                            </p>
                        </div>
                    </div>

                    @if(!$importFile)
                        {{-- Zona Drag & Drop interactiva --}}
                        <div class="relative border-2 border-dashed rounded-2xl p-10 flex flex-col items-center justify-center transition-all duration-200"
                             :class="isDragging ? 'border-teal-500 bg-teal-50/50 scale-[1.02]' : 'border-gray-300 bg-gray-50 hover:bg-gray-100/50'"
                             @dragover.prevent="fileHover"
                             @dragleave.prevent="fileLeave"
                             @drop.prevent="fileDrop">
                            
                            <i class='bx bx-cloud-upload text-5xl mb-4 transition-colors duration-200' :class="isDragging ? 'text-teal-500' : 'text-gray-400'"></i>
                            <h3 class="text-lg font-medium text-gray-700 mb-1">Arrastra tu respaldo aquí</h3>
                            <p class="text-sm text-gray-500 mb-6">o si prefieres buscarlo en tu equipo...</p>
                            
                            <label class="px-6 py-2.5 bg-white border border-gray-200 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-teal-600 hover:border-teal-300 cursor-pointer transition-all">
                                Explorar Archivos
                                <input type="file" x-ref="fileInput" wire:model="importFile" accept=".sql,.json" class="hidden">
                            </label>
                            
                            <p class="text-xs text-gray-400 mt-6 mt-4">Formatos soportados: .SQL, .JSON (Máx. 100MB)</p>
                        </div>
                        @error('importFile')
                            <p class="text-red-500 text-sm mt-3 text-center font-medium">{{ $message }}</p>
                        @enderror
                    @else
                        {{-- Archivo Seleccionado y Configuración --}}
                        <div class="space-y-6">
                            
                            {{-- Preview del Archivo --}}
                            <div class="flex items-center justify-between p-4 bg-white border border-gray-200 shadow-sm rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center mr-4">
                                        <i class='bx bxs-file text-2xl text-indigo-500'></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm truncate max-w-[200px] sm:max-w-xs">{{ $importFile->getClientOriginalName() }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ number_format($importFile->getSize() / 1024, 2) }} KB</p>
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('importFile', null)" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <i class='bx bx-trash text-lg'></i>
                                </button>
                            </div>

                            {{-- Selección de Formato --}}
                            <div>
                                <h4 class="text-sm font-semibold text-gray-700 mb-3">Confirmar formato del archivo:</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all {{ $importFormat === 'sql' ? 'border-blue-500 bg-blue-50/30' : 'border-gray-200 hover:bg-gray-50' }}">
                                        <input type="radio" wire:model.live="importFormat" value="sql" class="sr-only">
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center mr-3 {{ $importFormat === 'sql' ? 'border-blue-500' : 'border-gray-300' }}">
                                            <div class="w-2.5 h-2.5 rounded-full bg-blue-500 transition-transform {{ $importFormat === 'sql' ? 'scale-100' : 'scale-0' }}"></div>
                                        </div>
                                        <span class="font-bold text-sm {{ $importFormat === 'sql' ? 'text-blue-700' : 'text-gray-700' }}">Formato SQL</span>
                                    </label>

                                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all {{ $importFormat === 'json' ? 'border-green-500 bg-green-50/30' : 'border-gray-200 hover:bg-gray-50' }}">
                                        <input type="radio" wire:model.live="importFormat" value="json" class="sr-only">
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center mr-3 {{ $importFormat === 'json' ? 'border-green-500' : 'border-gray-300' }}">
                                            <div class="w-2.5 h-2.5 rounded-full bg-green-500 transition-transform {{ $importFormat === 'json' ? 'scale-100' : 'scale-0' }}"></div>
                                        </div>
                                        <span class="font-bold text-sm {{ $importFormat === 'json' ? 'text-green-700' : 'text-gray-700' }}">Formato JSON</span>
                                    </label>
                                </div>
                            </div>

                            {{-- Botonera de Acción --}}
                            <div class="pt-4 flex gap-3">
                                <button type="button" wire:click="importDatabase" wire:loading.attr="disabled"
                                        class="flex-1 flex items-center justify-center px-6 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-900 transition-colors shadow-sm disabled:opacity-50">
                                    <span wire:loading.remove wire:target="importDatabase"><i class='bx bx-check-shield mr-2 text-lg'></i> Iniciar Restauración</span>
                                    <span wire:loading wire:target="importDatabase"><i class='bx bx-loader-alt bx-spin mr-2 text-lg'></i> Restaurando...</span>
                                </button>
                                
                                <button type="button" wire:click="$set('importFile', null)" wire:loading.attr="disabled"
                                        class="px-6 py-3 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:text-gray-900 transition-colors shadow-sm">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush