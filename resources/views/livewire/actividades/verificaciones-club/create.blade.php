<div class="max-w-4xl mx-auto">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Acta de Verificación</h2>
            <p class="text-sm text-gray-500 mt-1">Transcripción de visita técnica o auditoría a clubes deportivos.</p>
        </div>
        <button 
            x-data 
            @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                <i class='bx bx-file-blank text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Datos de la Inspección</h3>
                <p class="text-xs text-gray-500">Complete los campos exactamente como aparecen en el acta física.</p>
            </div>
        </div>

        <form wire:submit="guardar" class="p-8">
            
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
                        
                        <!-- Botón del Select -->
                        <button type="button" @click="open = !open" class="flex justify-between items-center w-full bg-white border border-gray-300 rounded-md shadow-sm px-3 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500">
                            <span class="block truncate" x-text="selectedName" :class="{ 'text-gray-500': !selectedId }"></span>
                            <span class="pointer-events-none flex items-center">
                                <i class='bx bx-chevron-down text-gray-400 text-lg'></i>
                            </span>
                        </button>

                        <!-- Menú Desplegable con Buscador -->
                        <div x-show="open" style="display: none;" class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-hidden flex flex-col">
                            <div class="px-2 pb-2 pt-1 border-b border-gray-100">
                                <input type="text" x-model="search" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500 text-sm" placeholder="Buscar club..." x-ref="searchInput" x-init="$watch('open', value => { if(value) setTimeout(() => $refs.searchInput.focus(), 50) })">
                            </div>
                            <ul class="overflow-y-auto max-h-48">
                                <template x-for="item in filtered" :key="item.id">
                                    <li @click="selectItem(item.id)" class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-teal-50 text-gray-900" :class="{ 'bg-teal-100 font-bold': selectedId === item.id }">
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

                {{-- Fecha --}}
                <div>
                    <x-input-label value="Fecha de Visita *" />
                    <x-text-input wire:model="fecha_visita" type="date" class="block mt-1 w-full" />
                    <x-input-error :messages="$errors->get('fecha_visita')" class="mt-2" />
                </div>

                {{-- Comunidad con Buscador --}}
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
                        
                        <button type="button" @click="open = !open" class="flex justify-between items-center w-full bg-white border border-gray-300 rounded-md shadow-sm px-3 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500">
                            <span class="block truncate" x-text="selectedName" :class="{ 'text-gray-500': !selectedId }"></span>
                            <span class="pointer-events-none flex items-center">
                                <i class='bx bx-chevron-down text-gray-400 text-lg'></i>
                            </span>
                        </button>

                        <div x-show="open" style="display: none;" class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-hidden flex flex-col">
                            <div class="px-2 pb-2 pt-1 border-b border-gray-100">
                                <input type="text" x-model="search" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500 text-sm" placeholder="Buscar comunidad..." x-ref="searchComunidad" x-init="$watch('open', value => { if(value) setTimeout(() => $refs.searchComunidad.focus(), 50) })">
                            </div>
                            <ul class="overflow-y-auto max-h-48">
                                <template x-for="item in filtered" :key="item.id">
                                    <li @click="selectItem(item.id)" class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-teal-50 text-gray-900" :class="{ 'bg-teal-100 font-bold': selectedId === item.id }">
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
                    <select wire:model="disciplina_id" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" @if(!$escuela_club_id) disabled @endif>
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
                    <textarea wire:model="observaciones" rows="4" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="Redacte aquí las observaciones corroboradas durante el desarrollo de la práctica deportiva..."></textarea>
                    <x-input-error :messages="$errors->get('observaciones')" class="mt-2" />
                </div>

                {{-- Firmantes --}}
                <div class="col-span-1 md:col-span-2 mt-4 pt-6 border-t border-gray-100">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4"><i class='bx bx-pen mr-1 text-teal-600'></i> Firmantes del Acta</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-5 rounded-xl border border-gray-100">
                        <div>
                            <x-input-label value="Visita Realizada Por (Auditor) *" />
                            <x-text-input wire:model="visitador_nombre" type="text" class="block mt-1 w-full bg-white" />
                            <x-input-error :messages="$errors->get('visitador_nombre')" class="mt-2" />
                            <span class="text-[10px] text-gray-400 mt-1 block">Se autocompleta con tu nombre, pero puedes modificarlo.</span>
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
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-bold transition flex items-center shadow-md" wire:loading.attr="disabled" wire:target="guardar">
                    <span wire:loading.remove wire:target="guardar"><i class='bx bx-save mr-2'></i> Guardar Acta</span>
                    <span wire:loading wire:target="guardar"><i class='bx bx-loader-alt animate-spin mr-2'></i> Registrando...</span>
                </button>
            </div>
        </form>
    </div>

    <livewire:components.modals.create-comunidades />
</div>