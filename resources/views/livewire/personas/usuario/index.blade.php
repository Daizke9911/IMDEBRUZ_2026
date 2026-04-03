<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Administradores del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Gestión del personal directivo de IMDEBRUZ</p>
        </div>
        
        <a href="{{ route('personas.usuarios.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors shadow-sm">
            <i class='bx bx-plus text-xl mr-2'></i>
            Nuevo Administrador
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="p-4 font-semibold">Cédula</th>
                        <th class="p-4 font-semibold">Nombre y Apellido</th>
                        <th class="p-4 font-semibold">Correo Electrónico</th>
                        <th class="p-4 font-semibold">Teléfono</th>
                        <th class="p-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($administradores as $admin)
                        <tr class="hover:bg-slate-50 transition-colors">
                            
                            <td class="p-4 text-gray-700 font-medium">
                                {{ $admin->persona->nacionalidad }}-{{ $admin->persona->cedula }}
                            </td>
                            
                            <td class="p-4 text-gray-900">
                                {{ $admin->persona->nombre }} {{ $admin->persona->apellido }}
                            </td>
                            
                            <td class="p-4 text-gray-600">
                                {{ $admin->persona->correo }}
                            </td>
                            
                            <td class="p-4 text-gray-600">
                                @if($admin->persona->prefijo)
                                    {{ $admin->persona->prefijo->codigo }} 
                                @endif
                                {{ $admin->persona->telefono ?? 'No registrado' }}
                            </td>
                            
                            <td class="p-4">
                                <div class="flex items-center justify-center space-x-3">
                                    <button class="text-blue-500 hover:text-blue-700 transition-colors p-1" title="Editar Administrador">
                                        <i class='bx bx-edit text-xl'></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700 transition-colors p-1" title="Eliminar Administrador">
                                        <i class='bx bx-trash text-xl'></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class='bx bx-group text-5xl mb-3 text-teal-200'></i>
                                    <p class="text-lg font-medium text-gray-700">No hay administradores registrados</p>
                                    <p class="text-sm mt-1">Haz clic en "Nuevo Administrador" para comenzar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($administradores->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $administradores->links() }}
            </div>
        @endif
    </div>
</div>