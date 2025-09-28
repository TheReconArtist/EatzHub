<x-admin-layout>
    <div class="py-3">
        <div class="max-w-full mx-auto px-3 sm:px-4 lg:px-6">
            <!-- Header compacto -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 space-y-2 sm:space-y-0">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Sellers & Payments</h1>
                    <p class="text-gray-600 text-sm">Manage territorial and local sellers</p>
                </div>
                <a href="{{ route('admin.sellers.territorial.reports') }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-chart-line mr-1.5"></i> Reports
                </a>
            </div>

            <!-- Alertas compactas -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 text-green-800 px-3 py-2 rounded mb-3 text-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 text-red-800 px-3 py-2 rounded mb-3 text-sm" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Stats compactas -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-users text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Total</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['total_sellers']) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-map-marked-alt text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Territorial</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['territorial_sellers']) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-store text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Restaurants</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['assigned_restaurants']) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-yellow-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-map text-yellow-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Territories</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['total_territories']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros compactos -->
            <div class="bg-white shadow-sm rounded-lg mb-4 border">
                <div class="px-3 py-2 border-b">
                    <h3 class="text-sm font-medium text-gray-900">Filters</h3>
                </div>
                <div class="p-3">
                    <form method="GET" action="{{ route('admin.sellers.territorial.index') }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
                            <select name="type" class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="territorial" {{ request('type') === 'territorial' ? 'selected' : '' }}>Territorial</option>
                                <option value="local" {{ request('type') === 'local' ? 'selected' : '' }}>Local</option>
                            </select>
                            
                            <select name="status" class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>

                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search..." 
                                class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de sellers -->
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-3 py-2 border-b flex justify-between items-center">
                    <h3 class="text-sm font-medium text-gray-900">Sellers ({{ $sellers->total() }})</h3>
                </div>
                
                @if($sellers->count() > 0)
                    <!-- Vista desktop -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Seller</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Commission</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Restaurants</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($sellers as $seller)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-{{ $seller->is_active ? 'green' : 'gray' }}-100 flex items-center justify-center mr-2">
                                                <i class="fas fa-user text-{{ $seller->is_active ? 'green' : 'gray' }}-600 text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $seller->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $seller->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($seller->seller_type === 'territorial')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-800">
                                                <i class="fas fa-map-marked-alt mr-1"></i> Territorial
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-800">
                                                <i class="fas fa-user mr-1"></i> Local
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-sm">
                                        {{ $seller->seller_type === 'territorial' ? $seller->territorial_commission_rate : $seller->commission_percentage }}%
                                    </td>
                                    <td class="px-3 py-2 text-sm">
                                        {{ $seller->affiliatedRestaurants->count() }}
                                        @if($seller->seller_type === 'territorial')
                                            <span class="text-xs text-gray-500">({{ $seller->territories->count() }} territories)</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs bg-{{ $seller->is_active ? 'green' : 'red' }}-100 text-{{ $seller->is_active ? 'green' : 'red' }}-800">
                                            {{ $seller->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <div class="flex justify-end space-x-1">
                                            <a href="{{ route('admin.sellers.territorial.edit', $seller) }}" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            @if($seller->seller_type === 'territorial')
                                                <a href="{{ route('admin.sellers.territorial.assign-restaurants', $seller) }}" 
                                                    class="p-1.5 text-green-600 hover:bg-green-50 rounded">
                                                    <i class="fas fa-store text-xs"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Vista móvil -->
                    <div class="lg:hidden divide-y divide-gray-200">
                        @foreach($sellers as $seller)
                        <div class="px-3 py-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3 flex-1">
                                    <div class="w-10 h-10 rounded-full bg-{{ $seller->is_active ? 'green' : 'gray' }}-100 flex items-center justify-center">
                                        <i class="fas fa-user text-{{ $seller->is_active ? 'green' : 'gray' }}-600 text-sm"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $seller->name }}</h4>
                                            @if($seller->seller_type === 'territorial')
                                                <span class="px-1.5 py-0.5 rounded text-xs bg-blue-100 text-blue-800">T</span>
                                            @else
                                                <span class="px-1.5 py-0.5 rounded text-xs bg-gray-100 text-gray-800">L</span>
                                            @endif
                                            <span class="px-1.5 py-0.5 rounded text-xs bg-{{ $seller->is_active ? 'green' : 'red' }}-100 text-{{ $seller->is_active ? 'green' : 'red' }}-800">
                                                {{ $seller->is_active ? 'A' : 'I' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 truncate">{{ $seller->email }}</p>
                                        <div class="flex items-center space-x-3 text-xs text-gray-500 mt-1">
                                            <span>{{ $seller->seller_type === 'territorial' ? $seller->territorial_commission_rate : $seller->commission_percentage }}%</span>
                                            <span>{{ $seller->affiliatedRestaurants->count() }} rest.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <a href="{{ route('admin.sellers.territorial.edit', $seller) }}" 
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    @if($seller->seller_type === 'territorial')
                                        <a href="{{ route('admin.sellers.territorial.assign-restaurants', $seller) }}" 
                                            class="p-2 text-green-600 hover:bg-green-50 rounded">
                                            <i class="fas fa-store text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Paginación -->
                    @if($sellers->hasPages())
                        <div class="px-3 py-2 border-t">
                            {{ $sellers->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-6">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-users text-gray-400"></i>
                        </div>
                        <h3 class="text-sm font-medium text-gray-900">No sellers found</h3>
                        <p class="text-xs text-gray-500">No sellers match your filters.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout> 