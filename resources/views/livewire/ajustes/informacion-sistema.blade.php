<x-ajustes-layout active="informacion">
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-slate-50 px-8 py-5 border-b border-gray-200 flex items-center">
            <div class="h-10 w-10 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mr-4 shrink-0" :class="temas[tema].bg + ' bg-opacity-20 ' + temas[tema].text">
                <i class='bx bxs-server text-2xl'></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Información del Sistema</h3>
                <p class="text-xs text-gray-500">Detalles técnicos de la plataforma y canales de soporte.</p>
            </div>
        </div>

        <div class="p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- TARJETA DE VERSIÓN Y ESTADO --}}
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5">
                        <i class='bx bx-rocket text-9xl'></i>
                    </div>
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                        <i class='bx bx-info-circle mr-2 text-lg' :class="temas[tema].text"></i> Acerca de la App
                    </h4>
                    
                    <div class="space-y-3 relative z-10">
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Sistema / Plataforma</span>
                            <span class="font-medium text-gray-800">{{ $app_name }}</span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Versión de Lanzamiento</span>
                            <span class="inline-block px-2 py-1 bg-white border border-gray-200 rounded text-xs font-bold text-gray-600 mt-1">
                                v{{ $app_version }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Zona Horaria del Servidor</span>
                            <span class="font-medium text-gray-800">{{ $timezone }}</span>
                        </div>
                    </div>
                </div>

                {{-- TARJETA DE NÚCLEO TÉCNICO --}}
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5">
                        <i class='bx bx-code-block text-9xl'></i>
                    </div>
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                        <i class='bx bx-chip mr-2 text-lg' :class="temas[tema].text"></i> Núcleo Técnico
                    </h4>
                    
                    <div class="space-y-3 relative z-10">
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Entorno de Ejecución</span>
                            @if($environment === 'local')
                                <span class="inline-flex items-center mt-1 px-2 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded border border-amber-200 uppercase">
                                    <i class='bx bx-laptop mr-1'></i> Desarrollo (Local)
                                </span>
                            @else
                                <span class="inline-flex items-center mt-1 px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded border border-emerald-200 uppercase">
                                    <i class='bx bx-cloud mr-1'></i> Producción
                                </span>
                            @endif
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Versión de Laravel</span>
                            <span class="font-medium text-gray-800 flex items-center">
                                <i class='bx bxl-sketch text-red-500 mr-1'></i> {{ $laravel_version }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-400 uppercase">Versión de PHP</span>
                            <span class="font-medium text-gray-800 flex items-center">
                                <i class='bx bxl-php text-indigo-500 mr-1 text-lg'></i> {{ $php_version }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- TARJETA DE SOPORTE Y CRÉDITOS --}}
                <div class="col-span-1 md:col-span-2 bg-blue-50/50 p-6 rounded-xl border border-blue-100 flex flex-col items-center justify-between transition-colors duration-300" :class="temas[tema].bg + ' bg-opacity-5 border-opacity-20'">
                    
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="h-12 w-12 rounded-full flex items-center justify-center mr-4 text-white shadow-sm transition-colors duration-300" :class="temas[tema].bg">
                            <i class='bx bx-support text-2xl'></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-lg">¿Necesitas ayuda con el sistema?</h4>
                            <p class="text-sm text-gray-600">Contacta al administrador general o al equipo de soporte técnico.</p>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-2 w-full md:w-auto">
                        <a href="mailto:soporte@tudominio.com" class="bg-white hover:bg-gray-50 border border-gray-200 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 flex items-center justify-center transition-colors shadow-sm">
                            <i class='bx bx-phone mr-2 text-gray-400'></i> 0424-5443085
                        </a>
                        <div class="text-center md:text-right mt-1">
                            <span class="text-[10px] text-gray-400 font-medium">Desarrollado por <b class="text-gray-500">Universitarios del Trayecto IV / Universidad Politécnica Territorial de Yaracuy "Aristides Bastidas"</b></span>
                        </div>
                    </div>
                    
                </div>

            </div>

        </div>
    </div>

</x-ajustes-layout>