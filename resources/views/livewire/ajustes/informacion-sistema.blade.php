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

        <div class="p-2 lg:p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NUEVA TARJETA: PROPUESTA TECNOLÓGICA Y MARCO LEGAL --}}
                <div class="col-span-1 md:col-span-2 bg-gray-50 p-2 lg:p-6 rounded-xl border border-gray-100 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5">
                        <i class='bx bx-rocket text-9xl'></i>
                    </div>

                    <!-- Logo Olympus -->
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('img/olympus_logo.png') }}" alt="Logo Olympus" class="h-40 w-auto">
                    </div>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center justify-center">
                        <i class='bx bx-rocket mr-2 text-lg' :class="temas[tema].text"></i> Olympus: Automatización y Nuevas Herramientas para Entrenadores
                    </h4>

                    <div class="space-y-4 relative z-10 text-gray-700 text-sm leading-relaxed">
                        <p>
                            <strong>Olympus</strong> es una propuesta tecnológica integral diseñada para <strong>automatizar y optimizar</strong> los procesos administrativos, deportivos y sociales del <strong>Instituto Municipal de Deporte del Municipio Bruzual (IMDEBRUZ)</strong>. Su desarrollo responde a la necesidad de centralizar, dar trazabilidad y agilizar las tareas cotidianas de la institución, liberando tiempo para que el personal se enfoque en lo más importante: el desarrollo deportivo.
                        </p>
                        <p>
                            Además de digitalizar los procesos manuales existentes (registros en papel, planillas de asistencia, control de atletas y entrenadores), Olympus ofrece un conjunto de <strong>herramientas innovadoras</strong> que los entrenadores pueden utilizar para elevar la calidad de sus entrenamientos y el seguimiento de sus atletas.
                        </p>

                        <div class="bg-white/80 p-4 rounded-lg border border-gray-200">
                            <h5 class="font-bold text-gray-800 flex items-center gap-2 mb-2">
                                <i class='bx bx-check-shield text-teal-600'></i> Cumplimiento con el Marco Legal Venezolano
                            </h5>
                            <ul class="list-disc pl-5 space-y-1 text-gray-700">
                                <li>
                                    <strong>Constitución de la República Bolivariana de Venezuela:</strong> Fomento del uso de tecnologías libres y acceso a la información (Art. 110).
                                </li>
                                <li>
                                    <strong>Ley de Infogobierno:</strong> Promueve el uso de software libre en la administración pública nacional, estadal y municipal. El sistema está construido íntegramente con herramientas de código abierto (Laravel, Livewire, PostgreSQL, etc.), alineándose con esta normativa.
                                </li>
                                <li>
                                    <strong>Decreto Presidencial N° 3.390:</strong> Establece que los entes públicos deben emplear software libre desarrollado con estándares abiertos. Todo el código fuente de la plataforma es accesible y modificable.
                                </li>
                                <li>
                                    <strong>Ley Orgánica de Protección de Datos Personales:</strong> La plataforma implementa mecanismos de seguridad, cifrado y control de accesos para garantizar la confidencialidad y protección de los datos personales de los atletas, entrenadores y trabajadores registrados.
                                </li>
                            </ul>
                        </div>

                        <div>
                            <h5 class="font-bold text-gray-800 flex items-center gap-2 mb-2">
                                <i class='bx bx-list-check text-teal-600'></i> Funcionalidades Principales del Sistema
                            </h5>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 list-disc pl-5 text-gray-700">
                                <li>Gestión integral de <strong>atletas, entrenadores y trabajadores</strong> (expedientes, roles, accesos).</li>
                                <li>Administración de <strong>escuelas, clubes e instalaciones deportivas</strong>.</li>
                                <li>Control de <strong>disciplinas deportivas</strong> y asignación a atletas y clubes.</li>
                                <li><strong>Agenda deportiva anual</strong> con calendario de actividades, fases y registro de asistencia.</li>
                                <li>Módulo de <strong>logros y reconocimientos</strong> con ranking de atletas, entrenadores y clubes.</li>
                                <li><strong>Núcleo nutricional</strong> con planes alimenticios, evaluación antropométrica y seguimiento.</li>
                                <li><strong>Planes físicos</strong> con pruebas y resultados para el seguimiento del rendimiento.</li>
                                <li>Módulo de <strong>anuncios y comunicados</strong> para difundir información institucional.</li>
                                <li><strong>Estadísticas deportivas y administrativas</strong> con gráficos interactivos para la toma de decisiones.</li>
                                <li><strong>Auditoría completa</strong> con trazabilidad de acciones y exportación/importación de base de datos.</li>
                                <li><strong>Gestión de usuarios y roles</strong> con permisos diferenciados (Super Admin, Admin, Entrenador, Atleta).</li>
                                <li><strong>API REST</strong> para integración con aplicaciones móviles y sistemas externos.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                {{-- TARJETA DE VERSIÓN Y ESTADO --}}
                <div class="bg-gray-50 p-2 lg:p-6 rounded-xl border border-gray-100 relative overflow-hidden">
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
                <div class="bg-gray-50 p-2 lg:p-6 rounded-xl border border-gray-100 relative overflow-hidden">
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
                <div class="col-span-1 md:col-span-2 flex flex-col items-center justify-between">

                    <div class="flex flex-col space-y-2 w-full md:w-auto">
                        <div class="text-center md:text-right">
                            <span class="text-[10px] text-gray-400 font-medium">Desarrollado por <b class="text-gray-500">Universitarios del Trayecto IV / Universidad Politécnica Territorial de Yaracuy "Arístides Bastidas"</b></span>
                        </div>
                    </div>
                    
                </div>

            </div>

        </div>
    </div>

</x-ajustes-layout>