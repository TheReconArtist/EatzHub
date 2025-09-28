<!-- Menu Setup Step Content -->
<div class="max-w-4xl mx-auto">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Create Your Menu</h2>
        <p class="text-lg text-gray-600">
            Your menu is the heart of your restaurant. Let's add your first products and get customers excited about your food!
        </p>
    </div>

    <!-- Current Menu Status -->
    <div class="bg-orange-50 rounded-xl p-6 mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">Menu Status</h3>
        
        @php
            $productCount = $restaurant->products()->count();
            $categoryCount = $restaurant->categories()->count();
            $hasImages = $restaurant->products()->whereNotNull('image')->count();
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-orange-600 mb-2">{{ $productCount }}</div>
                <div class="text-sm font-medium text-gray-700">Products</div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $productCount >= 5 ? 'Great start!' : 'Add at least 5 products' }}
                </div>
            </div>

            <div class="bg-white rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $categoryCount }}</div>
                <div class="text-sm font-medium text-gray-700">Categories</div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $categoryCount >= 2 ? 'Well organized!' : 'Add more categories' }}
                </div>
            </div>

            <div class="bg-white rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $hasImages }}</div>
                <div class="text-sm font-medium text-gray-700">With Images</div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $hasImages > 0 ? 'Looking good!' : 'Add product photos' }}
                </div>
            </div>
        </div>

        @if($productCount >= 3)
            <div class="mt-6 p-4 bg-green-100 rounded-lg">
                <div class="flex items-center text-green-700">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span class="font-medium">Great! You have {{ $productCount }} products in your menu.</span>
                </div>
            </div>
        @else
            <div class="mt-6 p-4 bg-yellow-100 rounded-lg">
                <div class="flex items-center text-yellow-700">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span class="font-medium">Add at least 3 products to complete this step.</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Quick Menu Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Add Product -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-plus text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-gray-900">Add New Product</h4>
                    <p class="text-sm text-gray-600">Create your first menu item</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h5 class="font-medium text-gray-900 mb-2">Product Essentials:</h5>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Product name and description</li>
                        <li>• Price and availability</li>
                        <li>• High-quality photo</li>
                        <li>• Category assignment</li>
                    </ul>
                </div>

                <a href="{{ route('restaurant.products.create') }}" 
                   class="w-full inline-flex items-center justify-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition-colors"
                   data-auto-complete="menu_setup">
                    <i class="fas fa-plus mr-2"></i>
                    Add Your First Product
                </a>
            </div>
        </div>

        <!-- Menu Management -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-utensils text-green-600 text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-gray-900">Manage Menu</h4>
                    <p class="text-sm text-gray-600">View and organize your products</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h5 class="font-medium text-gray-900 mb-2">Menu Features:</h5>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Organize by categories</li>
                        <li>• Set availability status</li>
                        <li>• Bulk edit pricing</li>
                        <li>• Reorder menu items</li>
                    </ul>
                </div>

                <a href="{{ route('restaurant.menu') }}" 
                   class="w-full inline-flex items-center justify-center px-6 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition-colors">
                    <i class="fas fa-list mr-2"></i>
                    View Full Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Current Products Preview -->
    @if($productCount > 0)
        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Your Current Products</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($restaurant->products()->latest()->take(6)->get() as $product)
                    <div class="border border-gray-200 rounded-lg p-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-32 object-cover rounded-lg mb-3">
                        @else
                            <div class="w-full h-32 bg-gray-100 rounded-lg mb-3 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                        
                        <h4 class="font-semibold text-gray-900 mb-1">{{ $product->name }}</h4>
                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($product->description, 50) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-green-600">${{ $product->price }}</span>
                            <span class="text-xs px-2 py-1 rounded-full {{ $product->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($productCount > 6)
                <div class="mt-4 text-center">
                    <a href="{{ route('restaurant.menu') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        View all {{ $productCount }} products →
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Menu Templates (if available) -->
    <div class="bg-purple-50 rounded-xl p-6 mb-8">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-magic text-purple-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-900">Quick Start Templates</h3>
                <p class="text-gray-600">Use pre-made templates to build your menu faster</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg p-4 text-center">
                <i class="fas fa-hamburger text-orange-500 text-2xl mb-2"></i>
                <h4 class="font-semibold text-gray-900 mb-1">Fast Food</h4>
                <p class="text-sm text-gray-600 mb-3">Burgers, fries, drinks</p>
                <button class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                    Use Template
                </button>
            </div>

            <div class="bg-white rounded-lg p-4 text-center">
                <i class="fas fa-pizza-slice text-red-500 text-2xl mb-2"></i>
                <h4 class="font-semibold text-gray-900 mb-1">Pizza Place</h4>
                <p class="text-sm text-gray-600 mb-3">Pizzas, sides, desserts</p>
                <button class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                    Use Template
                </button>
            </div>

            <div class="bg-white rounded-lg p-4 text-center">
                <i class="fas fa-utensils text-green-500 text-2xl mb-2"></i>
                <h4 class="font-semibold text-gray-900 mb-1">Restaurant</h4>
                <p class="text-sm text-gray-600 mb-3">Appetizers, mains, desserts</p>
                <button class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                    Use Template
                </button>
            </div>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-r-xl">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h4 class="text-lg font-semibold text-blue-800 mb-2">🍽️ Menu Best Practices</h4>
                <ul class="space-y-2 text-blue-700">
                    <li>• Use high-quality, appetizing photos for all products</li>
                    <li>• Write detailed descriptions that highlight ingredients and flavors</li>
                    <li>• Organize items into logical categories (appetizers, mains, desserts)</li>
                    <li>• Price competitively but don't undervalue your food</li>
                    <li>• Mark popular items as "bestsellers" to guide customer choices</li>
                    <li>• Keep your menu updated - remove unavailable items promptly</li>
                </ul>
            </div>
        </div>
    </div>
</div> 