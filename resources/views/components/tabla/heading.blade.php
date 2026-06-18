@props([
    'sortable' => null,
    'direction' => null,
])

<th {{ $attributes->merge(['class' => 'p-4 font-semibold ' . ($sortable ? 'cursor-pointer hover:bg-slate-100 transition-colors group' : '')]) }}>
    @if($sortable)
        <div class="flex items-center space-x-1">
            <span>{{ $slot }}</span>
            <span class="text-gray-400 group-hover:text-gray-600">
                @if($direction === 'asc')
                    <i class='bx bx-chevron-up text-base'></i>
                @elseif($direction === 'desc')
                    <i class='bx bx-chevron-down text-base'></i>
                @else
                    <i class='bx bx-sort text-base opacity-50 group-hover:opacity-100'></i>
                @endif
            </span>
        </div>
    @else
        {{ $slot }}
    @endif
</th>