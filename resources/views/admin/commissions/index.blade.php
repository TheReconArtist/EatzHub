<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6 ">
                <h1 class="text-3xl font-bold text-gray-800">Commission Configuration</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.commissions.create') }}" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded">
                        New Configuration
                    </a>
                    <a href="{{ route('admin.commissions.override') }}" class="bg-secondary hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Override Panel
                    </a>
                    <a href="{{ route('admin.commissions.history') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                        History
                    </a>
                </div>
            </div>

            <!-- Configuraciones Globales -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 bg-blue-50">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Global Configurations</h3>
                    <p class="mt-1 text-sm text-gray-500">These settings affect all restaurants</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate %</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">State</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Validity</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($globalSettings as $setting)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $setting->name }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($setting->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->rate }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($setting->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                    @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($setting->start_time && $setting->end_time)
                                        {{ $setting->start_time->format('d/m/Y H:i') }} - {{ $setting->end_time->format('d/m/Y H:i') }}
                                    @elseif($setting->start_time)
                                        From {{ $setting->start_time->format('d/m/Y H:i') }}
                                    @else
                                        Permanent
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->priority }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.commissions.edit', $setting->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('admin.commissions.destroy', $setting->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this configuration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        <form action="{{ route('admin.commissions.toggle', $setting->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-amber-600 hover:text-amber-900">
                                                {{ $setting->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No global configurations registered</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Configuraciones por Restaurante -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 bg-red-50">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Restaurant Configurations</h3>
                    <p class="mt-1 text-sm text-gray-500">Specific commissions for individual restaurants</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restaurant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate %</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">State</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Validity</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($restaurantSettings as $setting)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $setting->name }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($setting->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $setting->restaurant->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->rate }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($setting->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                    @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($setting->start_time && $setting->end_time)
                                        {{ $setting->start_time->format('d/m/Y H:i') }} - {{ $setting->end_time->format('d/m/Y H:i') }}
                                    @elseif($setting->start_time)
                                        From {{ $setting->start_time->format('d/m/Y H:i') }}
                                    @else
                                        Permanent
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.commissions.edit', $setting->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('admin.commissions.destroy', $setting->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this configuration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        <form action="{{ route('admin.commissions.toggle', $setting->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-amber-600 hover:text-amber-900">
                                                {{ $setting->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No restaurant configurations registered</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Configuraciones Especiales -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 bg-purple-50">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Special Configurations</h3>
                    <p class="mt-1 text-sm text-gray-500">Dynamic rules based on events, time, weather or demand</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate %</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">State</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Validity</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Conditions</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($specialEventSettings as $setting)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $setting->name }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($setting->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @switch($setting->type)
                                        @case('special_event')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Special Event</span>
                                            @break
                                        @case('time_based')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Time-Based</span>
                                            @break
                                        @case('weather_based')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Weather-Based</span>
                                            @break
                                        @case('demand_based')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Demand-Based</span>
                                            @break
                                        @default
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $setting->type }}</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->rate }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($setting->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                    @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($setting->start_time && $setting->end_time)
                                        {{ $setting->start_time->format('d/m/Y H:i') }} - {{ $setting->end_time->format('d/m/Y H:i') }}
                                    @elseif($setting->start_time)
                                        From {{ $setting->start_time->format('d/m/Y H:i') }}
                                    @else
                                        Permanent
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($setting->conditions)
                                        <a href="#" class="text-blue-600 hover:text-blue-900" onclick="alert('{{ str_replace('"', '\"', $setting->conditions) }}')">View conditions</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.commissions.edit', $setting->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('admin.commissions.destroy', $setting->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this configuration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        <form action="{{ route('admin.commissions.toggle', $setting->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-amber-600 hover:text-amber-900">
                                                {{ $setting->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No special configurations registered</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Acciones masivas -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Mass Actions</h3>
                
                <div class="flex space-x-4">
                    <form action="{{ route('admin.commissions.toggle-all') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="activate">
                        <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md">
                            Activate All
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.commissions.toggle-all') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="deactivate">
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-md">
                            Deactivate All
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 