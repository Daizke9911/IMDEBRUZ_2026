<div> {{-- ÚNICO DIV PADRE --}}
    <div class="">
        <div class="max-w-4xl mx-auto px-4">
            
            @if (session()->has('message'))
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-r-lg">
                    {{ session('message') }}
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-2xl p-6 border border-slate-200">
                <h2 class="text-2xl font-extrabold text-slate-800 mb-6">Gestión de Frases</h2>
                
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
                    </div>

                    <div>
    <label class="block text-sm font-bold text-slate-700 mb-1 font-sans">Categoría</label>
    
    <div class="flex gap-2">
        @if(!$nuevaCategoria)
            {{-- Modo Select: Muestra las opciones fijas --}}
            <select wire:model="categoria" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 shadow-sm">
                <option value="">Seleccione...</option>
                <option value="Disciplina">Disciplina</option>
                <option value="Esfuerzo">Esfuerzo</option>
                <option value="Resiliencia">Resiliencia</option>
            </select>
            
            {{-- Botón para activar el modo "Nueva Categoría" --}}
            <button type="button" wire:click="toggleNuevaCategoria" class="bg-indigo-100 text-indigo-600 px-3 rounded-xl hover:bg-indigo-200 transition-colors shadow-sm" title="Agregar nueva categoría">
                <i class='bx bx-plus text-xl'></i>
            </button>
        @else
            {{-- Modo Input: Permite escribir una nueva categoría --}}
            <input type="text" wire:model="categoria_nueva_texto" placeholder="Nombre de la nueva categoría..." class="w-full rounded-xl border-indigo-400 focus:ring-indigo-500 shadow-sm bg-indigo-50">
            
            {{-- Botón para cancelar y volver al select --}}
            <button type="button" wire:click="toggleNuevaCategoria" class="bg-rose-100 text-rose-600 px-3 rounded-xl hover:bg-rose-200 transition-colors shadow-sm" title="Cancelar">
                <i class='bx bx-x text-xl'></i>
            </button>
        @endif
    </div>

    {{-- Error de validación --}}
    @error('categoria') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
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
                                        #{{ $f->categoria }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="edit({{ $f->id }})" class="text-amber-600 hover:text-amber-900 mx-2"><i class='bx bx-edit-alt text-xl'></i></button>
                                    <button wire:click="delete({{ $f->id }})" class="text-rose-600 hover:text-rose-900 mx-2"><i class='bx bx-trash text-xl'></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="px-6 py-10 text-center text-slate-500">No hay frases registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $frases->links() }}
                </div>
            </div>
        </div>
    </div>
</div>