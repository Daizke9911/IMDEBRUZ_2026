@props(['active' => 'perfil'])

<div class="max-w-6xl mx-auto p-2 sm:px-6 lg:px-8">
    
    {{-- CABECERA DE AJUSTES --}}
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-slate-800">Ajustes del Sistema</h2>
        <p class="text-sm text-gray-500 mt-1">Gestiona tu información personal, seguridad y configuraciones de la plataforma.</p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        
        <div class="w-full md:w-72 shrink-0 h-fit bg-white rounded-2xl shadow-sm border border-gray-200 p-4">
            <nav class="space-y-2">
                
                <a href="{{ route('ajustes.perfil') }}" wire:navigate class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active === 'perfil' ? 'bg-teal-50 text-teal-700 border border-teal-200 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-900 border border-transparent hover:border-gray-200' }}">
                    <i class='bx {{ $active === 'perfil' ? 'bxs-user-detail' : 'bx-user-circle' }} text-xl mr-3 {{ $active === 'perfil' ? 'text-teal-600' : 'text-gray-400' }}'></i>
                    Información de Perfil
                </a>

                <a href="{{ route('ajustes.cambiar-contrasena-perfil') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active === 'password' ? 'bg-teal-50 text-teal-700 border border-teal-200 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-900 border border-transparent hover:border-gray-200' }}">
                    <i class='bx {{ $active === 'password' ? 'bxs-lock-alt' : 'bx-lock-alt' }} text-xl mr-3 {{ $active === 'password' ? 'text-teal-600' : 'text-gray-400' }}'></i>
                    Cambio de Contraseña
                </a>

                <a href="{{ route('ajustes.preguntas')}}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active === 'preguntas' ? 'bg-teal-50 text-teal-700 border border-teal-200 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-900 border border-transparent hover:border-gray-200' }}">
                    <i class='bx {{ $active === 'preguntas' ? 'bxs-shield-plus' : 'bx-shield-quarter' }} text-xl mr-3 {{ $active === 'preguntas' ? 'text-teal-600' : 'text-gray-400' }}'></i>
                    Preguntas de Seguridad
                </a>

                <div class="pt-4 pb-2">
                    <span class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Administración</span>
                </div>

                <a href="{{ route('ajustes.configuracion-sistema') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active === 'configuracion' ? 'bg-teal-50 text-teal-700 border border-teal-200 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-900 border border-transparent hover:border-gray-200' }}">
                    <i class='bx {{ $active === 'configuracion' ? 'bxs-cog' : 'bx-cog' }} text-xl mr-3 {{ $active === 'configuracion' ? 'text-teal-600' : 'text-gray-400' }}'></i>
                    Configuración del Sistema
                </a>

                <a href="{{ route('ajustes.informacion-sistema') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active === 'informacion' ? 'bg-teal-50 text-teal-700 border border-teal-200 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-900 border border-transparent hover:border-gray-200' }}">
                    <i class='bx {{ $active === 'informacion' ? 'bxs-server' : 'bx-server' }} text-xl mr-3 {{ $active === 'informacion' ? 'text-teal-600' : 'text-gray-400' }}'></i>
                    Información del Sistema
                </a>

            </nav>
        </div>

        <div class="flex-1">
            {{ $slot }}
        </div>

    </div>
</div>