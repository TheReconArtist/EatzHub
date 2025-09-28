<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-city mr-2 text-purple-600"></i>City Details
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cities.edit', $city) }}" class="px-4 py-2 bg-yellow-600 rounded-md text-white hover:bg-yellow-700 transition">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to List
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- City Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-16 h-16 rounded-lg bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-city text-purple-600 text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ $city->name }}</h2>
                                <p class="text-sm text-gray-500">{{ $city->state->name }}, {{ $city->state->country }}</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Status</label>
                                @if($city->is_active)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-2"></i>Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-2"></i>Inactive
                                    </span>
                                @endif
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">State</label>
                                <div class="flex items-center space-x-2 mt-1">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    <span class="text-sm text-gray-900">{{ $city->state->name }} ({{ $city->state->code }})</span>
                                    <a href="{{ route('admin.states.show', $city->state) }}" class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-external-link-alt text-xs"></i>
                                    </a>
                                </div>
                            </div>

                            @if($city->zip_code)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">ZIP Code</label>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mt-1">
                                    {{ $city->zip_code }}
                                </span>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Slug</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $city->slug }}</p>
                            </div>

                            @if($city->description)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Description</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $city->description }}</p>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Sort Order</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $city->sort_order }}</p>
                            </div>

                            @if($city->latitude && $city->longitude)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Coordinates</label>
                                <div class="mt-1 space-y-1">
                                    <p class="text-sm text-gray-900">
                                        <i class="fas fa-map-pin mr-1"></i>
                                        {{ number_format($city->latitude, 6) }}, {{ number_format($city->longitude, 6) }}
                                    </p>
                                    <a href="https://maps.google.com/?q={{ $city->latitude }},{{ $city->longitude }}" 
                                       target="_blank" 
                                       class="inline-flex items-center text-xs text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-external-link-alt mr-1"></i>View on Google Maps
                                    </a>
                                </div>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Restaurants in City</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $restaurants->total() }} restaurants</p>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">Quick Actions</h3>
                            <div class="flex flex-col space-y-2">
                                <a href="{{ route('admin.cities.edit', $city) }}" 
                                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    <i class="fas fa-edit mr-2"></i>Edit Details
                                </a>

                                <form method="POST" action="{{ route('admin.cities.toggle', $city) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md {{ $city->is_active ? 'text-red-700 bg-red-100 hover:bg-red-200 focus:ring-red-500' : 'text-green-700 bg-green-100 hover:bg-green-200 focus:ring-green-500' }} focus:outline-none focus:ring-2 focus:ring-offset-2"
                                            onclick="return confirm('Are you sure you want to {{ $city->is_active ? 'deactivate' : 'activate' }} this city?')">
                                        <i class="fas fa-{{ $city->is_active ? 'toggle-off' : 'toggle-on' }} mr-2"></i>
                                        {{ $city->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                @if($restaurants->total() == 0)
                                    <form method="POST" action="{{ route('admin.cities.destroy', $city) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                                onclick="return confirm('Are you sure you want to delete this city? This action cannot be undone.')">
                                            <i class="fas fa-trash mr-2"></i>Delete
                                        </button>
                                    </form>
                                @else
                                    <div class="text-xs text-gray-500 text-center py-2">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Cannot delete - in use by {{ $restaurants->total() }} restaurants
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restaurants in this City -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">
                                Restaurants in {{ $city->name }}
                                <span class="text-sm text-gray-500 ml-2">({{ $restaurants->total() }} total)</span>
                            </h3>
                        </div>

                        @if($restaurants->count() > 0)
                            <ul class="divide-y divide-gray-200">
                                @foreach($restaurants as $restaurant)
                                    <li class="px-6 py-4 hover:bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    @if($restaurant->logo)
                                                        <img class="h-12 w-12 rounded-lg object-cover" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                                    @else
                                                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                                            <i class="fas fa-store text-gray-400"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                                        {{ $restaurant->name }}
                                                    </h4>
                                                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                                                        @if($restaurant->user)
                                                            <span>
                                                                <i class="fas fa-user mr-1"></i>
                                                                {{ $restaurant->user->name }}
                                                            </span>
                                                        @endif
                                                        @if($restaurant->address)
                                                            <span>•</span>
                                                            <span>
                                                                <i class="fas fa-map-marker-alt mr-1"></i>
                                                                {{ Str::limit($restaurant->address, 30) }}
                                                            </span>
                                                        @endif
                                                        @if($restaurant->is_featured)
                                                            <span>•</span>
                                                            <span class="text-yellow-600">
                                                                <i class="fas fa-star mr-1"></i>Featured
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if($restaurant->cuisine_type)
                                                        <p class="text-xs text-gray-500 mt-1">
                                                            <i class="fas fa-utensils mr-1"></i>
                                                            {{ $restaurant->cuisine_type }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                @if($restaurant->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                                <a href="{{ route('admin.restaurants.show', $restaurant) }}" 
                                                   class="text-indigo-600 hover:text-indigo-900 p-1 rounded">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Pagination -->
                            <div class="px-6 py-3 border-t border-gray-200">
                                {{ $restaurants->links() }}
                            </div>
                        @else
                            <div class="text-center py-12">
                                <i class="fas fa-store text-4xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No restaurants found</h3>
                                <p class="text-gray-500">No restaurants are currently located in {{ $city->name }}.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Map Preview (if coordinates available) -->
                    @if($city->latitude && $city->longitude)
                    <div class="mt-6 bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            <i class="fas fa-map mr-2"></i>Location Map
                        </h3>
                        <div class="bg-gray-100 rounded-lg h-64 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-map-marker-alt text-4xl text-gray-400 mb-2"></i>
                                <p class="text-gray-600">{{ $city->name }}</p>
                                <p class="text-sm text-gray-500">{{ number_format($city->latitude, 6) }}, {{ number_format($city->longitude, 6) }}</p>
                                <a href="https://maps.google.com/?q={{ $city->latitude }},{{ $city->longitude }}" 
                                   target="_blank" 
                                   class="inline-flex items-center mt-2 text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-external-link-alt mr-1"></i>Open in Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
