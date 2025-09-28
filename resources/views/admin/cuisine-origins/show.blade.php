<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    @if($cuisineOrigin->flag_emoji)
                        <span class="mr-2">{{ $cuisineOrigin->flag_emoji }}</span>
                    @else
                        <i class="fas fa-globe mr-2"></i>
                    @endif
                    {{ $cuisineOrigin->name }}
                </h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cuisine-origins.edit', $cuisineOrigin) }}" class="px-4 py-2 bg-yellow-500 rounded-md text-white hover:bg-yellow-600 transition">
                        <i class="fas fa-edit mr-1"></i> Edit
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

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Cuisine Origin Details -->
                        <div class="lg:col-span-2">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">
                                <i class="fas fa-info-circle mr-2"></i>Details
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Country Name</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $cuisineOrigin->name }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Country Code</h3>
                                    <p class="mt-1">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ strtoupper($cuisineOrigin->country_code) }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Flag</h3>
                                    <p class="mt-1">
                                        @if($cuisineOrigin->flag_emoji)
                                            <span class="text-3xl">{{ $cuisineOrigin->flag_emoji }}</span>
                                        @else
                                            <span class="text-gray-400 text-sm">No flag set</span>
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                                    <p class="mt-1">
                                        @if($cuisineOrigin->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>Inactive
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Sort Order</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $cuisineOrigin->sort_order }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Total Restaurants</h3>
                                    <p class="mt-1">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $cuisineOrigin->restaurants->count() }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Slug</h3>
                                    <p class="mt-1">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $cuisineOrigin->slug }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">Created</h3>
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ $cuisineOrigin->created_at->format('M d, Y \a\t g:i A') }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($cuisineOrigin->description)
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-500">Description</h3>
                                <p class="mt-1 text-base text-gray-900">{{ $cuisineOrigin->description }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Quick Actions -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-800 mb-4">
                                <i class="fas fa-tools mr-2"></i>Quick Actions
                            </h2>
                            <div class="space-y-3">
                                <a href="{{ route('admin.cuisine-origins.edit', $cuisineOrigin) }}" 
                                   class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition">
                                    <i class="fas fa-edit mr-2"></i>Edit Details
                                </a>
                                
                                <form action="{{ route('admin.cuisine-origins.toggle', $cuisineOrigin) }}" method="POST" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    @if($cuisineOrigin->is_active)
                                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition">
                                            <i class="fas fa-pause mr-2"></i>Deactivate
                                        </button>
                                    @else
                                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                                            <i class="fas fa-play mr-2"></i>Activate
                                        </button>
                                    @endif
                                </form>

                                @if($cuisineOrigin->restaurants->count() == 0)
                                    <form action="{{ route('admin.cuisine-origins.destroy', $cuisineOrigin) }}" method="POST" class="w-full"
                                          onsubmit="return confirm('Are you sure you want to delete this cuisine origin?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                                            <i class="fas fa-trash mr-2"></i>Delete
                                        </button>
                                    </form>
                                @else
                                    <button class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-400 bg-gray-100 cursor-not-allowed" 
                                            disabled title="Cannot delete - has associated restaurants">
                                        <i class="fas fa-lock mr-2"></i>Delete (Protected)
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Associated Restaurants -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h2 class="text-lg font-bold text-gray-900">
                        <i class="fas fa-store mr-2"></i>Associated Restaurants
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                            {{ $cuisineOrigin->restaurants->count() }}
                        </span>
                    </h2>
                </div>
                <div class="p-6">
                    @if($cuisineOrigin->restaurants->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restaurant Type</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Featured</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($cuisineOrigin->restaurants as $restaurant)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($restaurant->logo)
                                                        <img class="h-8 w-8 rounded-full object-cover mr-3" 
                                                             src="{{ asset('storage/' . $restaurant->logo) }}" 
                                                             alt="{{ $restaurant->name }}">
                                                    @else
                                                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                                            <i class="fas fa-store text-gray-500 text-xs"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</div>
                                                        @if($restaurant->cuisine_type)
                                                            <div class="text-sm text-gray-500">{{ Str::limit($restaurant->cuisine_type, 30) }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $restaurant->seller->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $restaurant->city }}</div>
                                                @if($restaurant->state)
                                                    <div class="text-sm text-gray-500">{{ $restaurant->state }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($restaurant->restaurant_type)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                        {{ ucfirst(str_replace('_', ' ', $restaurant->restaurant_type)) }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-sm">Not set</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($restaurant->is_approved)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i>Approved
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-clock mr-1"></i>Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($restaurant->is_featured)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-star mr-1"></i>Featured
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Regular
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $restaurant->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('admin.restaurants.show', $restaurant) }}" 
                                                       class="text-indigo-600 hover:text-indigo-900" title="View Restaurant">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.restaurants.edit', $restaurant) }}" 
                                                       class="text-yellow-600 hover:text-yellow-900" title="Edit Restaurant">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-store-slash text-gray-400 text-6xl mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Restaurants Found</h3>
                            <p class="text-gray-500 mb-4">No restaurants are currently using this cuisine origin.</p>
                            <a href="{{ route('admin.restaurants.create') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <i class="fas fa-plus mr-2"></i>Add New Restaurant
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 