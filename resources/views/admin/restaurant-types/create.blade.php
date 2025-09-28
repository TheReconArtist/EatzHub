<x-admin-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-plus mr-2 text-green-600"></i>Create New Restaurant Type
                </h1>
                <a href="{{ route('admin.restaurant-types.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                </a>
            </div>

            <div class="bg-white shadow rounded-lg">
                <form method="POST" action="{{ route('admin.restaurant-types.store') }}" class="p-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Restaurant Type Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., Fast Food, Fine Dining, Café">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                      placeholder="Brief description of this restaurant type...">{{ old('description') }}</textarea>
                            @error('description')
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

                        <!-- Status -->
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

                    <div class="flex justify-end space-x-4 mt-6 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.restaurant-types.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <i class="fas fa-save mr-1"></i> Create Restaurant Type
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
                    <p><strong>Name:</strong> Will be used in restaurant filters and classification</p>
                    <p><strong>Description:</strong> Helps users understand what this type represents</p>
                    <p><strong>Sort Order:</strong> Controls the order in dropdown lists (lower = first)</p>
                    <p><strong>Active:</strong> Only active types appear in public filters</p>
                </div>
            </div>

            <!-- Common Restaurant Types Reference -->
            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-800 mb-2">
                    <i class="fas fa-list mr-1"></i> Common Restaurant Types Reference
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm text-gray-600">
                    <div><strong>Fast Food</strong> - Quick service restaurants</div>
                    <div><strong>Fine Dining</strong> - Upscale, full-service restaurants</div>
                    <div><strong>Casual Dining</strong> - Mid-range, table service</div>
                    <div><strong>Café</strong> - Coffee shops and light meals</div>
                    <div><strong>Bakery</strong> - Bread, pastries, and baked goods</div>
                    <div><strong>Food Truck</strong> - Mobile food vendors</div>
                    <div><strong>Buffet</strong> - Self-service dining</div>
                    <div><strong>Pub/Bar</strong> - Drinks with food service</div>
                    <div><strong>Family Restaurant</strong> - Family-friendly dining</div>
                    <div><strong>Takeaway</strong> - Primarily takeout service</div>
                    <div><strong>Cloud Kitchen</strong> - Delivery-only restaurants</div>
                    <div><strong>Food Court</strong> - Multiple vendors in one location</div>
                </div>
            </div>

            <!-- Description Examples -->
            <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-green-800 mb-2">
                    <i class="fas fa-lightbulb mr-1"></i> Description Examples
                </h3>
                <div class="text-sm text-green-700 space-y-1">
                    <p><strong>Fast Food:</strong> "Quick-service restaurants offering convenient, affordable meals with minimal wait times."</p>
                    <p><strong>Fine Dining:</strong> "Upscale restaurants providing exceptional cuisine, elegant atmosphere, and premium service."</p>
                    <p><strong>Café:</strong> "Cozy establishments specializing in coffee, light meals, and casual dining experiences."</p>
                    <p><strong>Cloud Kitchen:</strong> "Delivery-only restaurants optimized for online ordering and food delivery services."</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
