@props(['routePrefix' => null , 'route', 'icon', 'active' => false])

@php
    $isActive = $active 
        || request()->routeIs($route) 
        || request()->is($route . '.*') 
        || ($routePrefix && request()->routeIs($routePrefix . '.*'));
@endphp

<a href="{{ route($route) }}"
   class="flex items-center px-2 py-3 rounded-lg transition-colors group"
   :class="{{ $isActive ? 'true' : 'false' }} ? temas[tema].bgThre + ' ' + temas[tema].text + ' shadow-inner' : 'text-gray-600 hover:bg-white'">
    
    <i class='bx {{ $icon }} text-xl mr-3 transition-opacity group-hover:opacity-80' 
       :class="{{ $isActive ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-500'"></i>
    <span class="font-medium">{{ $slot }}</span>
</a>