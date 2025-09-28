<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Product</h1>
            <p class="text-gray-600 mt-1">Editing <strong>{{ $product->name }}</strong> for {{ $restaurant->name }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.restaurants.menu.index', $restaurant) }}" 
               class="px-4 py-2 bg-gray-500 rounded-md text-white hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Menu
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <form action="{{ route('admin.restaurants.menu.update-product', [$restaurant, $product]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" 
                               class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" 
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="category_id" name="category_id" 
                                class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" 
                                required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-500">$</span>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" 
                                   class="w-full border border-gray-300 rounded-md shadow-sm p-3 pl-8 focus:ring-blue-500 focus:border-blue-500" 
                                   step="0.01" min="0" required>
                        </div>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preparation Time -->
                    <div>
                        <label for="preparation_time" class="block text-sm font-medium text-gray-700 mb-2">Preparation Time (minutes)</label>
                        <input type="number" id="preparation_time" name="preparation_time" value="{{ old('preparation_time', $product->preparation_time) }}" 
                               class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" 
                               min="1">
                        @error('preparation_time')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Image Display -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-32 h-32 object-cover rounded-md border">
                            </div>
                        @else
                            <div class="w-32 h-32 bg-gray-200 rounded-md flex items-center justify-center border">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                        
                        <!-- Image Upload -->
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2 mt-4">Replace Image (optional)</label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4" 
                                  class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Allergens -->
                    <div>
                        <label for="allergens" class="block text-sm font-medium text-gray-700 mb-2">Allergens</label>
                        <input type="text" id="allergens" name="allergens" value="{{ old('allergens', is_array($product->allergens) ? implode(', ', $product->allergens) : $product->allergens) }}" 
                               class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., Nuts, Dairy, Gluten">
                        @error('allergens')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ingredients -->
                    <div>
                        <label for="ingredients" class="block text-sm font-medium text-gray-700 mb-2">Ingredients</label>
                        <input type="text" id="ingredients" name="ingredients" value="{{ old('ingredients', $product->ingredients) }}" 
                               class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., Tomato, Cheese, Basil">
                        @error('ingredients')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nutritional Info -->
                    <div class="md:col-span-2">
                        <label for="nutritional_info" class="block text-sm font-medium text-gray-700 mb-2">Nutritional Information</label>
                        <textarea id="nutritional_info" name="nutritional_info" rows="3" 
                                  class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Calories, Protein, Carbs, etc.">{{ old('nutritional_info', is_array($product->nutritional_info) ? implode(', ', $product->nutritional_info) : $product->nutritional_info) }}</textarea>
                        @error('nutritional_info')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Options -->
                    <div class="md:col-span-2">
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" id="is_available" name="is_available" value="1" 
                                       {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <label for="is_available" class="ml-2 text-sm text-gray-700">Product is available</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <label for="is_featured" class="ml-2 text-sm text-gray-700">Feature this product</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.restaurants.menu.index', $restaurant) }}" 
                       class="px-6 py-3 bg-gray-300 rounded-md text-gray-700 hover:bg-gray-400 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-500 rounded-md text-white hover:bg-blue-600 transition">
                        <i class="fas fa-save mr-2"></i>Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
