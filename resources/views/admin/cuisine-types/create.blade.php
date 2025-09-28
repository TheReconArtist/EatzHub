<x-admin-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-plus mr-2 text-green-600"></i>Create New Cuisine Type
                </h1>
                <a href="{{ route('admin.cuisine-types.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                </a>
            </div>

            <div class="bg-white shadow rounded-lg">
                <form method="POST" action="{{ route('admin.cuisine-types.store') }}" class="p-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., Italian, Mexican, Asian">
                            @error('name')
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
                                      placeholder="Brief description of this cuisine type...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Color -->
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-1">
                                Color
                            </label>
                            <div class="flex items-center space-x-2">
                                <input type="color" name="color" id="color" value="{{ old('color', '#6B7280') }}"
                                       class="h-10 w-16 rounded border border-gray-300 cursor-pointer">
                                <input type="text" name="color_text" id="color_text" value="{{ old('color', '#6B7280') }}"
                                       class="flex-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                       placeholder="#6B7280">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Color used for visual identification</p>
                            @error('color')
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
                        <a href="{{ route('admin.cuisine-types.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <i class="fas fa-save mr-1"></i> Create Cuisine Type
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
                    <p><strong>Name:</strong> Will be used in restaurant filters and search</p>
                    <p><strong>Color:</strong> Used for visual identification in admin panels</p>
                    <p><strong>Sort Order:</strong> Controls the order in dropdown lists (lower = first)</p>
                    <p><strong>Active:</strong> Only active cuisine types appear in public filters</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sync color picker with text input
        document.getElementById('color').addEventListener('change', function() {
            document.getElementById('color_text').value = this.value;
        });
        
        document.getElementById('color_text').addEventListener('input', function() {
            if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                document.getElementById('color').value = this.value;
            }
        });
    </script>
</x-admin-layout>
