@props(['routePrefix' => null , 'route', 'icon', 'active' => false])

@php
    $isActive = $active 
        || request()->routeIs($route) 
        || request()->is($route . '.*') 
        || ($routePrefix && request()->routeIs($routePrefix . '.*'));
@endphp

<a href="{{ route($route) }}"
   class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group"
   :class="{{ $isActive ? 'true' : 'false' }} 
        ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner font-semibold ring-1 ring-black/5' 
        : 'text-gray-600 hover:bg-white hover:text-gray-900 hover:shadow-sm'">
    
    <i class='bx {{ $icon }} text-xl mr-3 transition-opacity group-hover:opacity-90' 
       :class="{{ $isActive ? 'true' : 'false' }} 
            ? temas[tema].text 
            : 'text-gray-500 group-hover:text-gray-700'"></i>
    <span class="font-medium">{{ $slot }}</span>
</a>