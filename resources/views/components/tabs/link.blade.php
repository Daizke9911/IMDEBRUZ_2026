@props(['route', 'icon' => null, 'active' => null])

@php
    // Si no se pasa un estado explícito, verifica automáticamente si la ruta actual coincide
    $isActive = $active ?? request()->routeIs($route);
@endphp

<a href="{{ route($route) }}" wire:navigate
   @if($isActive)
       class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold transition-all duration-300"
       :class="tema === 'default' || tema === '' ? 'bg-white text-blue-600 shadow-sm' : 'bg-white ' + temas[tema].text + ' shadow-sm'"
   @else
       class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200"
   @endif
>
    @if($icon)
        <i class="{{ $icon }} mr-2 text-lg {{ $isActive ? '' : 'opacity-70' }}"></i>
    @endif
    
    {{ $slot }}
</a>