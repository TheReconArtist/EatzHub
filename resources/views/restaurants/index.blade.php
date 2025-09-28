<x-app-layout>
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">{{ __('Restaurantes') }}</h1>
                
                <div class="relative">
                    <form action="{{ route('restaurants.index') }}" method="GET" class="flex items-center">
                        <input type="text" name="search" placeholder="{{ __('Buscar restaurantes...') }}" value="{{ request('search') }}"
                            class="px-4 py-2 border border-gray-300 rounded-l-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-r-md hover:bg-primary-dark">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Advanced Filters -->
            <div class="mb-8 bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Restaurant Filters</h2>
                
                @if(isset($userLocation))
                <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Location Detected</h3>
                            <div class="mt-1 text-sm text-blue-700">
                                <p>Showing restaurants within 5 miles of: {{ $userLocation['address'] }}</p>
                            </div>
                            <div class="mt-2">
                                <a href="{{ route('restaurants.index') }}" class="text-sm text-blue-800 font-medium hover:text-blue-600">
                                    Remove location filter &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <form id="restaurant-filters" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Restaurant Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Restaurant Type</label>
                        <select name="restaurant_type" class="filter-select w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Types</option>
                            @foreach($restaurantTypes as $value => $label)
                                <option value="{{ $value }}" {{ request('restaurant_type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Cuisine Country Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cuisine Origin</label>
                        <select name="cuisine_country" class="filter-select w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Origins</option>
                            @foreach($cuisineCountries as $value => $label)
                                <option value="{{ $value }}" {{ request('cuisine_country') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Cuisine Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cuisine Type</label>
                        <select name="cuisine_type" class="filter-select w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Cuisines</option>
                            @foreach($cuisineTypes as $value => $label)
                                <option value="{{ $value }}" {{ request('cuisine_type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- State Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                        <select name="state" class="filter-select w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All States</option>
                            @foreach($states as $state)
                                <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- City Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                        <select name="city" class="filter-select w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
                
                <!-- Clear Filters Button -->
                @if(request()->hasAny(['restaurant_type', 'cuisine_country', 'cuisine_type', 'state', 'city']))
                <div class="mt-4">
                    <a href="{{ route('restaurants.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Clear All Filters
                    </a>
                </div>
                @endif
            </div>
            
            <!-- Listado de restaurantes -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($restaurants as $restaurant)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="h-48 w-full bg-gray-300 overflow-hidden relative">
                            @if($restaurant->cover_image)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-300">
                                    <span class="text-gray-500">{{ __('Sin imagen') }}</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">{{ $restaurant->is_open ? __('Abierto') : __('Cerrado') }}</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-3">
                                <div class="h-12 w-12 bg-gray-200 rounded-full mr-3 overflow-hidden flex-shrink-0">
                                    @if($restaurant->logo)
                                        <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="Logo" class="h-full w-full object-cover">
                                    @else
                                        <span class="flex items-center justify-center h-full text-gray-500 text-lg">{{ substr($restaurant->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">{{ $restaurant->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $restaurant->cuisine_type }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-3 text-sm text-gray-700">
                                <span class="flex items-center bg-gray-100 px-2 py-1 rounded">
                                    <svg class="w-4 h-4 text-yellow-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.799-2.034c-.784-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    {{ $restaurant->rating ?? '0' }} ({{ $restaurant->reviews_count ?? '0' }})
                                </span>
                                <span class="bg-gray-100 px-2 py-1 rounded">{{ $restaurant->delivery_time ?? '30-45 min' }}</span>
                                <span class="bg-gray-100 px-2 py-1 rounded">{{ $restaurant->delivery_fee ?? '$0.00' }}</span>
                            </div>
                            
                            @if(isset($userLocation) && isset($restaurant->distance))
                            <div class="mt-3 bg-indigo-50 text-indigo-700 px-3 py-1 rounded-md flex items-center text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ number_format($restaurant->distance, 1) }} {{ __('millas de distancia') }}
                            </div>
                            @endif
                            
                            <div class="mt-4 flex justify-end">
                                <a href="{{ route('restaurants.show', $restaurant) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 transition">
                                    {{ __('Ver menú') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow-md p-8 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('No se encontraron restaurantes') }}</h3>
                        <p class="text-gray-600 mb-4">{{ __('Intenta ajustar tus filtros o búsqueda para encontrar lo que buscas.') }}</p>
                        <a href="{{ route('restaurants.index') }}" class="inline-block px-4 py-2 bg-primary text-white rounded-md font-medium hover:bg-primary-dark transition">
                            {{ __('Ver todos los restaurantes') }}
                        </a>
                    </div>
                @endforelse
            </div>
            
            <!-- Paginación -->
            <div class="mt-8">
                @if($restaurants instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $restaurants->links() }}
                @endif
            </div>
        </div>
    </div>

    <!-- Restaurant Filters JavaScript -->
    @vite(['resources/js/restaurant-filters.js'])
</x-app-layout> 