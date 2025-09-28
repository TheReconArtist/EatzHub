<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-city mr-2 text-purple-600"></i>Cities Management
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cities.create') }}" class="px-4 py-2 bg-green-600 rounded-md text-white hover:bg-green-700 transition">
                        <i class="fas fa-plus mr-1"></i> Add New City
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <!-- Search and Filter Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form method="GET" action="{{ route('admin.cities.index') }}" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-64">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="Search by city name, zip code, or state..."
                               class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label for="state_id" class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select name="state_id" id="state_id" class="rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                            <option value="">All States</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}" {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }} ({{ $state->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                        @if(request()->hasAny(['search', 'status', 'state_id']))
                            <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                <i class="fas fa-times mr-1"></i> Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-city text-2xl text-purple-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Cities</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $cities->total() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Cities</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $cities->where('is_active', true)->count() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-store text-2xl text-orange-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Restaurants</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $cities->sum('restaurants_count') }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-2xl text-blue-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">With Coordinates</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $cities->whereNotNull('latitude')->whereNotNull('longitude')->count() }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cities Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Cities List
                        <span class="text-sm text-gray-500 ml-2">({{ $cities->total() }} total)</span>
                    </h3>
                </div>
                
                @if($cities->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach($cities as $city)
                            <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <!-- Icon -->
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                                                <i class="fas fa-city text-purple-600 text-xl"></i>
                                            </div>
                                        </div>
                                        
                                        <!-- City Info -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <h4 class="text-lg font-medium text-gray-900 truncate">
                                                    {{ $city->name }}
                                                </h4>
                                                @if($city->zip_code)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ $city->zip_code }}
                                                    </span>
                                                @endif
                                                @if($city->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i>Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times-circle mr-1"></i>Inactive
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <div class="flex items-center space-x-2 mt-1">
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                                    {{ $city->state->name }}, {{ $city->state->country }}
                                                </span>
                                                <span class="text-sm text-gray-400">•</span>
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-hashtag mr-1"></i>
                                                    {{ $city->slug }}
                                                </span>
                                            </div>
                                            
                                            @if($city->description)
                                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($city->description, 100) }}</p>
                                            @endif
                                            
                                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                <span>
                                                    <i class="fas fa-sort-numeric-up mr-1"></i>
                                                    Order: {{ $city->sort_order }}
                                                </span>
                                                <span>
                                                    <i class="fas fa-store mr-1"></i>
                                                    {{ $city->restaurants_count }} restaurants
                                                </span>
                                                @if($city->latitude && $city->longitude)
                                                    <span>
                                                        <i class="fas fa-map-pin mr-1"></i>
                                                        {{ number_format($city->latitude, 4) }}, {{ number_format($city->longitude, 4) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('admin.cities.show', $city) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 p-2 rounded-md hover:bg-indigo-50">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.cities.edit', $city) }}" 
                                           class="text-yellow-600 hover:text-yellow-900 p-2 rounded-md hover:bg-yellow-50">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Toggle Status -->
                                        <form method="POST" action="{{ route('admin.cities.toggle', $city) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="p-2 rounded-md {{ $city->is_active ? 'text-red-600 hover:text-red-900 hover:bg-red-50' : 'text-green-600 hover:text-green-900 hover:bg-green-50' }}"
                                                    onclick="return confirm('Are you sure you want to {{ $city->is_active ? 'deactivate' : 'activate' }} this city?')">
                                                <i class="fas fa-{{ $city->is_active ? 'toggle-off' : 'toggle-on' }}"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Delete -->
                                        @if($city->restaurants_count == 0)
                                            <form method="POST" action="{{ route('admin.cities.destroy', $city) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50"
                                                        onclick="return confirm('Are you sure you want to delete this city? This action cannot be undone.')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 p-2" title="Cannot delete - in use by restaurants">
                                                <i class="fas fa-trash"></i>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    
                    <!-- Pagination -->
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $cities->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-city text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No cities found</h3>
                        <p class="text-gray-500 mb-4">
                            @if(request()->hasAny(['search', 'status', 'state_id']))
                                No cities match your current filters.
                            @else
                                Get started by creating your first city.
                            @endif
                        </p>
                        @if(request()->hasAny(['search', 'status', 'state_id']))
                            <a href="{{ route('admin.cities.index') }}" class="text-indigo-600 hover:text-indigo-500">
                                Clear filters
                            </a>
                        @else
                            <a href="{{ route('admin.cities.create') }}" class="text-indigo-600 hover:text-indigo-500">
                                Create your first city
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
