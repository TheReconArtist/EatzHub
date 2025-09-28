<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Menu Management</h1>
            <p class="text-gray-600 mt-1">Managing menu for <strong>{{ $restaurant->name }}</strong></p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.restaurants.menu.create-product', $restaurant) }}" 
               class="px-4 py-2 bg-green-500 rounded-md text-white hover:bg-green-600 transition">
                <i class="fas fa-plus mr-2"></i>Add Product
            </a>
            <a href="{{ route('admin.restaurants.show', $restaurant) }}" 
               class="px-4 py-2 bg-gray-500 rounded-md text-white hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Restaurant
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <!-- Restaurant Info Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @if($restaurant->logo)
                    <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" 
                         class="w-16 h-16 rounded-lg object-cover">
                @else
                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-utensils text-gray-400 text-xl"></i>
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ $restaurant->name }}</h2>
                    <p class="text-gray-600">{{ $restaurant->address }}</p>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <div class="text-2xl font-bold text-blue-600">{{ $groupedProducts->flatten()->count() }}</div>
                    <div class="text-xs text-gray-500">Total Products</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-green-600">{{ $groupedProducts->flatten()->where('is_available', true)->count() }}</div>
                    <div class="text-xs text-gray-500">Available</div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-yellow-600">{{ $groupedProducts->flatten()->where('is_featured', true)->count() }}</div>
                    <div class="text-xs text-gray-500">Featured</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items by Category -->
    @if($groupedProducts->count() > 0)
        @foreach($groupedProducts as $categoryName => $products)
            <div class="bg-white rounded-lg shadow-md mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $categoryName ?: 'Uncategorized' }}
                        <span class="text-sm text-gray-500 font-normal">({{ $products->count() }} items)</span>
                    </h3>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($products as $product)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-32 object-cover rounded-md mb-3">
                                @endif
                                
                                <h4 class="font-semibold text-gray-900 mb-1">{{ $product->name }}</h4>
                                @if($product->description)
                                    <p class="text-sm text-gray-600 mb-2">{{ Str::limit($product->description, 80) }}</p>
                                @endif
                                <p class="text-lg font-bold text-green-600">${{ number_format($product->price, 2) }}</p>
                                
                                <div class="flex items-center space-x-2 mt-2 mb-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $product->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                    </span>
                                    @if($product->is_featured)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Featured
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.restaurants.menu.edit-product', [$restaurant, $product]) }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.restaurants.menu.delete-product', [$restaurant, $product]) }}" 
                                          method="POST" class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-utensils text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Products Yet</h3>
            <p class="text-gray-600 mb-6">This restaurant hasn't added any products to their menu yet.</p>
            <a href="{{ route('admin.restaurants.menu.create-product', $restaurant) }}" 
               class="px-6 py-3 bg-green-500 rounded-md text-white hover:bg-green-600 transition">
                <i class="fas fa-plus mr-2"></i>Add First Product
            </a>
        </div>
    @endif
</x-admin-layout>
