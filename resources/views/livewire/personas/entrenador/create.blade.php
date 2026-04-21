<div class="max-w-4xl mx-auto py-8 px-4">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrar Nuevo Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">La contraseña temporal será el número de cédula del usuario.</p>
        </div>
        <a href="{{ route('personas.entrenadores.index') }}" class="text-gray-500 hover:text-gray-700 transition" wire:navigate>
            <i class='bx bx-arrow-back mr-1'></i> Volver
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form wire:submit="guardar" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2">
                    <x-input-label value="Documento de Identidad" />
                    <div class="flex mt-1">
                        <select wire:model="nacionalidad_id" @disabled($personaExiste) class="{{ $personaExiste ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }} rounded-l-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                            <option value="">Nacionalidad</option>
                            @foreach($nacionalidad_collection as $nacionalidad)
                                <option value="{{ $nacionalidad->id }}">{{ strtoupper($nacionalidad->nombre_nacionalidad) }}</option>
                            @endforeach
                        </select>
                        <x-text-input wire:model.blur="cedula" type="text" class="rounded-l-none block w-full" placeholder="Ej: 12345678" />
                    </div>
                    <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                    <x-input-error :messages="$errors->get('nacionalidad_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="nombre" value="Nombres" />
                    <x-text-input wire:model="nombre" id="nombre" type="text" disabled="{{$personaExiste}}" class="block mt-1 w-full {{ $personaExiste ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}" />
                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="apellido" value="Apellidos" />
                    <x-text-input wire:model="apellido" id="apellido" type="text" disabled="{{$personaExiste}}" class="block mt-1 w-full {{ $personaExiste ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}" />
                    <x-input-error :messages="$errors->get('apellido')" class="mt-2" />
                </div>

                @if($personaExiste)
                    <div class="col-span-1 md:col-span-2 mt-2 text-sm text-sky-700 bg-sky-50 border-l-4 border-sky-500 p-3 rounded flex items-center">
                        <i class='bx bx-info-circle text-xl mr-2'></i>
                        <span><strong>Persona encontrada:</strong> Los datos se han autocompletado. Proceda a elegir la disciplina para registrarlo como entrenador.</span>
                    </div>
                @endif

                <div class="col-span-1 md:col-span-2 pt-4 border-t border-gray-100">
                    <x-input-label value="Disciplina Deportiva" />
                    <div class="flex mt-1">
                        <select wire:model="disciplina_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 bg-gray-50">
                            <option value="">Seleccione una disciplina...</option>
                            @foreach($disciplina_collection as $disciplina)
                                <option value="{{ $disciplina->id }}">{{ strtoupper($disciplina->nombre_disciplina) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-input-error :messages="$errors->get('disciplina_id')" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end pt-6 mt-2 border-t border-gray-100">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded-lg font-medium transition flex items-center" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="guardar">Registrar Entrenador</span>
                    <span wire:loading wire:target="guardar">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i> Guardando...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>