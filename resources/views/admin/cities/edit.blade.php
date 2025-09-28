<x-admin-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-edit mr-2 text-yellow-600"></i>Edit City
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cities.show', $city) }}" class="px-4 py-2 bg-indigo-600 rounded-md text-white hover:bg-indigo-700 transition">
                        <i class="fas fa-eye mr-1"></i> View Details
                    </a>
                    <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to List
                    </a>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg">
                <form method="POST" action="{{ route('admin.cities.update', $city) }}" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- City Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                City Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $city->name) }}" required
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., Miami, Orlando, Tampa">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- State -->
                        <div>
                            <label for="state_id" class="block text-sm font-medium text-gray-700 mb-1">
                                State <span class="text-red-500">*</span>
                            </label>
                            <select name="state_id" id="state_id" required
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ old('state_id', $city->state_id) == $state->id ? 'selected' : '' }}>
                                        {{ $state->name }} ({{ $state->code }}) - {{ $state->country }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- ZIP Code -->
                        <div>
                            <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">
                                ZIP Code
                            </label>
                            <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code', $city->zip_code) }}" maxlength="20"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., 33101, 32801">
                            @error('zip_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">
                                Sort Order
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $city->sort_order) }}" min="0"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="0">
                            <p class="mt-1 text-xs text-gray-500">Lower numbers appear first</p>
                            @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                                Latitude
                            </label>
                            <input type="number" name="latitude" id="latitude" value="{{ old('latitude', $city->latitude) }}" 
                                   step="0.00000001" min="-90" max="90"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., 25.7617">
                            <p class="mt-1 text-xs text-gray-500">Decimal degrees (-90 to 90)</p>
                            @error('latitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">
                                Longitude
                            </label>
                            <input type="number" name="longitude" id="longitude" value="{{ old('longitude', $city->longitude) }}" 
                                   step="0.00000001" min="-180" max="180"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., -80.1918">
                            <p class="mt-1 text-xs text-gray-500">Decimal degrees (-180 to 180)</p>
                            @error('longitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                      placeholder="Brief description of this city...">{{ old('description', $city->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="md:col-span-2">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                       {{ old('is_active', $city->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                    Active (visible in filters)
                                </label>
                            </div>
                            @error('is_active')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 mt-6 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.cities.show', $city) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            <i class="fas fa-save mr-1"></i> Update City
                        </button>
                    </div>
                </form>
            </div>

            <!-- Information Panel -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-yellow-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Important Information
                </h3>
                <div class="text-sm text-yellow-700 space-y-1">
                    <p><strong>Current Usage:</strong> This city is used by {{ \App\Models\Restaurant::where('city', $city->name)->count() }} restaurants</p>
                    <p><strong>Name Changes:</strong> Changing the name will affect restaurant filtering until they update their city</p>
                    <p><strong>State Changes:</strong> Moving a city to a different state may affect geographical accuracy</p>
                    <p><strong>Deactivating:</strong> Inactive cities won't appear in public filters but existing restaurants keep their settings</p>
                </div>
            </div>

            <!-- Current Preview -->
            <div class="mt-6 bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Current Preview</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-city text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $city->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $city->state->name }}, {{ $city->state->country }}</p>
                        @if($city->zip_code)
                            <p class="text-sm text-gray-500">ZIP: {{ $city->zip_code }}</p>
                        @endif
                        @if($city->description)
                            <p class="text-sm text-gray-600 mt-1">{{ $city->description }}</p>
                        @endif
                    </div>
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
                @if($city->latitude && $city->longitude)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-map-pin mr-1"></i>
                            Coordinates: {{ number_format($city->latitude, 6) }}, {{ number_format($city->longitude, 6) }}
                        </p>
                        <a href="https://maps.google.com/?q={{ $city->latitude }},{{ $city->longitude }}" 
                           target="_blank" 
                           class="inline-flex items-center text-xs text-indigo-600 hover:text-indigo-900 mt-1">
                            <i class="fas fa-external-link-alt mr-1"></i>View on Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
