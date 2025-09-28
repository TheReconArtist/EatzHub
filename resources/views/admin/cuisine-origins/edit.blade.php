<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    Edit Cuisine Origin: 
                    @if($cuisineOrigin->flag_emoji)
                        <span class="mr-2">{{ $cuisineOrigin->flag_emoji }}</span>
                    @endif
                    {{ $cuisineOrigin->name }}
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cuisine-origins.show', $cuisineOrigin) }}" class="px-4 py-2 bg-indigo-600 rounded-md text-white hover:bg-indigo-700 transition">
                        <i class="fas fa-eye mr-1"></i> View
                    </a>
                    <a href="{{ route('admin.cuisine-origins.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to List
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

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.cuisine-origins.update', $cuisineOrigin) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Country Name -->
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Country Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name', $cuisineOrigin->name) }}" required
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Country Code -->
                            <div class="mb-4">
                                <label for="country_code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Country Code <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="country_code" id="country_code" value="{{ old('country_code', $cuisineOrigin->country_code) }}" 
                                       required maxlength="2" placeholder="US"
                                       class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('country_code') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">2-letter ISO country code (e.g., US, IT, MX)</p>
                                @error('country_code')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Flag Emoji -->
                            <div class="mb-4">
                                <label for="flag_emoji" class="block text-sm font-medium text-gray-700 mb-1">Flag Emoji</label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                                        @if($cuisineOrigin->flag_emoji)
                                            <span class="text-2xl">{{ $cuisineOrigin->flag_emoji }}</span>
                                        @else
                                            <i class="fas fa-flag"></i>
                                        @endif
                                    </span>
                                    <input type="text" name="flag_emoji" id="flag_emoji" value="{{ old('flag_emoji', $cuisineOrigin->flag_emoji) }}"
                                           placeholder="🇺🇸"
                                           class="flex-1 min-w-0 block w-full rounded-none rounded-r-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('flag_emoji') border-red-500 @enderror">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Flag emoji for visual representation (e.g., 🇺🇸, 🇮🇹, 🇲🇽)</p>
                                @error('flag_emoji')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sort Order -->
                            <div class="mb-4">
                                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $cuisineOrigin->sort_order) }}" min="0"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('sort_order') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">Lower numbers appear first in lists</p>
                                @error('sort_order')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-4 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea name="description" id="description" rows="4"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('description') border-red-500 @enderror"
                                    placeholder="Enter a brief description of this cuisine origin...">{{ old('description', $cuisineOrigin->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Active Status -->
                            <div class="mb-4 md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                                           {{ old('is_active', $cuisineOrigin->is_active) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                                    <label for="is_active" class="ml-2 block text-sm font-medium text-gray-700">
                                        Active Cuisine Origin
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 ml-6">Inactive cuisine origins will not be available for selection when creating/editing restaurants</p>
                            </div>
                        </div>

                        <!-- Current Status Info -->
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Current Status</h3>
                                    <div class="mt-1 flex items-center">
                                        @if($cuisineOrigin->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>Inactive
                                            </span>
                                        @endif
                                        <span class="ml-3 text-sm text-gray-500">
                                            {{ $cuisineOrigin->restaurants->count() }} restaurants using this origin
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Slug</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $cuisineOrigin->slug }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Warning for restaurants -->
                        @if($cuisineOrigin->restaurants->count() > 0)
                        <div class="mt-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        Impact Warning
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>
                                            This cuisine origin is currently being used by <strong>{{ $cuisineOrigin->restaurants->count() }}</strong> restaurant(s). 
                                            @if(!$cuisineOrigin->is_active)
                                                If you activate this origin, it will become available for selection again.
                                            @else
                                                If you deactivate this origin, those restaurants will still keep their current classification, but this origin won't be available for new restaurants.
                                            @endif
                                        </p>
                                        <p class="mt-1">
                                            <strong>Note:</strong> Changing the country code will update how restaurants are filtered and displayed to customers.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Quick Reference -->
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <h3 class="text-sm font-medium text-blue-800 mb-2">
                                <i class="fas fa-info-circle mr-1"></i>Quick Reference
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-blue-700">
                                <div>
                                    <p class="font-medium">Popular Country Codes:</p>
                                    <p>US, CA, MX, GB, FR, IT, ES, DE, IN, CN, JP, KR, TH, VN</p>
                                </div>
                                <div>
                                    <p class="font-medium">Sample Flags:</p>
                                    <p>🇺🇸 🇨🇦 🇲🇽 🇬🇧 🇫🇷 🇮🇹 🇪🇸 🇩🇪 🇮🇳 🇨🇳 🇯🇵 🇰🇷 🇹🇭 🇻🇳</p>
                                </div>
                                <div>
                                    <p class="font-medium">Current Data:</p>
                                    <p>Created: {{ $cuisineOrigin->created_at->format('M d, Y') }}</p>
                                    <p>Updated: {{ $cuisineOrigin->updated_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="font-medium">Usage:</p>
                                    <p>Used in restaurant filters and cuisine categorization</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
                            <div class="flex space-x-3">
                                <a href="{{ route('admin.cuisine-origins.show', $cuisineOrigin) }}" 
                                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-save mr-2"></i>Update Cuisine Origin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 