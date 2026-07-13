<div class="max-w-4xl mx-auto">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Editar Acta de Verificación</h2>
            <p class="text-sm text-gray-500 mt-1">Modificar la información de una inspección ya registrada.</p>
        </div>
        <a href="{{ route('actividades.verificaciones.index') }}" class="text-gray-500 hover:text-gray-700 transition flex items-center" wire:navigate>
            <i class='bx bx-arrow-back mr-1'></i> Volver a la lista
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden relative">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                <i class='bx bx-edit-alt text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Actualizar Datos</h3>
                <p class="text-xs text-gray-500">Corrija los datos que sean necesarios del acta física.</p>
            </div>
        </div>

        <form wire:submit.prevent="confirmarActualizacion" class="p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Club --}}
                <div class="col-span-1 md:col-span-2">
                    <x-input-label value="Nombre del Club o Escuela Deportiva *" />
                    
                    <div class="relative mt-1" 
                        x-data="{
                            open: false,
                            search: '',
                            selectedId: @entangle('escuela_club_id').live,
                            items: [
                                @foreach($clubes_collection as $club)
                                    { id: {{ $club->id }}, nombre: '{{ addslashes($club->nombre_escuela) }}' },
                                @endforeach
                            ],
                            get selectedName() {
                                if (!this.selectedId) return 'Seleccione el club inspeccionado...';
                                let item = this.items.find(i => i.id == this.selectedId);
                                return item ? item.nombre : 'Seleccione el club inspeccionado...';
                            },
                            get filtered() {
                                if (this.search === '') return this.items;
                                return this.items.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectItem(id) {
                                this.selectedId = id;
                                this.open = false;
                                this.search = '';
                            }
                        }"
                        @click.outside="open = false">
                        
                        <button type="button" @click="open = !open" class="flex justify-between items-center w-full bg-white border border-gray-300 rounded-md shadow-sm px-3 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <span class="block truncate" x-text="selectedName" :class="{ 'text-gray-500': !selectedId }"></span>
                            <span class="pointer-events-none flex items-center">
                                <i class='bx bx-chevron-down text-gray-400 text-lg'></i>
                            </span>
                        </button>

                        <div x-show="open" style="display: none;" class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-hidden flex flex-col">
                            <div class="px-2 pb-2 pt-1 border-b border-gray-100">
                                <input type="text" x-model="search" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Buscar club..." x-ref="searchInput" x-init="$watch('open', value => { if(value) setTimeout(() => $refs.searchInput.focus(), 50) })">
                            </div>
                            <ul class="overflow-y-auto max-h-48">
                                <template x-for="item in filtered" :key="item.id">
                                    <li @click="selectItem(item.id)" class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-blue-50 text-gray-900" :class="{ 'bg-blue-100 font-bold': selectedId === item.id }">
                                        <span class="block truncate" x-text="item.nombre"></span>
                                    </li>
                                </template>
                                <li x-show="filtered.length === 0" class="cursor-default select-none relative py-2 pl-3 text-gray-500 text-sm">
                                    No se encontraron resultados
                                </li>
                            </ul>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('escuela_club_id')" class="mt-2" />
                </div>

                {{-- Comunidad (La fecha se queda igual entre ambos bloques) --}}

                {{-- Comunidad con botón añadir --}}
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <x-input-label value="Comunidad Visitada *" class="mb-0" />
                        <button type="button" x-data @click="$dispatch('abrir-modal-comunidad')" class="text-[11px] bg-teal-50 text-teal-700 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-200 font-bold transition flex items-center">
                            <i class='bx bx-plus mr-1'></i> Añadir Comunidad
                        </button>
                    </div>
                    
                    <div class="relative mt-1" 
                        x-data="{
                            open: false,
                            search: '',
                            selectedId: @entangle('comunidad_id'),
                            items: [
                                @foreach($comunidades_collection as $com)
                                    { id: {{ $com->id }}, nombre: '{{ addslashes($com->comunidad) }} ({{ addslashes($com->parroquia->parroquia ?? 'Sin parroquia') }})' },
                                @endforeach
                            ],
                            get selectedName() {
                                if (!this.selectedId) return 'Seleccione una comunidad...';
                                let item = this.items.find(i => i.id == this.selectedId);
                                return item ? item.nombre : 'Seleccione una comunidad...';
                            },
                            get filtered() {
                                if (this.search === '') return this.items;
                                return this.items.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectItem(id) {
                                this.selectedId = id;
                                this.open = false;
                                this.search = '';
                            }
                        }"
                        @click.outside="open = false">
                        
                        <button type="button" @click="open = !open" class="flex justify-between items-center w-full bg-white border border-gray-300 rounded-md shadow-sm px-3 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <span class="block truncate" x-text="selectedName" :class="{ 'text-gray-500': !selectedId }"></span>
                            <span class="pointer-events-none flex items-center">
                                <i class='bx bx-chevron-down text-gray-400 text-lg'></i>
                            </span>
                        </button>

                        <div x-show="open" style="display: none;" class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-hidden flex flex-col">
                            <div class="px-2 pb-2 pt-1 border-b border-gray-100">
                                <input type="text" x-model="search" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Buscar comunidad..." x-ref="searchComunidad" x-init="$watch('open', value => { if(value) setTimeout(() => $refs.searchComunidad.focus(), 50) })">
                            </div>
                            <ul class="overflow-y-auto max-h-48">
                                <template x-for="item in filtered" :key="item.id">
                                    <li @click="selectItem(item.id)" class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-blue-50 text-gray-900" :class="{ 'bg-blue-100 font-bold': selectedId === item.id }">
                                        <span class="block truncate" x-text="item.nombre"></span>
                                    </li>
                                </template>
                                <li x-show="filtered.length === 0" class="cursor-default select-none relative py-2 pl-3 text-gray-500 text-sm">
                                    No se encontraron resultados
                                </li>
                            </ul>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('comunidad_id')" class="mt-2" />
                </div>

                {{-- Disciplina (filtrada por club) --}}
                <div>
                    <x-input-label value="Disciplina Verificada *" />
                    <select wire:model="disciplina_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" @if(!$escuela_club_id) disabled @endif>
                        <option value="">@if(!$escuela_club_id) Primero seleccione un club @else Seleccione disciplina... @endif</option>
                        @foreach($disciplinas_disponibles as $disc)
                            <option value="{{ $disc->id }}">{{ $disc->nombre_disciplina }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                </div>

                {{-- Observaciones --}}
                <div class="col-span-1 md:col-span-2">
                    <x-input-label value="Observaciones / Novedades" />
                    <textarea wire:model="observaciones" rows="4" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    <x-input-error :messages="$errors->get('observaciones')" class="mt-2" />
                </div>

                {{-- Firmantes --}}
                <div class="col-span-1 md:col-span-2 mt-4 pt-6 border-t border-gray-100">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-pen mr-1 text-blue-600'></i> Firmantes del Acta</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-5 rounded-xl border border-gray-100">
                        <div>
                            <x-input-label value="Visita Realizada Por (Auditor) *" />
                            <x-text-input wire:model="visitador_nombre" type="text" class="block mt-1 w-full bg-white" />
                            <x-input-error :messages="$errors->get('visitador_nombre')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label value="Representante del Club" />
                            <x-text-input wire:model="representante_club_nombre" type="text" class="block mt-1 w-full bg-white" />
                            <x-input-error :messages="$errors->get('representante_club_nombre')" class="mt-2" />
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md">
                    <i class='bx bx-check-circle mr-2'></i> Actualizar Acta
                </button>
            </div>
        </form>
    </div>

    {{-- MODAL DE CONFIRMACIÓN --}}
    <div x-data="{ open: @entangle('modalConfirmacion') }" x-show="open" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-blue-100">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class='bx bx-question-mark text-2xl text-blue-600'></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Confirmar Actualización</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">¿Estás seguro de que deseas guardar los cambios realizados en esta acta de verificación? Asegúrate de que los datos coincidan con el documento físico.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button wire:click="actualizar" type="button" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-700 sm:ml-3 sm:w-auto transition-colors" wire:loading.attr="disabled" wire:target="actualizar">
                            <span wire:loading.remove wire:target="actualizar">Sí, actualizar</span>
                            <span wire:loading wire:target="actualizar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...</span>
                        </button>
                        <button wire:click="$set('modalConfirmacion', false)" type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                            Cancelar
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal para crear comunidades rápidas --}}
    <livewire:components.modals.create-comunidades />

</div>