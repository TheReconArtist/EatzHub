<x-admin-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-plus mr-2 text-green-600"></i>Create New City
                </h1>
                <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                </a>
            </div>

            <div class="bg-white shadow rounded-lg">
                <form method="POST" action="{{ route('admin.cities.store') }}" class="p-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- City Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                City Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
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
                                    <option value="{{ $state->id }}" {{ old('state_id') == $state->id ? 'selected' : '' }}>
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
                            <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code') }}" maxlength="20"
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
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order') }}" min="0"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="0">
                            <p class="mt-1 text-xs text-gray-500">Lower numbers appear first (leave empty for auto-assignment)</p>
                            @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                                Latitude
                            </label>
                            <input type="number" name="latitude" id="latitude" value="{{ old('latitude') }}" 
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
                            <input type="number" name="longitude" id="longitude" value="{{ old('longitude') }}" 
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
                                      placeholder="Brief description of this city...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="md:col-span-2">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}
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
                        <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <i class="fas fa-save mr-1"></i> Create City
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick Reference -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-blue-800 mb-2">
                    <i class="fas fa-info-circle mr-1"></i> Quick Reference
                </h3>
                <div class="text-sm text-blue-700 space-y-1">
                    <p><strong>Name:</strong> Full name of the city (e.g., "Miami", "Orlando")</p>
                    <p><strong>State:</strong> State this city belongs to</p>
                    <p><strong>ZIP Code:</strong> Postal code for this city (optional)</p>
                    <p><strong>Coordinates:</strong> Latitude and longitude for mapping (optional)</p>
                    <p><strong>Sort Order:</strong> Controls the order in dropdown lists (lower = first)</p>
                    <p><strong>Active:</strong> Only active cities appear in public filters</p>
                </div>
            </div>

            <!-- Coordinate Helper -->
            <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-green-800 mb-2">
                    <i class="fas fa-map-marker-alt mr-1"></i> Finding Coordinates
                </h3>
                <div class="text-sm text-green-700 space-y-1">
                    <p><strong>Google Maps:</strong> Right-click on location → "What's here?" → Copy coordinates</p>
                    <p><strong>Format:</strong> Use decimal degrees (e.g., 25.7617, -80.1918)</p>
                    <p><strong>Miami example:</strong> Latitude: 25.7617, Longitude: -80.1918</p>
                    <p><strong>Orlando example:</strong> Latitude: 28.5383, Longitude: -81.3792</p>
                </div>
            </div>

            <!-- Common Florida Cities Reference -->
            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-800 mb-2">
                    <i class="fas fa-list mr-1"></i> Common Florida Cities Reference
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-xs text-gray-600">
                    <div>Miami (33101)</div>
                    <div>Orlando (32801)</div>
                    <div>Tampa (33602)</div>
                    <div>Jacksonville (32099)</div>
                    <div>Fort Lauderdale (33301)</div>
                    <div>West Palm Beach (33415)</div>
                    <div>Tallahassee (32301)</div>
                    <div>Gainesville (32601)</div>
                    <div>St. Petersburg (33701)</div>
                    <div>Clearwater (33755)</div>
                    <div>Fort Myers (33901)</div>
                    <div>Sarasota (34236)</div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
