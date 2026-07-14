@props([
    'options' => [],
    'valueField' => 'id',
    'labelField' => 'nombre',
    'placeholder' => 'Seleccione una opción...',
    'searchPlaceholder' => 'Buscar...',
    'color' => 'teal',
    'disabled' => false,
])

@php
    $wireModel = $attributes->wire('model');
    $modelName = $wireModel->value();
    $isLive = $wireModel->hasModifier('live');

    $formattedOptions = collect($options)->map(function($item) use ($valueField, $labelField) {
        $itemArr = is_object($item) ? $item->toArray() : $item;
        return [
            'id' => $itemArr[$valueField] ?? $item->{$valueField} ?? null,
            'nombre' => $itemArr[$labelField] ?? $item->{$labelField} ?? ''
        ];
    })->values()->toJson();

    $theme = match($color) {
        'blue' => [
            'ring' => 'focus:ring-blue-500 focus:border-blue-500',
            'hover' => 'hover:bg-blue-50',
            'selected' => 'bg-blue-100',
        ],
        default => [
            'ring' => 'focus:ring-teal-500 focus:border-teal-500',
            'hover' => 'hover:bg-teal-50',
            'selected' => 'bg-teal-100',
        ]
    };
@endphp

<div class="relative mt-1 w-full" 
     x-data="{
         open: false,
         search: '',
         selectedId: @if($modelName) @entangle($modelName){{ $isLive ? '.live' : '' }} @else null @endif,
         items: {{ $formattedOptions }},
         get selectedName() {
             if (!this.selectedId) return '{{ $placeholder }}';
             let item = this.items.find(i => i.id == this.selectedId);
             return item ? item.nombre : '{{ $placeholder }}';
         },
         get filtered() {
             if (this.search === '') return this.items;
             return this.items.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
         },
         selectItem(id) {
             this.selectedId = id;
             this.open = false;
             this.search = '';
         },
         updatePosition() {
             if (!this.open) return;
             
             let btn = this.$refs.button.getBoundingClientRect();
             let menu = this.$refs.menu;
             
             menu.style.width = btn.width + 'px';
             menu.style.left = btn.left + 'px';
             
             let spaceBelow = window.innerHeight - btn.bottom;
             
             if (spaceBelow < 250 && btn.top > 250) {
                 menu.style.top = 'auto';
                 menu.style.bottom = (window.innerHeight - btn.top + 4) + 'px';
             } else {
                 menu.style.bottom = 'auto';
                 menu.style.top = (btn.bottom + 4) + 'px';
             }
         },
         toggle() {
             if ({{ $disabled ? 'true' : 'false' }}) return;
             
             this.open = !this.open;
             if (this.open) {
                 this.search = '';
                 this.$nextTick(() => {
                     this.updatePosition();
                     // FIX MOBILE: Solo enfocamos el input automáticamente en pantallas de escritorio (> 768px)
                     // para evitar que el teclado virtual del móvil salte y rompa la vista.
                     if(window.innerWidth > 768 && this.$refs.searchInput) {
                         this.$refs.searchInput.focus();
                     }
                 });
             }
         }
     }"
     {{ $attributes->whereDoesntStartWith('wire:model') }}>
    
    @if(!$modelName)
        <input type="hidden" name="{{ $attributes->get('name') }}" x-model="selectedId">
    @endif

    <button x-ref="button" type="button" @click="toggle()" 
            class="flex justify-between items-center w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 text-left focus:outline-none focus:ring-1 {{ $theme['ring'] }} {{ $disabled ? 'bg-gray-100 cursor-not-allowed opacity-75' : 'bg-white cursor-default' }}"
            {{ $disabled ? 'disabled' : '' }}>
        <span class="block truncate" x-text="selectedName" :class="{ 'text-gray-500': !selectedId }"></span>
        <span class="pointer-events-none flex items-center">
            <i class='bx bx-chevron-down text-gray-400 text-lg'></i>
        </span>
    </button>

    {{-- Usamos capture en scroll y resize para recalcular la posición en lugar de cerrar el select --}}
    <template x-teleport="body">
        <div x-show="open" 
             x-ref="menu"
             @scroll.window.capture="updatePosition()"
             @resize.window.capture="updatePosition()"
             @click.outside="if (!$refs.button.contains($event.target)) open = false"
             style="display: none; position: fixed; z-index: 99999;" 
             class="bg-white shadow-xl max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 flex flex-col border border-gray-200">
            
            <div class="px-2 pb-2 pt-1 border-b border-gray-100 shrink-0">
                <input type="text" x-model="search" x-ref="searchInput" class="w-full border-gray-300 rounded-md shadow-sm text-sm {{ $theme['ring'] }}" placeholder="{{ $searchPlaceholder }}">
            </div>
            
            <ul class="overflow-y-auto max-h-48 flex-1">
                <template x-for="item in filtered" :key="item.id">
                    <li @click="selectItem(item.id)" class="cursor-pointer select-none relative py-2 pl-3 pr-9 text-gray-900 {{ $theme['hover'] }}" :class="{ '{{ $theme['selected'] }} font-bold': selectedId === item.id }">
                        <span class="block truncate" x-text="item.nombre"></span>
                    </li>
                </template>
                <li x-show="filtered.length === 0" class="cursor-default select-none relative py-2 pl-3 text-gray-500 text-sm">
                    No se encontraron resultados
                </li>
            </ul>
        </div>
    </template>
</div>