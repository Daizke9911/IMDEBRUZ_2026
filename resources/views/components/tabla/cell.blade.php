@props([
    'mobileLabel' => null, 
    'isActions' => false, 
    'noBorder' => false
])

<td {{ $attributes->merge(['class' => 'p-4 flex lg:table-cell justify-between items-center border-gray-100 lg:border-none ' . ($isActions ? 'bg-gray-50 lg:bg-transparent rounded-b-xl lg:rounded-none' : ($noBorder ? '' : 'border-b'))]) }}>
    @if($mobileLabel)
        <span class="lg:hidden font-bold text-xs text-gray-400 uppercase tracking-wider">{{ $mobileLabel }}</span>
    @endif
    
    <div class="{{ $isActions ? 'w-full lg:w-auto flex justify-end lg:justify-center items-center' : 'text-right lg:text-left' }}">
        {{ $slot }}
    </div>
</td>