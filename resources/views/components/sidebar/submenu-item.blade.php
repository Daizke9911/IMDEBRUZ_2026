@props(['routePrefix' => null, 'route', 'icon', 'activeRoute' => null])

@php
    $routeName = $activeRoute ?? $route;
    $isActive = request()->routeIs($routeName) || request()->routeIs($routePrefix .'*');
@endphp

<a href="{{ route($route) }}"
    class="cursor-pointer flex items-center px-3 py-2 w-full text-sm rounded-lg transition-all duration-200"
    :class="{{ $isActive ? 'true' : 'false' }} 
        ? temas[tema].bgTwo + ' ' + temas[tema].text + ' font-semibold ring-1 ring-black/5' 
        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'">
    
    <i class='bx {{ $icon }} text-lg mr-2' 
       :class="{{ $isActive ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
    {{ $slot }}
</a>