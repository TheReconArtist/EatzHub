@extends('layouts.seller')

@section('title', 'Register New Restaurant')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Register New Restaurant</h1>
            <p class="text-gray-600 mt-2">Add a new restaurant to your network and start earning commissions</p>
        </div>

        <!-- Main Form -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-8 py-6">
                <h2 class="text-2xl font-bold text-white">{{ __('Restaurant Information') }}</h2>
                <p class="text-green-100 mt-2">{{ __('Please fill out all the required information to get started') }}</p>
            </div>

            <form method="POST" action="{{ route('seller.register-restaurant.store') }}" class="p-8" id="restaurant-registration-form">
                @csrf

                <!-- Hidden inputs for coordinates -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Restaurant Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Restaurant Name') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-store"></i>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('name') border-red-500 @enderror" 
                                placeholder="{{ __('Your restaurant name') }}" />
                        </div>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Owner Name -->
                    <div>
                        <label for="owner_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Owner Name') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-user"></i>
                            </span>
                            <input id="owner_name" type="text" name="owner_name" value="{{ old('owner_name') }}" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('owner_name') border-red-500 @enderror" 
                                placeholder="{{ __('Owner or manager name') }}" />
                        </div>
                        @error('owner_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Email') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('email') border-red-500 @enderror" 
                                placeholder="{{ __('contact@yourrestaurant.com') }}" />
                        </div>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Phone') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-phone"></i>
                            </span>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('phone') border-red-500 @enderror" 
                                placeholder="{{ __('Contact phone number') }}" />
                        </div>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- EIN Number -->
                    <div>
                        <label for="ein_number" class="block text-sm font-medium text-gray-700 mb-2">{{ __('EIN Number') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-file-invoice"></i>
                            </span>
                            <input id="ein_number" type="text" name="ein_number" value="{{ old('ein_number') }}" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('ein_number') border-red-500 @enderror" 
                                placeholder="{{ __('Enter your EIN Number') }}" />
                        </div>
                        @error('ein_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Restaurant Type -->
                    <div>
                        <label for="restaurant_type_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Restaurant Type') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-building"></i>
                            </span>
                            <select id="restaurant_type_id" name="restaurant_type_id" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('restaurant_type_id') border-red-500 @enderror">
                                <option value="">{{ __('Select restaurant type') }}</option>
                                @foreach($restaurantTypes as $id => $name)
                                    <option value="{{ $id }}" {{ old('restaurant_type_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('restaurant_type_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cuisine Origin -->
                    <div>
                        <label for="cuisine_origin_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Cuisine Origin') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-globe"></i>
                            </span>
                            <select id="cuisine_origin_id" name="cuisine_origin_id" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('cuisine_origin_id') border-red-500 @enderror">
                                <option value="">{{ __('Select cuisine origin') }}</option>
                                @foreach($cuisineOrigins as $id => $name)
                                    <option value="{{ $id }}" {{ old('cuisine_origin_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('cuisine_origin_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cuisine Type -->
                    <div>
                        <label for="cuisine_type_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Cuisine Type') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-utensils"></i>
                            </span>
                            <select id="cuisine_type_id" name="cuisine_type_id" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('cuisine_type_id') border-red-500 @enderror">
                                <option value="">{{ __('Select cuisine type') }}</option>
                                @foreach($cuisineTypes as $id => $name)
                                    <option value="{{ $id }}" {{ old('cuisine_type_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('cuisine_type_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- State -->
                    <div>
                        <label for="state_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('State') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-map"></i>
                            </span>
                            <select id="state_id" name="state_id" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('state_id') border-red-500 @enderror">
                                <option value="">{{ __('Select state') }}</option>
                                @foreach($states as $id => $name)
                                    <option value="{{ $id }}" {{ old('state_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('state_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('City') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-city"></i>
                            </span>
                            <select id="city_id" name="city_id" required
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('city_id') border-red-500 @enderror">
                                <option value="">{{ __('Select city') }}</option>
                            </select>
                        </div>
                        @error('city_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address with Geolocation -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Address') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            <input id="address" type="text" name="address" value="{{ old('address') }}" required
                                class="w-full pl-10 pr-16 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('address') border-red-500 @enderror" 
                                placeholder="{{ __('Complete restaurant address') }}" />
                            <button type="button" id="detect-location" 
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-green-600 hover:text-green-700 focus:outline-none"
                                title="{{ __('Detect my location') }}">
                                <i class="fas fa-crosshairs"></i>
                            </button>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">{{ __('Click the crosshairs icon to auto-detect your location (optional - helps customers find you easier)') }}</p>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Restaurant Categories -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('Restaurant Categories') }} *</label>
                    <p class="text-sm text-gray-500 mb-4">{{ __('Select at least one category for your restaurant') }}</p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        @foreach($categories as $category)
                            <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-green-300 transition-colors">
                                <input type="checkbox" id="category_{{ $category->id }}" name="categories[]" value="{{ $category->id }}"
                                    class="h-4 w-4 text-green-600 rounded border-gray-300 focus:ring-green-500"
                                    {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>
                                <label for="category_{{ $category->id }}" class="ml-3 text-sm text-gray-700 cursor-pointer">
                                    {{ $category->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    
                    @error('categories')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Commission Information -->
                <div class="mt-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                        <i class="fas fa-percentage mr-2"></i>
                        Commission Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900">Your Commission</h4>
                            <p class="text-2xl font-bold text-green-600">{{ $seller->commission_percentage }}%</p>
                            <p class="text-sm text-gray-600">Per order from this restaurant</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900">Seller Type</h4>
                            <p class="text-lg font-semibold text-blue-600 capitalize">
                                {{ $seller->seller_type }}
                                @if($seller->seller_type === 'territorial')
                                    <span class="text-sm text-gray-600">({{ $seller->territorial_commission_rate }}% territorial rate)</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required 
                                class="h-4 w-4 text-green-600 rounded border-gray-300 focus:ring-green-500 @error('terms') border-red-500 @enderror">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="text-gray-700 cursor-pointer">
                                {{ __('I confirm that I have the restaurant owner\'s permission to register them on this platform') }} *
                            </label>
                        </div>
                    </div>
                    @error('terms')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="mt-8">
                    <button type="submit" class="w-full flex justify-center items-center gap-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-4 px-6 rounded-lg transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-plus"></i>
                        {{ __('Register Restaurant') }}
                    </button>
                </div>

                <!-- Back Link -->
                <div class="mt-6 text-center text-gray-600 text-sm">
                    <a href="{{ route('seller.dashboard') }}" class="text-green-600 hover:text-green-500 font-medium hover:underline">
                        <i class="fas fa-arrow-left mr-1"></i>
                        {{ __('Back to Dashboard') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Google Maps API Key for geolocation -->
<meta name="google-maps-api-key" content="{{ config('services.google.maps_api_key', '') }}">
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // City filter based on state selection
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    
    if (stateSelect && citySelect) {
        stateSelect.addEventListener('change', function() {
            const stateId = this.value;
            console.log('State changed to:', stateId);
            
            // Clear city options
            citySelect.innerHTML = '<option value="">{{ __("Loading cities...") }}</option>';
            
            if (stateId) {
                // Fetch cities for selected state
                fetch(`{{ route('restaurant.register.cities-by-state') }}?state_id=${stateId}`)
                    .then(response => {
                        console.log('Response status:', response.status);
                        return response.json();
                    })
                    .then(cities => {
                        console.log('Cities received:', cities);
                        citySelect.innerHTML = '<option value="">{{ __("Select city") }}</option>';
                        
                        Object.entries(cities).forEach(([id, name]) => {
                            const option = document.createElement('option');
                            option.value = id;
                            option.textContent = name;
                            citySelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching cities:', error);
                        citySelect.innerHTML = '<option value="">{{ __("Error loading cities") }}</option>';
                    });
            } else {
                citySelect.innerHTML = '<option value="">{{ __("Select city") }}</option>';
            }
        });
    }

    // Geolocation functionality
    const detectLocationBtn = document.getElementById('detect-location');
    const addressInput = document.getElementById('address');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    
    if (detectLocationBtn && addressInput) {
        detectLocationBtn.addEventListener('click', function() {
            if (!navigator.geolocation) {
                alert('{{ __("Geolocation is not supported by this browser.") }}');
                return;
            }
            
            // Show loading state
            detectLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            detectLocationBtn.disabled = true;
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Store coordinates
                    latitudeInput.value = lat;
                    longitudeInput.value = lng;
                    
                    // Reverse geocoding using Google Maps API
                    const apiKey = document.querySelector('meta[name="google-maps-api-key"]').getAttribute('content');
                    
                    if (!apiKey) {
                        console.warn('Google Maps API key not found');
                        addressInput.value = `Lat: ${lat}, Lng: ${lng}`;
                        return;
                    }
                    
                    fetch(`https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${apiKey}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'OK' && data.results.length > 0) {
                                const address = data.results[0].formatted_address;
                                addressInput.value = address;
                                
                                // Try to extract and set state/city
                                const addressComponents = data.results[0].address_components;
                                let stateName = '';
                                let cityName = '';
                                
                                addressComponents.forEach(component => {
                                    if (component.types.includes('administrative_area_level_1')) {
                                        stateName = component.long_name;
                                    }
                                    if (component.types.includes('locality')) {
                                        cityName = component.long_name;
                                    }
                                });
                                
                                // Set state if found
                                if (stateName) {
                                    const stateOptions = stateSelect.querySelectorAll('option');
                                    stateOptions.forEach(option => {
                                        if (option.textContent.toLowerCase().includes(stateName.toLowerCase())) {
                                            stateSelect.value = option.value;
                                            stateSelect.dispatchEvent(new Event('change'));
                                        }
                                    });
                                }
                                
                                // Set city after state is selected (with delay)
                                if (cityName) {
                                    setTimeout(() => {
                                        const cityOptions = citySelect.querySelectorAll('option');
                                        cityOptions.forEach(option => {
                                            if (option.textContent.toLowerCase().includes(cityName.toLowerCase())) {
                                                citySelect.value = option.value;
                                            }
                                        });
                                    }, 1000);
                                }
                            } else {
                                console.error('Geocoding failed:', data.status);
                            }
                        })
                        .catch(error => {
                            console.error('Error in reverse geocoding:', error);
                        })
                        .finally(() => {
                            // Reset button
                            detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs"></i>';
                            detectLocationBtn.disabled = false;
                        });
                },
                function(error) {
                    console.error('Geolocation error:', error);
                    alert('{{ __("Unable to retrieve your location. Please enter the address manually.") }}');
                    
                    // Reset button
                    detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs"></i>';
                    detectLocationBtn.disabled = false;
                }
            );
        });
    }

    // Form validation
    const form = document.querySelector('#restaurant-registration-form');
    const requiredFields = form.querySelectorAll('[required]');
    
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-red-500');
                field.focus();
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        // Check categories
        const categories = form.querySelectorAll('input[name="categories[]"]:checked');
        if (categories.length === 0) {
            isValid = false;
            alert('{{ __("Please select at least one category for your restaurant.") }}');
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('{{ __("Please fill in all required fields.") }}');
        }
    });
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        }
        e.target.value = value;
    });
});
</script>
@endpush 