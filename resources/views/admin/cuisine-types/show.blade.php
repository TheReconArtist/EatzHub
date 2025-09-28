<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-utensils mr-2 text-orange-600"></i>Cuisine Type Details
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cuisine-types.edit', $cuisineType) }}" class="px-4 py-2 bg-yellow-600 rounded-md text-white hover:bg-yellow-700 transition">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.cuisine-types.index') }}" class="px-4 py-2 bg-gray-600 rounded-md text-white hover:bg-gray-700 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to List
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Cuisine Type Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-16 h-16 rounded-full border-4 border-gray-200 flex items-center justify-center" 
                                 style="background-color: {{ $cuisineType->color ?: '#6B7280' }}">
                                <i class="fas fa-utensils text-white text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ $cuisineType->name }}</h2>
                                <p class="text-sm text-gray-500">{{ $cuisineType->slug }}</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Status</label>
                                @if($cuisineType->is_active)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-2"></i>Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-2"></i>Inactive
                                    </span>
                                @endif
                            </div>

                            @if($cuisineType->description)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Description</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cuisineType->description }}</p>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Color</label>
                                <div class="flex items-center space-x-2 mt-1">
                                    <div class="w-6 h-6 rounded border border-gray-300" 
                                         style="background-color: {{ $cuisineType->color ?: '#6B7280' }}"></div>
                                    <span class="text-sm text-gray-900">{{ $cuisineType->color ?: '#6B7280' }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Sort Order</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $cuisineType->sort_order }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Restaurants Using This Type</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $restaurants->total() }} restaurants</p>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">Quick Actions</h3>
                            <div class="flex flex-col space-y-2">
                                <a href="{{ route('admin.cuisine-types.edit', $cuisineType) }}" 
                                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    <i class="fas fa-edit mr-2"></i>Edit Details
                                </a>

                                <form method="POST" action="{{ route('admin.cuisine-types.toggle', $cuisineType) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md {{ $cuisineType->is_active ? 'text-red-700 bg-red-100 hover:bg-red-200 focus:ring-red-500' : 'text-green-700 bg-green-100 hover:bg-green-200 focus:ring-green-500' }} focus:outline-none focus:ring-2 focus:ring-offset-2"
                                            onclick="return confirm('Are you sure you want to {{ $cuisineType->is_active ? 'deactivate' : 'activate' }} this cuisine type?')">
                                        <i class="fas fa-{{ $cuisineType->is_active ? 'toggle-off' : 'toggle-on' }} mr-2"></i>
                                        {{ $cuisineType->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                @if($restaurants->total() == 0)
                                    <form method="POST" action="{{ route('admin.cuisine-types.destroy', $cuisineType) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                                onclick="return confirm('Are you sure you want to delete this cuisine type? This action cannot be undone.')">
                                            <i class="fas fa-trash mr-2"></i>Delete
                                        </button>
                                    </form>
                                @else
                                    <div class="text-xs text-gray-500 text-center py-2">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Cannot delete - in use by restaurants
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restaurants Using This Cuisine Type -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">
                                Restaurants Using This Cuisine Type
                                <span class="text-sm text-gray-500 ml-2">({{ $restaurants->total() }} total)</span>
                            </h3>
                        </div>

                        @if($restaurants->count() > 0)
                            <ul class="divide-y divide-gray-200">
                                @foreach($restaurants as $restaurant)
                                    <li class="px-6 py-4 hover:bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    @if($restaurant->logo)
                                                        <img class="h-12 w-12 rounded-lg object-cover" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                                    @else
                                                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                                            <i class="fas fa-store text-gray-400"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                                        {{ $restaurant->name }}
                                                    </h4>
                                                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                                                        @if($restaurant->user)
                                                            <span>
                                                                <i class="fas fa-user mr-1"></i>
                                                                {{ $restaurant->user->name }}
                                                            </span>
                                                        @endif
                                                        @if($restaurant->city)
                                                            <span>•</span>
                                                            <span>
                                                                <i class="fas fa-map-marker-alt mr-1"></i>
                                                                {{ $restaurant->city }}
                                                            </span>
                                                        @endif
                                                        @if($restaurant->is_featured)
                                                            <span>•</span>
                                                            <span class="text-yellow-600">
                                                                <i class="fas fa-star mr-1"></i>Featured
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if($restaurant->cuisine_type)
                                                        <p class="text-xs text-gray-500 mt-1">
                                                            <i class="fas fa-utensils mr-1"></i>
                                                            {{ $restaurant->cuisine_type }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                @if($restaurant->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                                <a href="{{ route('admin.restaurants.show', $restaurant) }}" 
                                                   class="text-indigo-600 hover:text-indigo-900 p-1 rounded">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Pagination -->
                            <div class="px-6 py-3 border-t border-gray-200">
                                {{ $restaurants->links() }}
                            </div>
                        @else
                            <div class="text-center py-12">
                                <i class="fas fa-store text-4xl text-gray-400 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No restaurants found</h3>
                                <p class="text-gray-500">No restaurants are currently using this cuisine type.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
