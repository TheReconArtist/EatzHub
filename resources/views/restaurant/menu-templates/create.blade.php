@extends('layouts.restaurant')

@section('title', 'Create Menu Template')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <nav class="text-sm text-gray-500 mb-2">
                <a href="{{ route('restaurant.menu-templates.index') }}" class="hover:text-blue-600">Menu Templates</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Create New Template</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">Create Menu Template</h1>
            <p class="text-gray-600 mt-1">Design a custom menu template that can be reused across multiple restaurants</p>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('restaurant.menu-templates.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Templates
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Template Creation Form -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <form action="{{ route('restaurant.menu-templates.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Basic Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Template Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Template Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., Classic Italian Restaurant, Modern Bistro">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Describe what makes this template special and what type of restaurant it's designed for">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cuisine Type -->
                    <div>
                        <label for="cuisine_type" class="block text-sm font-medium text-gray-700 mb-2">Cuisine Type</label>
                        <select name="cuisine_type" id="cuisine_type"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select cuisine type</option>
                            @foreach($cuisineTypes as $value => $label)
                                <option value="{{ $value }}" {{ old('cuisine_type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('cuisine_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Restaurant Type -->
                    <div>
                        <label for="restaurant_type" class="block text-sm font-medium text-gray-700 mb-2">Restaurant Type</label>
                        <select name="restaurant_type" id="restaurant_type"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select restaurant type</option>
                            @foreach($restaurantTypes as $value => $label)
                                <option value="{{ $value }}" {{ old('restaurant_type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('restaurant_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tags -->
                    <div class="md:col-span-2">
                        <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                        <input type="text" name="tags" id="tags" value="{{ old('tags') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="pizza, authentic, family-friendly, casual (separate with commas)">
                        <p class="text-gray-500 text-sm mt-1">Add tags to help others find this template. Separate with commas.</p>
                        @error('tags')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Image and Settings -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Visual and Settings</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Template Image -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Template Image</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Upload an image</span>
                                        <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 5MB</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Settings -->
                    <div class="space-y-4">
                        <!-- Estimated Setup Cost -->
                        <div>
                            <label for="estimated_setup_cost" class="block text-sm font-medium text-gray-700 mb-2">Estimated Setup Cost</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="estimated_setup_cost" id="estimated_setup_cost" value="{{ old('estimated_setup_cost') }}"
                                       class="w-full pl-7 border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="0.00" step="0.01" min="0">
                            </div>
                            @error('estimated_setup_cost')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Template Status -->
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Template is active and available for use
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                                       {{ old('is_featured') ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                                    Mark as featured template
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Setup Notes -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Setup Instructions</h2>
                <div>
                    <label for="setup_notes" class="block text-sm font-medium text-gray-700 mb-2">Setup Notes</label>
                    <textarea name="setup_notes" id="setup_notes" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Add any special instructions or requirements for setting up this template (e.g., 'Requires wood-fired oven for pizza', 'Wine selection recommended')">{{ old('setup_notes') }}</textarea>
                    <p class="text-gray-500 text-sm mt-1">Provide helpful notes for restaurants implementing this template.</p>
                    @error('setup_notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('restaurant.menu-templates.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Create Template
                </button>
            </div>
        </form>
    </div>

    <!-- Next Steps Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">What happens next?</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>After creating your template, you'll be taken to the visual editor where you can:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>Add menu items with descriptions and pricing</li>
                        <li>Organize items by categories</li>
                        <li>Set signature and optional items</li>
                        <li>Upload images for each item</li>
                        <li>Configure customization options</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Create preview image
            const preview = document.createElement('img');
            preview.src = e.target.result;
            preview.className = 'max-w-full h-32 rounded-lg object-cover';
            
            // Replace the upload area content
            const uploadArea = document.querySelector('.border-dashed').parentElement;
            uploadArea.innerHTML = '';
            uploadArea.appendChild(preview);
            
            // Add change button
            const changeBtn = document.createElement('button');
            changeBtn.type = 'button';
            changeBtn.className = 'mt-2 text-sm text-blue-600 hover:text-blue-500';
            changeBtn.textContent = 'Change image';
            changeBtn.onclick = function() {
                document.getElementById('image').click();
            };
            uploadArea.appendChild(changeBtn);
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection 