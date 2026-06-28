@props(['routePrefix' => null, 'route', 'icon', 'activeRoute' => null])

@php
    $routeName = $activeRoute ?? $route;
    $isActive = request()->routeIs($routeName) || request()->routeIs($routePrefix .'*');
@endphp

<a href="{{ route($route) }}"
    class="cursor-pointer flex items-center px-2 py-2 w-full text-sm rounded-lg transition-colors"
    :class="{{ $isActive ? 'true' : 'false' }} ? temas[tema].bgTwo + ' ' + temas[tema].text : 'text-gray-600 hover:bg-gray-50'">
    
    <i class='bx {{ $icon }} text-lg mr-2' 
       :class="{{ $isActive ? 'true' : 'false' }} ? temas[tema].text : 'text-gray-400'"></i>
    {{ $slot }}
</a>