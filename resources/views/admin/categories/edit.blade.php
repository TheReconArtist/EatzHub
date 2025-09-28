<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.edit_category') }}: {{ $category->name }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.categories.show', $category->id) }}" class="px-4 py-2 bg-primary rounded-md text-white hover:bg-primary-dark transition">
                        <i class="fas fa-eye mr-1"></i> {{ __('admin.view') }}
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> {{ __('admin.back') }}
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }} <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Posición -->
                            <div class="mb-4">
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.position') }}</label>
                                <input type="number" name="position" id="position" value="{{ old('position', $category->position) }}" min="0"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                @error('position')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Descripción -->
                            <div class="mb-4 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.description') }}</label>
                                <textarea name="description" id="description" rows="3"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Icono -->
                            <div class="mb-4">
                                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.icon_fontawesome') }}</label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                                        <i class="fas fa-{{ $category->icon }}"></i>
                                    </span>
                                    <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}"
                                        class="flex-1 min-w-0 block w-full rounded-none rounded-r-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ __('admin.icon_name_without_prefix') }}</p>
                                @error('icon')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Color -->
                            <div class="mb-4">
                                <label for="color" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.color') }}</label>
                                <select name="color" id="color" 
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">{{ __('admin.select_color') }}</option>
                                    <option value="gray-600" {{ old('color', $category->color) == 'gray-600' ? 'selected' : '' }}>{{ __('admin.gray') }}</option>
                                    <option value="red-600" {{ old('color', $category->color) == 'red-600' ? 'selected' : '' }}>{{ __('admin.red') }}</option>
                                    <option value="yellow-600" {{ old('color', $category->color) == 'yellow-600' ? 'selected' : '' }}>{{ __('admin.yellow') }}</option>
                                    <option value="green-600" {{ old('color', $category->color) == 'green-600' ? 'selected' : '' }}>{{ __('admin.green') }}</option>
                                    <option value="blue-600" {{ old('color', $category->color) == 'blue-600' ? 'selected' : '' }}>{{ __('admin.blue') }}</option>
                                    <option value="indigo-600" {{ old('color', $category->color) == 'indigo-600' ? 'selected' : '' }}>{{ __('admin.indigo') }}</option>
                                    <option value="purple-600" {{ old('color', $category->color) == 'purple-600' ? 'selected' : '' }}>{{ __('admin.purple') }}</option>
                                    <option value="pink-600" {{ old('color', $category->color) == 'pink-600' ? 'selected' : '' }}>{{ __('admin.pink') }}</option>
                                </select>
                                @error('color')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Imagen Actual -->
                            @if ($category->image)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.current_image') }}</label>
                                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="h-24 w-auto object-cover rounded-md">
                            </div>
                            @endif

                            <!-- Imagen -->
                            <div class="mb-4 {{ $category->image ? '' : 'md:col-span-2' }}">
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.image') }}</label>
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="text-xs text-gray-500 mt-1">{{ __('admin.allowed_formats') }}</p>
                                @error('image')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estado Activo -->
                            <div class="mb-4 md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <label for="is_active" class="ml-2 block text-sm font-medium text-gray-700">
                                        {{ __('admin.category_active') }}
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 ml-6">{{ __('admin.inactive_categories_not_shown') }}</p>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" class="px-6 py-2 bg-primary hover:bg-primary-dark rounded-md text-white">
                                {{ __('admin.update_category') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 