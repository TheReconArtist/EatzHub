<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-plus-circle mr-2 text-green-600"></i>Create New Cuisine Origin
                </h1>
                <div class="flex space-x-4">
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
                    <form method="POST" action="{{ route('admin.cuisine-origins.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Country Name -->
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Country Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                       placeholder="e.g., United States, Italy, Mexico"
                                       class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('name') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">Full country name as it will appear in filters</p>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Country Code -->
                            <div class="mb-4">
                                <label for="country_code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Country Code <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="country_code" id="country_code" value="{{ old('country_code') }}" 
                                       required maxlength="2" placeholder="US" style="text-transform: uppercase;"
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
                                        <i class="fas fa-flag text-lg"></i>
                                    </span>
                                    <input type="text" name="flag_emoji" id="flag_emoji" value="{{ old('flag_emoji') }}"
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
                                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 1) }}" min="0"
                                       placeholder="1"
                                       class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('sort_order') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">Lower numbers appear first in lists (leave empty for auto-assignment)</p>
                                @error('sort_order')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-4 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea name="description" id="description" rows="4"
                                          placeholder="Enter a brief description of this cuisine origin (optional)..."
                                          class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Optional description for internal reference</p>
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Active Status -->
                            <div class="mb-4 md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                                    <label for="is_active" class="ml-2 block text-sm font-medium text-gray-700">
                                        Active Cuisine Origin
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 ml-6">Active cuisine origins will be available for selection when creating/editing restaurants</p>
                            </div>
                        </div>

                        <!-- Quick Reference -->
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <h3 class="text-sm font-medium text-blue-800 mb-2">
                                <i class="fas fa-info-circle mr-1"></i>Quick Reference
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-blue-700">
                                <div>
                                    <p class="font-medium">Popular Countries & Codes:</p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>United States - US 🇺🇸</li>
                                        <li>Canada - CA 🇨🇦</li>
                                        <li>Mexico - MX 🇲🇽</li>
                                        <li>United Kingdom - GB 🇬🇧</li>
                                        <li>France - FR 🇫🇷</li>
                                        <li>Italy - IT 🇮🇹</li>
                                        <li>Spain - ES 🇪🇸</li>
                                        <li>Germany - DE 🇩🇪</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-medium">Asian Countries:</p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>India - IN 🇮🇳</li>
                                        <li>China - CN 🇨🇳</li>
                                        <li>Japan - JP 🇯🇵</li>
                                        <li>Korea - KR 🇰🇷</li>
                                        <li>Thailand - TH 🇹🇭</li>
                                        <li>Vietnam - VN 🇻🇳</li>
                                        <li>Philippines - PH 🇵🇭</li>
                                        <li>Indonesia - ID 🇮🇩</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-medium">Usage Tips:</p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>Use official country names</li>
                                        <li>Country codes must be uppercase</li>
                                        <li>Flag emojis are optional but recommended</li>
                                        <li>Sort order helps organize filter lists</li>
                                        <li>Slug is auto-generated from name</li>
                                        <li>Used in restaurant filters</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Important Notes -->
                        <div class="mt-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-lightbulb text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        Important Notes
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <ul class="list-disc list-inside space-y-1">
                                            <li><strong>Country Name:</strong> This will appear in the frontend filters, so use the full, commonly recognized name.</li>
                                            <li><strong>Country Code:</strong> Must be a valid 2-letter ISO code. This is used for internal organization and potential API integrations.</li>
                                            <li><strong>Flag Emoji:</strong> Enhances user experience in filters and admin interface. Copy from the examples above.</li>
                                            <li><strong>Slug:</strong> Automatically generated from the country name for URL-friendly identification.</li>
                                            <li><strong>Active Status:</strong> Only active cuisine origins appear in restaurant creation/editing forms.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
                            <div class="flex space-x-3">
                                <a href="{{ route('admin.cuisine-origins.index') }}" 
                                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <i class="fas fa-plus mr-2"></i>Create Cuisine Origin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-uppercase country code script -->
    <script>
        document.getElementById('country_code').addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    </script>
</x-admin-layout> 