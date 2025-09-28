<x-app-layout>
    <div class="bg-gray-100 min-h-screen">
        <!-- Hero Section -->
        <div class="relative bg-gradient-to-r from-indigo-600 to-indigo-800 overflow-hidden hero-section">
            <div class="absolute inset-0 z-0 opacity-20">
                <img src="{{ asset('images/food-background.jpg') }}" 
                    alt="Food Background" class="w-full h-full object-cover">
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="py-8 md:py-16 lg:py-24">
                    <div class="text-center">
                        <h1 class="hero-title text-4xl font-extrabold tracking-tight text-white sm:text-5xl md:text-6xl drop-shadow-md">
                            {{ __('home.delicious_food') }}
                        </h1>
                        <p class="hero-subtitle mt-4 max-w-md mx-auto text-base text-indigo-100 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                            {{ __('home.best_restaurants') }}
                        </p>
                        <div class="mt-8 md:mt-12 max-w-xl mx-auto">
                            <form id="location-search-form" action="{{ route('find.nearby') }}" method="POST" class="search-form flex flex-col md:flex-row gap-4 relative">
                                @csrf
                                <div class="flex-grow relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" 
                                        id="location-search"
                                        name="address" 
                                        placeholder="{{ __('home.enter_address') }}" 
                                        value="{{ request('address') ?? session('user_location.address') ?? '' }}"
                                        class="search-input w-full pl-10 pr-4 py-3 md:py-4 border border-transparent rounded-lg text-base shadow-lg
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus-mobile">
                                    <div id="location-results" class="location-results hidden"></div>
                                </div>
                                <div class="search-buttons flex md:w-auto gap-2">
                                    <button id="detect-location" type="button" class="search-button touch-target px-3 md:px-4 py-3 md:py-4 border border-transparent rounded-lg
                                        shadow-lg text-sm md:text-base font-medium text-white bg-indigo-500 hover:bg-indigo-600 transition-mobile hover-mobile
                                        focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus-mobile">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button type="submit" class="search-button touch-target px-4 md:px-6 py-3 md:py-4 border border-transparent rounded-lg
                                        shadow-lg text-sm md:text-base font-medium text-white bg-primary hover:bg-primary-dark transition-mobile hover-mobile
                                        focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus-mobile">
                                        {{ __('home.search') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Find Your Perfect Restaurant</h2>
                    <p class="text-gray-600 mt-2">Filter by restaurant type, cuisine, and location</p>
                </div>
                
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
                            @foreach($usStates as $value => $label)
                                <option value="{{ $value }}" {{ request('state') == $value ? 'selected' : '' }}>
                                    {{ $label }}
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
                <div class="mt-4 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Clear All Filters
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Restaurant Filters JavaScript -->
        @vite(['resources/js/restaurant-filters.js'])

        @if(isset($userLocation) && $nearbyRestaurants->isNotEmpty())
        <!-- Restaurantes cercanos -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white shadow-md rounded-lg p-4 mb-8">
                <div class="flex items-center text-gray-700 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $userLocation['address'] ?? __('home.your_location') }}</span>
                </div>
                <p class="text-sm text-gray-500">{{ __('home.showing_restaurants') }}</p>
            </div>
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('home.nearby_restaurants') }}</h2>
                <a href="{{ route('restaurants.index', ['latitude' => $userLocation['lat'], 'longitude' => $userLocation['lng']]) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    {{ __('home.view_all') }} &rarr;
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($nearbyRestaurants->take(6) as $restaurant)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group"
                         onclick="window.location.href='{{ route('restaurants.show', $restaurant) }}'">
                        <div class="h-48 w-full bg-gray-300 overflow-hidden relative">
                            @if($restaurant->cover_image)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-300">
                                    <span class="text-gray-500">{{ __('home.without_image') }}</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3 flex space-x-2">
                                <span class="bg-{{ $restaurant->is_open ? 'green' : 'red' }}-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $restaurant->is_open ? __('home.open') : __('home.closed') }}
                                </span>
                                <span class="bg-indigo-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ number_format($restaurant->distance, 1) }} mi
                                </span>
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
                                <span class="bg-gray-100 px-2 py-1 rounded">30-45 min</span>
                                <span class="bg-gray-100 px-2 py-1 rounded">$4.00 Delivery</span>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <a href="{{ route('restaurants.show', $restaurant) }}" 
                                   class="px-4 py-2 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 transition"
                                   onclick="event.stopPropagation()">
                                    {{ __('home.view_menu') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Restaurantes destacados -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('home.featured_restaurants') }}</h2>
                <a href="{{ route('restaurants.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    {{ __('home.view_all') }} &rarr;
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @forelse($featuredRestaurants ?? [] as $restaurant)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group"
                         onclick="window.location.href='{{ route('restaurants.show', $restaurant) }}'">
                        <div class="h-48 w-full bg-gray-300 overflow-hidden relative">
                            @if($restaurant->cover_image)
                                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-300">
                                    <span class="text-gray-500">{{ __('home.without_image') }}</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-{{ $restaurant->is_open ? 'green' : 'red' }}-500 text-white text-xs px-2 py-1 rounded-full">{{ $restaurant->is_open ? __('home.open') : __('home.closed') }}</span>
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
                                <span class="bg-gray-100 px-2 py-1 rounded">30-45 min</span>
                                <span class="bg-gray-100 px-2 py-1 rounded">$4.00 Delivery</span>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <a href="{{ route('restaurants.show', $restaurant) }}" 
                                   class="px-4 py-2 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 transition"
                                   onclick="event.stopPropagation()">
                                    {{ __('home.view_menu') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('home.no_featured_restaurants') }}</h3>
                        <p class="text-gray-600 mb-4">{{ __('home.will_add_restaurants') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Promociones -->
        <div class="bg-gray-50 py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('home.special_offers') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($promotions ?? [] as $promotion)
                        <div class="bg-gradient-to-r from-{{ $promotion->gradient_from ?? 'purple' }}-500 to-{{ $promotion->gradient_to ?? 'indigo' }}-600 rounded-lg shadow-lg p-6 text-white">
                            <h3 class="text-xl font-semibold mb-2">{{ $promotion->title }}</h3>
                            <p class="mb-4">{{ $promotion->description }}</p>
                            <a href="{{ $promotion->url }}" class="inline-block px-4 py-2 bg-white text-{{ $promotion->gradient_to ?? 'indigo' }}-600 rounded-md font-medium hover:bg-gray-100 transition">
                                {{ $promotion->button_text ?? __('home.view_offer') }}
                            </a>
                        </div>
                    @empty
                        @if($specialOffers->isEmpty())
                            <div class="col-span-2 text-center py-12 bg-white rounded-lg shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('home.no_offers_available') }}</h3>
                                <p class="text-gray-600 mb-4">{{ __('home.preparing_offers') }}</p>
                            </div>
                        @endif
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Ofertas Especiales de Restaurantes -->
        @if(!$specialOffers->isEmpty())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Special Offers</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($specialOffers as $offer)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group"
                         onclick="window.location.href='{{ route('restaurants.show', $offer->restaurant) }}'">
                        <div class="h-48 w-full bg-gray-300 overflow-hidden relative">
                            @if($offer->image)
                                <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-300">
                                    <span class="text-gray-500">No image available</span>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3 flex space-x-2">
                                @if($offer->is_featured)
                                    <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">
                                        Featured
                                    </span>
                                @endif
                                @if($offer->start_date && $offer->end_date)
                                    <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">
                                        Limited Time
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-3">
                                <div class="h-12 w-12 bg-gray-200 rounded-full mr-3 overflow-hidden flex-shrink-0">
                                    @if($offer->restaurant->logo)
                                        <img src="{{ asset('storage/' . $offer->restaurant->logo) }}" alt="Logo" class="h-full w-full object-cover">
                                    @else
                                        <span class="flex items-center justify-center h-full text-gray-500 text-lg">{{ substr($offer->restaurant->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">{{ $offer->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $offer->restaurant->name }}</p>
                                </div>
                            </div>
                            <div class="mt-2">
                                @if($offer->description)
                                    <p class="text-gray-700 text-sm line-clamp-2">{{ $offer->description }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-2 mt-3">
                                @if($offer->discount_amount)
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                        Save ${{ number_format($offer->discount_amount, 2) }}
                                    </span>
                                @endif
                                @if($offer->discount_percentage)
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                        {{ $offer->discount_percentage }}% OFF
                                    </span>
                                @endif
                                @if($offer->product)
                                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                                        {{ $offer->product->name }}
                                    </span>
                                @endif
                                @if($offer->min_order_amount)
                                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                                        Min: ${{ number_format($offer->min_order_amount, 2) }}
                                    </span>
                                @endif
                                @if($offer->code)
                                    <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">
                                        Code: {{ $offer->code }}
                                    </span>
                                @endif
                            </div>
                            <div class="mt-4 flex justify-end">
                                <a href="{{ $offer->product ? route('restaurants.products.detail', ['restaurant' => $offer->restaurant, 'product' => $offer->product]) : route('restaurants.show', $offer->restaurant) }}" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md font-medium transition">
                                    {{ $offer->product ? 'View Product' : 'Order Now' }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Cómo funciona -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-12">{{ __('home.how_it_works') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">{{ __('home.search_step') }}</h3>
                    <p class="text-gray-600">{{ __('home.search_step_desc') }}</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">{{ __('home.order_step') }}</h3>
                    <p class="text-gray-600">{{ __('home.order_step_desc') }}</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">{{ __('home.enjoy_step') }}</h3>
                    <p class="text-gray-600">{{ __('home.enjoy_step_desc') }}</p>
                </div>
            </div>
            <div class="text-center mt-10">
                <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark transition">
                    {{ __('home.start_now') }}
                </a>
            </div>
        </div>

        <!-- Footer banners -->
        <div class="bg-indigo-100 py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ __('home.have_restaurant') }}</h3>
                        <p class="text-gray-600 mb-4">{{ __('home.join_restaurant') }}</p>
                        <a href="{{ route('restaurant.register') }}" class="inline-block px-4 py-2 bg-primary text-white rounded-md font-medium hover:bg-primary-dark transition">
                            {{ __('home.register_restaurant') }}
                        </a>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ __('home.want_delivery') }}</h3>
                        <p class="text-gray-600 mb-4">{{ __('home.earn_money') }}</p>
                        <a href="{{ route('seller.register') }}" class="inline-block px-4 py-2 bg-primary text-white rounded-md font-medium hover:bg-primary-dark transition">
                            {{ __('home.start_delivering') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    // Variables para almacenar ubicación
    let userLat, userLng;
    
    // Inicializar la detección de ubicación cuando se carga la página
    document.addEventListener('DOMContentLoaded', function() {
        // Verificar si la API key está configurada
        if (!document.querySelector('script[src*="maps.googleapis.com"]')) {
            console.error('La API de Google Maps no está cargada. Verifique la configuración de la clave de API.');
        }
        // Botón para detectar la ubicación
        const detectLocationBtn = document.getElementById('detect-location');
        if (detectLocationBtn) {
            detectLocationBtn.addEventListener('click', detectUserLocation);
        }
        
        // Inicializar el autocompletado de dirección si la API está cargada
        initializeAddressAutocomplete();
    });
    
    // Función para detectar la ubicación del usuario
    function detectUserLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                // Éxito
                function(position) {
                    userLat = position.coords.latitude;
                    userLng = position.coords.longitude;
                    
                    // Obtener dirección a partir de coordenadas (geocodificación inversa)
                    reverseGeocode(userLat, userLng);
                },
                // Error
                function(error) {
                    let errorMessage;
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = "No has dado permiso para acceder a tu ubicación.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = "La información de ubicación no está disponible.";
                            break;
                        case error.TIMEOUT:
                            errorMessage = "La solicitud para obtener tu ubicación ha caducado.";
                            break;
                        case error.UNKNOWN_ERROR:
                            errorMessage = "Ha ocurrido un error desconocido.";
                            break;
                    }
                    alert(errorMessage);
                }
            );
        } else {
            alert("La geolocalización no es compatible con este navegador.");
        }
    }
    
    // Función para realizar geocodificación inversa
    function reverseGeocode(lat, lng) {
        const geocoder = new google.maps.Geocoder();
        const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };
        
        geocoder.geocode({ location: latlng }, function(results, status) {
            if (status === "OK") {
                if (results[0]) {
                    // Establecer la dirección en el campo de entrada
                    document.getElementById('location-search').value = results[0].formatted_address;
                    
                    // Enviar el formulario automáticamente
                    document.getElementById('location-search-form').submit();
                } else {
                    alert("No se encontró ninguna dirección para esta ubicación.");
                }
            } else {
                console.error("Error en la geocodificación inversa:", status);
                alert("Error al obtener la dirección: " + status + ". Por favor asegúrese de que su clave de API tenga activados los servicios necesarios y el dominio esté autorizado.");
            }
        });
    }
    
    // Inicializar autocompletado de dirección usando Google Places API
    function initializeAddressAutocomplete() {
        const input = document.getElementById('location-search');
        if (!input || typeof google === 'undefined' || !google.maps || !google.maps.places) {
            return;
        }
        
        const options = {
            componentRestrictions: { country: "{{ config('services.google_maps.country_restriction', 'us') }}" } // Restringir a resultados de EE.UU.
        };
        
        const autocomplete = new google.maps.places.Autocomplete(input, options);
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                return;
            }
            
            userLat = place.geometry.location.lat();
            userLng = place.geometry.location.lng();
            
            // Opcionalmente, enviar el formulario automáticamente
            // document.getElementById('location-search-form').submit();
        });
    }
</script>

<!-- Cargar Google Maps API -->
<script>
    // Función para cargar el script de Google Maps API
    function loadGoogleMapsScript() {
        const apiKey = "@php
            try {
                $setting = \App\Models\Setting::where('key', 'google_maps_api_key')->first();
                echo $setting ? $setting->value : env('GOOGLE_MAPS_API_KEY', '');
            } catch (Exception $e) {
                echo env('GOOGLE_MAPS_API_KEY', '');
            }
        @endphp";
        
        if (!apiKey) {
            console.error('Error: No se ha configurado una clave de API de Google Maps');
            return;
        }
        
        // Crear el elemento script
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places&callback=initializeAddressAutocomplete`;
        script.async = true;
        script.defer = true;
        
        // Manejar errores de carga
        script.onerror = function() {
            console.error('Error cargando la API de Google Maps. Verifique que la clave sea válida y que el dominio esté autorizado.');
        };
        
        // Añadir el script al documento
        document.head.appendChild(script);
    }
    
    // Cargar el script cuando se cargue el DOM
    document.addEventListener('DOMContentLoaded', loadGoogleMapsScript);
</script>
@endpush
</x-app-layout> 