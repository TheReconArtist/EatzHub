<x-admin-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-edit mr-2 text-yellow-600"></i>Edit State
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.states.show', $state) }}" class="px-4 py-2 bg-indigo-600 rounded-md text-white hover:bg-indigo-700 transition">
                        <i class="fas fa-eye mr-1"></i> View Details
                    </a>
                    <a href="{{ route('admin.states.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to List
                    </a>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg">
                <form method="POST" action="{{ route('admin.states.update', $state) }}" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                State Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $state->name) }}" required
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., Florida, California, Texas">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Code -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                                State Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="code" id="code" value="{{ old('code', $state->code) }}" required maxlength="10"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="e.g., FL, CA, TX">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">
                                Country <span class="text-red-500">*</span>
                            </label>
                            <select name="country" id="country" required
                                    class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
                                <option value="">Select Country</option>
                                <option value="USA" {{ old('country', $state->country) == 'USA' ? 'selected' : '' }}>United States</option>
                                <option value="Canada" {{ old('country', $state->country) == 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Mexico" {{ old('country', $state->country) == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                                <option value="UK" {{ old('country', $state->country) == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="Australia" {{ old('country', $state->country) == 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="Other" {{ old('country', $state->country) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('country')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">
                                Sort Order
                            </label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $state->sort_order) }}" min="0"
                                   class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"
                                   placeholder="0">
                            <p class="mt-1 text-xs text-gray-500">Lower numbers appear first</p>
                            @error('sort_order')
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
                                      placeholder="Brief description of this state...">{{ old('description', $state->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="md:col-span-2">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                       {{ old('is_active', $state->is_active) ? 'checked' : '' }}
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
                        <a href="{{ route('admin.states.show', $state) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            <i class="fas fa-save mr-1"></i> Update State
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
                    <p><strong>Current Usage:</strong> This state is used by {{ \App\Models\Restaurant::where('state', $state->name)->count() }} restaurants and has {{ $state->cities()->count() }} cities</p>
                    <p><strong>Name Changes:</strong> Changing the name will affect restaurant filtering until they update their state</p>
                    <p><strong>Deactivating:</strong> Inactive states won't appear in public filters but existing restaurants keep their settings</p>
                </div>
            </div>

            <!-- Current Preview -->
            <div class="mt-6 bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Current Preview</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $state->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $state->code }} - {{ $state->country }}</p>
                        @if($state->description)
                            <p class="text-sm text-gray-600 mt-1">{{ $state->description }}</p>
                        @endif
                    </div>
                    @if($state->is_active)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Inactive
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
