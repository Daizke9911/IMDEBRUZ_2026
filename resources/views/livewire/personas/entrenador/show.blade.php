<div class="max-w-5xl mx-auto py-8 px-4">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Perfil del Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">Detalles completos del usuario del sistema</p>
        </div>
        <a href="{{ route('personas.entrenadores.index') }}" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm" wire:navigate>
            <i class='bx bx-arrow-back mr-2'></i> Volver a la lista
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        {{-- CABECERA DEL PERFIL --}}
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">
            
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white">
                @if ($entrenador->foto_perfil)
                    <img src="{{ asset('storage/' . $entrenador->foto_perfil) }}" alt="Foto de {{ $entrenador->nombre }}" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i class='bx bx-user text-6xl'></i>
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $entrenador->nombre }} {{ $entrenador->apellido }}</h1>
                <div class="mt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
                    
                    <span class="px-3 py-1 bg-sky-100 text-sky-800 text-xs font-semibold rounded-full uppercase tracking-wider border border-sky-200">
                        Entrenador de {{ $entrenador->entrenador->disciplina->nombre_disciplina }}
                    </span>
                    
                    <span class="text-sm text-gray-600 flex items-center font-medium bg-white px-2 py-1 rounded-md border border-gray-200">
                        <i class='bx bx-id-card mr-1 text-gray-400'></i> 
                        {{ strtoupper($entrenador->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $entrenador->cedula }}
                    </span>

                    {{-- ETIQUETAS DINÁMICAS DE ESTADO DE CUENTA --}}
                    @if($entrenador->sin_cuenta)
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded border border-gray-200 flex items-center">
                            <i class='bx bx-user-x mr-1'></i> Sin Cuenta
                        </span>
                    @elseif($entrenador->cuenta_suspendida)
                        <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-medium rounded border border-red-200 flex items-center">
                            <i class='bx bx-block mr-1'></i> Acceso Revocado
                        </span>
                    @elseif($entrenador->primer_inicio)
                        <span class="px-2 py-1 bg-yellow-50 text-yellow-700 text-xs font-medium rounded border border-yellow-200 flex items-center">
                            <i class='bx bx-key mr-1'></i> Clave Temporal
                        </span>
                    @else
                        <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-medium rounded border border-green-200 flex items-center">
                            <i class='bx bx-check-shield mr-1'></i> Cuenta Activa
                        </span>
                    @endif
                </div>
            </div>
            
            <div>
                <button wire:click="$dispatch('editar-entrenador', { id: {{ $entrenador->id }} })" class="bg-teal-50 text-teal-600 border border-teal-200 hover:bg-teal-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class='bx bx-edit mr-2'></i> Editar Perfil
                </button>
            </div>
        </div>

        <div class="p-8">

            @if($entrenador->perfil_completo)
                
                {{-- SECCIÓN 1: INFORMACIÓN PERSONAL --}}
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                        <i class='bx bx-user-circle mr-2 text-teal-600 text-xl'></i> Información Personal
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-100">
                        
                        <div>
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-envelope text-gray-400 mr-2 text-lg'></i>
                                {{ $entrenador->correo ?? 'No registrado'}}
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Teléfono</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-phone text-gray-400 mr-2 text-lg'></i>
                                @if($entrenador->prefijo)
                                    0{{ $entrenador->prefijo->codigo_operadora }}-
                                @endif
                                {{ $entrenador->telefono ?? 'No registrado' }}
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-calendar text-gray-400 mr-2 text-lg'></i>
                                @if($entrenador->fecha_nacimiento)
                                    {{ \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->format('d/m/Y') }}
                                    <span class="ml-2 text-sm text-gray-500 font-normal">({{ \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->age }} años)</span>
                                @else
                                    No registrada
                                @endif
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Género</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-user-pin text-gray-400 mr-2 text-lg'></i>
                                {{ $entrenador->genero->descripcion ?? 'No registrado' }}
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Dirección de Domicilio</span>
                            <div class="text-gray-900 font-medium flex items-start">
                                <i class='bx bx-map text-gray-400 mr-2 text-lg mt-0.5'></i>
                                {{ $entrenador->direccion ?? 'No registrada' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECCIÓN 2: INFORMACIÓN LABORAL/PROFESIONAL --}}
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                        <i class='bx bx-briefcase text-teal-600 text-xl mr-2'></i> Información Profesional
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-blue-50/50 p-6 rounded-xl border border-blue-100">
                        
                        <div>
                            <span class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-1">Años de Experiencia</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-timer text-blue-400 mr-2 text-xl'></i>
                                {{ $entrenador->entrenador->experiencia_anios }} años
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-1">Fecha de Ingreso a la Institución</span>
                            <div class="text-gray-900 font-medium flex items-center">
                                <i class='bx bx-calendar-star text-blue-400 mr-2 text-xl'></i>
                                {{ \Carbon\Carbon::parse($entrenador->entrenador->fecha_ingreso)->format('d/m/Y') }}
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <span class="block text-xs font-bold text-blue-800 uppercase tracking-wider mb-2">Certificaciones y Estudios</span>
                            <div class="bg-white p-4 rounded-lg border border-blue-100 text-gray-700 whitespace-pre-wrap font-medium">
                                {{ $entrenador->entrenador->certificaciones }}
                            </div>
                        </div>

                    </div>
                </div>

            @else
                {{-- PANTALLA DE PERFIL INCOMPLETO --}}
                <div class="bg-amber-50/50 border-2 border-dashed border-amber-200 rounded-2xl p-10 flex flex-col items-center justify-center text-center">
                    
                    <div class="h-20 w-20 bg-amber-100 text-amber-500 rounded-full flex items-center justify-center mb-5 shadow-sm">
                        <i class='bx bx-id-card text-4xl'></i>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Perfil Básico de Entrenador</h3>
                    
                    <p class="text-slate-600 max-w-lg mb-6 leading-relaxed">
                        Este entrenador ha sido registrado con sus datos de identificación básicos y disciplina. Aún debe completar su expediente profesional (experiencia, certificaciones) y sus datos de contacto.
                    </p>
                    
                    <div class="inline-flex items-center text-sm text-sky-700 bg-sky-50 border border-sky-200 px-4 py-3 rounded-lg font-medium shadow-sm">
                        <i class='bx bx-info-circle mr-2 text-xl'></i>
                        Puede completar estos datos editando su perfil manualmente, o esperando a que el entrenador inicie sesión por primera vez.
                    </div>
                    
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL DE EDICIÓN --}}
    <livewire:personas.entrenador.edit />

</div>