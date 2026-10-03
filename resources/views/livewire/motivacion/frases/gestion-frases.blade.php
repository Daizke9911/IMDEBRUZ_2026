<div x-data="{ showHelp: false }">
    <div class="max-w-7xl mx-auto">
        @if (session()->has('message'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-r-lg">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white shadow-xl rounded-2xl p-6 border border-slate-200">
            
            {{-- Encabezado con Botón de Ayuda Integrado --}}
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-extrabold text-slate-800">Gestión de Frases</h2>
                
                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-indigo-600 hover:border-indigo-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl p-1'></i>
                </button>
            </div>

            {{-- Formulario --}}
            <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10 bg-slate-50 p-6 rounded-2xl border-2 border-dashed border-slate-200">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700">Frase del día</label>
                    <textarea wire:model="frase" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500" rows="2"></textarea>
                    @error('frase') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700">Autor</label>
                    <input type="text" wire:model="autor" class="w-full rounded-xl border-gray-300">
                    @error('autor') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1 font-sans">Categoría</label>
                    <div class="flex gap-2">
                        @if(!$nuevaCategoria)
                            {{-- 1. CORREGIDO: Cambiado wire:model a categoria_id y recorrido dinámico con las categorías reales --}}
                            <select wire:model="categoria_id" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 shadow-sm">
                                <option value="">Seleccione...</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>

                            <button type="button" wire:click="toggleNuevaCategoria" class="bg-indigo-100 text-indigo-600 px-3 rounded-xl hover:bg-indigo-200 transition-colors shadow-sm" title="Agregar nueva categoría">
                                <i class='bx bx-plus text-xl'></i>
                            </button>
                        @else
                            <input type="text" wire:model="categoria_nueva_texto" placeholder="Nombre de la nueva categoría..." class="w-full rounded-xl border-indigo-400 focus:ring-indigo-500 shadow-sm bg-indigo-50">

                            <button type="button" wire:click="toggleNuevaCategoria" class="bg-rose-100 text-rose-600 px-3 rounded-xl hover:bg-rose-200 transition-colors shadow-sm" title="Cancelar">
                                <i class='bx bx-x text-xl'></i>
                            </button>
                        @endif
                    </div>

                    {{-- 2. CORREGIDO: Ajustado el error para escuchar a categoria_id --}}
                    @error('categoria_id') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    @error('categoria_nueva_texto') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-200">
                        {{ $fraseId ? 'Actualizar Frase' : 'Guardar Frase' }}
                    </button>
                </div>
            </form>

            {{-- Buscador --}}
            <div class="mb-6">
                <input type="text" wire:model.live="search" placeholder="Búsqueda múltiple..." class="w-full pl-4 py-3 border border-slate-300 rounded-2xl shadow-sm">
            </div>

            {{-- Tabla --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Frase</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Categoría</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($frases as $f)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-800 italic">"{{ $f->frase }}"</p>
                                    <span class="text-xs font-bold text-indigo-500">— {{ $f->autor }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold border border-indigo-100">
                                        {{-- 3. CORREGIDO: Cambiado de $f->categoria a $f->categoria->nombre para pintar solo el texto limpio --}}
                                        #{{ $f->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="edit({{ $f->id }})" class="text-amber-600 hover:text-amber-900 mx-2"><i class='bx bx-edit-alt text-xl'></i></button>
                                    <button wire:click="delete({{ $f->id }})" class="text-rose-600 hover:text-rose-900 mx-2"><i class='bx bx-trash text-xl'></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-slate-500">No hay frases registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $frases->links() }}
            </div>
        </div>
    </div>

    {{-- MODAL DE AYUDA GENÉRICO --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        {{-- Fondo oscuro borroso (Backdrop) --}}
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    {{-- Header del Modal --}}
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-indigo-100 p-2 rounded-lg">
                                <i class='bx bx-message-rounded-dots text-2xl text-indigo-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía: Gestión de Frases Motivacionales</h3>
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

                    {{-- Contenido --}}
                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            
                            {{-- Sección 1: Descripción General --}}
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-bulb text-indigo-500'></i> Propósito del Módulo
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Este espacio te permite administrar la colección de citas e inspiración diaria. Las frases registradas aquí <strong>se mostrarán dinámicamente en la pantalla de inicio del sistema web y en la aplicación móvil</strong>, aportando motivación constante a los atletas, entrenadores y personal de la organización.
                                </p>
                            </section>

                            {{-- Sección 2: Herramientas del Formulario --}}
                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Tips de Registro</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-indigo-100 text-indigo-800 uppercase">Categorías Flexibles</span></div>
                                        <p class="text-xs text-gray-600">Al registrar una frase, puedes seleccionar una categoría existente del menú desplegable, o usar el botón <i class="bx bx-plus text-indigo-500"></i> para <strong>crear una categoría nueva</strong> al instante, sin abandonar la pantalla.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-800 uppercase">Autocorrección de Autor</span></div>
                                        <p class="text-xs text-gray-600">No te preocupes por el uso de mayúsculas al escribir el nombre del autor. El sistema se encarga de <strong>formatear automáticamente la primera letra de cada palabra en mayúscula</strong> para mantener un diseño profesional.</p>
                                    </div>
                                </div>
                            </section>

                        </div>
                    </div>
                    
                    {{-- Footer --}}
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>