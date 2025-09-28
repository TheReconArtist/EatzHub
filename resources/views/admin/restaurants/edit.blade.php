<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6 ">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Edit Restaurant') }}: {{ $restaurant->name }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.restaurants.show', $restaurant->id) }}" class="px-4 py-2 bg-indigo-500 rounded-md text-white hover:bg-indigo-600 transition">
                        <i class="fas fa-eye mr-1"></i> {{ __('View Details') }}
                    </a>
                    <a href="{{ route('admin.restaurants.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to List') }}
                    </a>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-bold">{{ __('Validation Error') }}</p>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <form action="{{ route('admin.restaurants.update', $restaurant->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Información básica -->
                        <div class="col-span-2">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Basic Information') }}</h2>
                        </div>
                        
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Restaurant Name') }} *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $restaurant->name) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="seller_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Owner') }} *</label>
                            <select name="seller_id" id="seller_id" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">{{ __('Select an owner') }}</option>
                                @foreach($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ (old('seller_id', $restaurant->seller_id) == $seller->id) ? 'selected' : '' }}>
                                        {{ $seller->name }} ({{ $seller->user->email ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }} *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $restaurant->email) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Phone') }} *</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $restaurant->phone) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="col-span-2 mb-4">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Address') }} *</label>
                            <input type="text" name="address" id="address" value="{{ old('address', $restaurant->address) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="mt-1 text-sm text-gray-500">
                                {{ __('Proporciona una dirección completa y exacta. Las coordenadas (latitud/longitud) se actualizarán automáticamente.') }}
                            </p>
                        </div>
                        
                        <!-- Location Details -->
                        <div class="mb-4">
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">{{ __('City') }}</label>
                            <input type="text" name="city" id="city" value="{{ old('city', $restaurant->city) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">{{ __('State') }}</label>
                            <select name="state" id="state" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">{{ __('Select State') }}</option>
                                @foreach($usStates as $value => $label)
                                    <option value="{{ $value }}" {{ (old('state', $restaurant->state) == $value) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Zip Code') }}</label>
                            <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code', $restaurant->zip_code) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Latitude') }}</label>
                                <input type="text" value="{{ $restaurant->latitude ?? 'No disponible' }}" disabled
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Longitude') }}</label>
                                <input type="text" value="{{ $restaurant->longitude ?? 'No disponible' }}" disabled
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            </div>
                        </div>
                        
                        <div class="col-span-2 mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Description') }}</label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('description', $restaurant->description) }}</textarea>
                        </div>
                        
                        <!-- Restaurant Classification -->
                        <div class="col-span-2 mt-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Restaurant Classification') }}</h2>
                        </div>
                        
                        <div class="mb-4">
                            <label for="restaurant_type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Restaurant Type') }}</label>
                            <select name="restaurant_type" id="restaurant_type" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">{{ __('Select Restaurant Type') }}</option>
                                @foreach($restaurantTypes as $value => $label)
                                    <option value="{{ $value }}" {{ (old('restaurant_type', $restaurant->restaurant_type) == $value) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="cuisine_country" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Cuisine Origin') }}</label>
                            <select name="cuisine_country" id="cuisine_country" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">{{ __('Select Cuisine Origin') }}</option>
                                @foreach($cuisineCountries as $value => $label)
                                    <option value="{{ $value }}" {{ (old('cuisine_country', $restaurant->cuisine_country) == $value) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-span-2 mb-4">
                            <label for="cuisine_type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Cuisine Types') }}</label>
                            <input type="text" name="cuisine_type" id="cuisine_type" value="{{ old('cuisine_type', $restaurant->cuisine_type) }}"
                                placeholder="e.g., Italian, Pizza, Pasta (separate with commas)"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="mt-1 text-sm text-gray-500">{{ __('Separate multiple cuisine types with commas') }}</p>
                        </div>
                        
                        <!-- Configuración del restaurante -->
                        <div class="col-span-2 mt-4">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Restaurant Configuration') }}</h2>
                        </div>
                        
                        <div class="mb-4">
                            <label for="opening_time" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Opening Time') }} *</label>
                            <input type="time" name="opening_time" id="opening_time" 
                                value="{{ old('opening_time', $restaurant->opening_time) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="closing_time" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Closing Time') }} *</label>
                            <input type="time" name="closing_time" id="closing_time" 
                                value="{{ old('closing_time', $restaurant->closing_time) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="base_commission_rate" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Base Commission Rate (%)') }} *</label>
                            <input type="number" step="0.01" min="0" max="100" name="base_commission_rate" id="base_commission_rate" 
                                value="{{ old('base_commission_rate', $restaurant->base_commission_rate) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <label for="delivery_radius" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Delivery Radius (miles)') }} *</label>
                            <input type="number" step="0.1" min="0" name="delivery_radius" id="delivery_radius" 
                                value="{{ old('delivery_radius', $restaurant->delivery_radius) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                    {{ old('is_active', $restaurant->is_active) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <label for="is_active" class="ml-2 block text-sm font-medium text-gray-700">
                                    {{ __('Active Restaurant') }}
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">{{ __('If checked, the restaurant will be visible and can receive orders.') }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                                    {{ old('is_featured', $restaurant->is_featured) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <label for="is_featured" class="ml-2 block text-sm font-medium text-gray-700">
                                    {{ __('Featured Restaurant') }}
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">{{ __('If checked, the restaurant will appear in the featured section on the homepage.') }}</p>
                        </div>
                        
                        <!-- Imágenes -->
                        <div class="col-span-2 mt-4">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Images') }}</h2>
                        </div>
                        
                        <div class="mb-4">
                            <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Logo') }}</label>
                            
                            @if($restaurant->logo)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="h-20 w-20 object-cover rounded">
                                    <p class="mt-1 text-xs text-gray-500">{{ __('Current logo') }}</p>
                                </div>
                            @endif
                            
                            <input type="file" name="logo" id="logo" accept="image/*"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="mt-1 text-sm text-gray-500">{{ __('Recommended size: 512x512px. Max: 2MB. Leave empty to keep current image.') }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Cover Image') }}</label>
                            
                            @if($restaurant->cover_image)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }} cover" class="h-32 w-64 object-cover rounded">
                                    <p class="mt-1 text-xs text-gray-500">{{ __('Current cover image') }}</p>
                                </div>
                            @endif
                            
                            <input type="file" name="cover_image" id="cover_image" accept="image/*"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="mt-1 text-sm text-gray-500">{{ __('Recommended size: 1280x640px. Max: 2MB. Leave empty to keep current image.') }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('admin.restaurants.show', $restaurant->id) }}" class="px-4 py-2 bg-gray-300 rounded-md text-gray-800 mr-4 hover:bg-gray-400 transition">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="px-4 py-2 bg-yellow-500 rounded-md text-white hover:bg-yellow-600 transition">
                            {{ __('Update Restaurant') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout> 