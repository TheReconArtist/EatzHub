<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6 ">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Detalles de Configuración de Comisión') }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.commissions.edit', $commissionSetting->id) }}" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded">
                        {{ __('Editar') }}
                    </a>
                    <a href="{{ route('admin.commissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        {{ __('Volver') }}
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-md rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ __('Información General') }}</h2>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Nombre') }}</p>
                            <p class="text-lg">{{ $commissionSetting->name }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Tipo') }}</p>
                            <p class="text-lg">
                                @switch($commissionSetting->type)
                                    @case('global')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ __('Global') }}
                                        </span>
                                        @break
                                    @case('restaurant')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            {{ __('Específico por restaurante') }}
                                        </span>
                                        @break
                                    @case('special_event')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ __('Evento Especial') }}
                                        </span>
                                        @break
                                    @case('time_based')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            {{ __('Basado en horario') }}
                                        </span>
                                        @break
                                    @case('weather_based')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                            {{ __('Basado en clima') }}
                                        </span>
                                        @break
                                    @case('demand_based')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ __('Basado en demanda') }}
                                        </span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $commissionSetting->type }}
                                        </span>
                                @endswitch
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Tasa de Comisión') }}</p>
                            <p class="text-lg font-bold text-primary">{{ $commissionSetting->rate }}%</p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Estado') }}</p>
                            <p class="text-lg">
                                @if($commissionSetting->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ __('Activo') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ __('Inactivo') }}
                                    </span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Prioridad') }}</p>
                            <p class="text-lg">{{ $commissionSetting->priority }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ __('Detalles Adicionales') }}</h2>
                        
                        @if($commissionSetting->type === 'restaurant' && $commissionSetting->restaurant)
                            <div class="mb-4">
                                <p class="text-sm font-medium text-gray-500">{{ __('Restaurante') }}</p>
                                <p class="text-lg">{{ $commissionSetting->restaurant->name }}</p>
                            </div>
                        @endif
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Fecha de Inicio') }}</p>
                            <p class="text-lg">
                                {{ $commissionSetting->start_time ? $commissionSetting->start_time->format('d/m/Y H:i') : __('No definido') }}
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Fecha de Fin') }}</p>
                            <p class="text-lg">
                                {{ $commissionSetting->end_time ? $commissionSetting->end_time->format('d/m/Y H:i') : __('No definido') }}
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Fecha de Creación') }}</p>
                            <p class="text-lg">{{ $commissionSetting->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('Última Actualización') }}</p>
                            <p class="text-lg">{{ $commissionSetting->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ __('Descripción') }}</h2>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $commissionSetting->description ?? __('Sin descripción') }}</p>
                    </div>
                </div>
                
                @if(in_array($commissionSetting->type, ['special_event', 'weather_based', 'demand_based', 'time_based']) && $commissionSetting->conditions)
                    <div class="mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ __('Condiciones') }}</h2>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <pre class="text-sm text-gray-700 overflow-auto">{{ json_encode($commissionSetting->conditions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif
                
                <div class="mt-6 flex justify-end space-x-4">
                    <form action="{{ route('admin.commissions.toggle', $commissionSetting->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded">
                            {{ $commissionSetting->is_active ? __('Desactivar') : __('Activar') }}
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.commissions.destroy', $commissionSetting->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Está seguro de eliminar esta configuración? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Eliminar') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 