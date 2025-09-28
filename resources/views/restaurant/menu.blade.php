@extends('layouts.restaurant')

@section('title', 'Menu Management')

@section('styles')
<style>
    /* Menu Preview Styles */
    .menu-preview {
        max-height: 80vh;
        overflow-y: auto;
    }
    
    .menu-preview::-webkit-scrollbar {
        width: 8px;
    }
    
    .menu-preview::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .menu-preview::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    .menu-preview::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    .category-section {
        scroll-margin-top: 100px;
    }
    
    .item-card {
        transition: all 0.3s ease;
    }
    
    .item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .view-mode-btn {
        transition: all 0.2s ease;
    }
    
    .view-mode-btn.active {
        transform: scale(1.05);
    }
    
    /* Line clamp utility */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Smooth transitions for filters */
    .category-filter {
        transition: all 0.2s ease;
    }
    
    .category-filter:hover {
        transform: translateX(4px);
    }
    
    /* Enhanced card styling */
    .stats-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    /* Animated buttons */
    .action-btn {
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    
    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .action-btn:active {
        transform: translateY(0);
    }
</style>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header with Actions -->
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 space-y-4 lg:space-y-0">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Menu Management') }}</h1>
                <p class="text-gray-600 mt-1">Manage your restaurant menu and preview how customers see it</p>
            </div>
            
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                <!-- View Public Page Button -->
                <a href="{{ route('restaurants.show', $restaurant->id) }}" target="_blank" 
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors font-medium flex items-center justify-center">
                    <i class="fas fa-external-link-alt mr-2"></i>View Public Page
                </a>
                
                <!-- Menu Templates -->
                <a href="{{ route('restaurant.menu-templates.index') }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors font-medium flex items-center justify-center">
                    <i class="fas fa-clipboard-list mr-2"></i>Menu Templates
                </a>
                
                <!-- Add New Item -->
                <a href="{{ route('restaurant.products.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors font-medium flex items-center justify-center">
                    <i class="fas fa-plus mr-2"></i>{{ __('Add New Item') }}
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg" role="alert">
                <div class="flex">
                    <i class="fas fa-check-circle mr-3 mt-0.5"></i>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg" role="alert">
                <div class="flex">
                    <i class="fas fa-exclamation-circle mr-3 mt-0.5"></i>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Menu Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="stats-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Items</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $groupedProducts->flatten()->count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-utensils text-blue-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Categories</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $groupedProducts->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-tags text-green-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Available</p>
                        <p class="text-2xl font-bold text-green-600">{{ $groupedProducts->flatten()->where('is_available', true)->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Unavailable</p>
                        <p class="text-2xl font-bold text-red-600">{{ $groupedProducts->flatten()->where('is_available', false)->count() }}</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-times-circle text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Management Controls -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="{{ route('restaurant.products.create') }}" 
                           class="action-btn w-full flex items-center justify-center px-4 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add New Item
                        </a>
                        
                        <a href="{{ route('restaurant.menu-templates.index') }}" 
                           class="action-btn w-full flex items-center justify-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-clipboard-list mr-2"></i>Browse Templates
                        </a>
                        
                        <button onclick="selectAllProducts()" 
                                class="action-btn w-full flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-check-double mr-2"></i>Select All / None
                        </button>
                        
                        <button id="bulk-edit-btn" onclick="openBulkEditModal()" 
                                class="action-btn w-full flex items-center justify-center px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fas fa-edit mr-2"></i>Bulk Edit (<span id="selected-count">0</span>)
                        </button>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Filter by Category</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-2">
                            <button class="category-filter w-full text-left px-3 py-2 rounded-lg bg-indigo-100 text-indigo-700 font-medium" data-category="all">
                                <i class="fas fa-list mr-2"></i>All Items ({{ $groupedProducts->flatten()->count() }})
                            </button>
                            
                            @foreach($groupedProducts as $categoryName => $categoryProducts)
                                <button class="category-filter w-full text-left px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors" data-category="{{ Str::slug($categoryName) }}">
                                    <i class="fas fa-tag mr-2"></i>{{ $categoryName }} ({{ $categoryProducts->count() }})
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Bulk Import -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Bulk Import</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 text-sm mb-4">Import multiple products using a CSV file.</p>
                        
                        <form action="{{ route('restaurant.products.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <input type="file" name="products_csv" accept=".csv" 
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-upload mr-2"></i>Import CSV
                            </button>
                            <p class="text-xs text-gray-500">Format: name, description, price, category_id, is_available</p>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Menu Preview -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-medium text-gray-900">Menu Preview</h3>
                            
                            <!-- View Mode Toggle -->
                            <div class="flex space-x-2">
                                <button class="view-mode-btn active px-3 py-1 bg-indigo-600 text-white rounded-lg text-sm transition-all" data-mode="list">
                                    <i class="fas fa-list mr-1"></i>List
                                </button>
                                <button class="view-mode-btn px-3 py-1 bg-gray-200 text-gray-700 rounded-lg text-sm transition-all" data-mode="grid">
                                    <i class="fas fa-th-large mr-1"></i>Grid
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="menu-preview p-6">
                        @if($groupedProducts->count() > 0)
                            @foreach($groupedProducts as $categoryName => $categoryProducts)
                                <div class="category-section mb-8" id="category-{{ Str::slug($categoryName) }}" data-category="{{ Str::slug($categoryName) }}">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-xl font-bold text-gray-900">{{ $categoryName }}</h4>
                                        <span class="text-sm text-gray-500">{{ $categoryProducts->count() }} items</span>
                                    </div>
                                    
                                    <div class="items-container grid grid-cols-1 gap-4" id="items-{{ Str::slug($categoryName) }}">
                                        @foreach($categoryProducts as $product)
                                            <div class="item-card bg-gray-50 rounded-lg overflow-hidden border border-gray-200" data-category="{{ Str::slug($categoryName) }}">
                                                <div class="flex">
                                                    <!-- Checkbox for bulk selection -->
                                                    <div class="flex items-center p-4">
                                                        <input type="checkbox" class="product-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                                               value="{{ $product->id }}" 
                                                               onchange="updateBulkButton()">
                                                    </div>
                                                    
                                                    <!-- Product Image -->
                                                    <div class="w-24 h-24 bg-gray-300 flex-shrink-0">
                                                        @if($product->image)
                                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                        @else
                                                            <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                                                <i class="fas fa-utensils text-gray-500"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Product Info -->
                                                    <div class="flex-1 p-4">
                                                        <div class="flex justify-between items-start mb-2">
                                                            <h5 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h5>
                                                            <div class="flex flex-col items-end">
                                                                <span class="text-lg font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                                                                <span class="text-xs {{ $product->is_available ? 'text-green-600' : 'text-red-600' }}">
                                                                    {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        
                                                        @if($product->description)
                                                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                                                        @endif
                                                        
                                                        <div class="flex justify-between items-center">
                                                            <div class="flex space-x-1">
                                                                @if($product->is_customizable)
                                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                                        <i class="fas fa-sliders-h mr-1"></i>Options
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="flex space-x-2">
                                                                <a href="{{ route('restaurant.products.edit', $product->id) }}" 
                                                                   class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                                                    <i class="fas fa-edit mr-1"></i>Edit
                                                                </a>
                                                                
                                                                @if($product->is_customizable)
                                                                    <a href="{{ route('restaurant.products.customize.edit', $product->id) }}" 
                                                                       class="text-purple-600 hover:text-purple-900 text-sm font-medium">
                                                                        <i class="fas fa-cogs mr-1"></i>Customize
                                                                    </a>
                                                                @endif
                                                                
                                                                <button onclick="toggleAvailability({{ $product->id }})" 
                                                                        class="text-orange-600 hover:text-orange-900 text-sm font-medium">
                                                                    <i class="fas fa-toggle-{{ $product->is_available ? 'on' : 'off' }} mr-1"></i>Toggle
                                                                </button>
                                                                
                                                                <button onclick="deleteProduct({{ $product->id }})" 
                                                                        class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                                    <i class="fas fa-trash mr-1"></i>Delete
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-12">
                                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-utensils text-gray-400 text-3xl"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">No menu items found</h3>
                                <p class="text-gray-600 mb-4">Start adding items to your menu to see them here.</p>
                                <a href="{{ route('restaurant.products.create') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>Add First Item
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Edit Modal -->
<div id="bulk-edit-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform max-w-lg w-full mx-4">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Bulk Edit Products</h3>
                <button type="button" onclick="closeBulkEditModal()" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-2">
                    You have selected <span id="modal-selected-count" class="font-semibold">0</span> products.
                </p>
            </div>

            <div class="space-y-6">
                <!-- Availability Update -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Update Availability</label>
                    <div class="space-y-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="bulk_availability" value="available" class="form-radio h-4 w-4 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-check-circle text-green-600 mr-1"></i>
                                Mark as Available
                            </span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="bulk_availability" value="unavailable" class="form-radio h-4 w-4 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-times-circle text-red-600 mr-1"></i>
                                Mark as Unavailable
                            </span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="bulk_availability" value="" checked class="form-radio h-4 w-4 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">
                                <i class="fas fa-minus-circle text-gray-600 mr-1"></i>
                                Don't change availability
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Category Update -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Move to Category</label>
                    <select id="bulk_category" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Don't change category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Update -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Adjustment</label>
                    <div class="flex space-x-2">
                        <select id="bulk_price_type" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">No change</option>
                            <option value="increase_percent">Increase by %</option>
                            <option value="decrease_percent">Decrease by %</option>
                            <option value="increase_amount">Increase by $</option>
                            <option value="decrease_amount">Decrease by $</option>
                        </select>
                        <input type="number" id="bulk_price_value" placeholder="Amount" step="0.01" min="0" 
                               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t flex justify-end space-x-3">
            <button type="button" onclick="closeBulkEditModal()" 
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                Cancel
            </button>
            <button type="button" onclick="applyBulkEdit()" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="fas fa-save mr-2"></i>Apply Changes
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category filtering
    const categoryFilters = document.querySelectorAll('.category-filter');
    const categorySections = document.querySelectorAll('.category-section');
    
    categoryFilters.forEach(filter => {
        filter.addEventListener('click', function() {
            // Update active filter
            categoryFilters.forEach(f => {
                f.classList.remove('bg-indigo-100', 'text-indigo-700', 'font-medium');
                f.classList.add('text-gray-700', 'hover:bg-gray-100');
            });
            this.classList.add('bg-indigo-100', 'text-indigo-700', 'font-medium');
            this.classList.remove('text-gray-700', 'hover:bg-gray-100');
            
            // Filter categories
            const category = this.getAttribute('data-category');
            categorySections.forEach(section => {
                if (category === 'all' || section.getAttribute('data-category') === category) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });
    
    // View mode toggle
    const viewModeButtons = document.querySelectorAll('.view-mode-btn');
    const itemsContainers = document.querySelectorAll('.items-container');
    
    viewModeButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active button
            viewModeButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.add('active', 'bg-indigo-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            
            // Update layout
            const mode = this.getAttribute('data-mode');
            itemsContainers.forEach(container => {
                if (mode === 'grid') {
                    container.classList.remove('grid-cols-1');
                    container.classList.add('grid-cols-2');
                } else {
                    container.classList.remove('grid-cols-2');
                    container.classList.add('grid-cols-1');
                }
            });
        });
    });
});

// Product management functions
function updateBulkButton() {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    const count = checkboxes.length;
    const bulkBtn = document.getElementById('bulk-edit-btn');
    const countSpan = document.getElementById('selected-count');
    
    countSpan.textContent = count;
    bulkBtn.disabled = count === 0;
    
    if (count > 0) {
        bulkBtn.classList.remove('disabled:opacity-50');
    } else {
        bulkBtn.classList.add('disabled:opacity-50');
    }
}

function selectAllProducts() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !allChecked;
    });
    
    updateBulkButton();
}

function openBulkEditModal() {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    const count = checkboxes.length;
    
    if (count === 0) {
        alert('Please select at least one product to edit.');
        return;
    }
    
    document.getElementById('modal-selected-count').textContent = count;
    document.getElementById('bulk-edit-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeBulkEditModal() {
    document.getElementById('bulk-edit-modal').classList.add('hidden');
    document.body.style.overflow = '';
    
    // Reset form
    document.querySelectorAll('input[name="bulk_availability"]').forEach(radio => {
        radio.checked = radio.value === '';
    });
    document.getElementById('bulk_category').value = '';
    document.getElementById('bulk_price_type').value = '';
    document.getElementById('bulk_price_value').value = '';
    document.getElementById('bulk_price_value').disabled = true;
}

function applyBulkEdit() {
    const selectedProducts = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
    
    if (selectedProducts.length === 0) {
        alert('No products selected.');
        return;
    }
    
    const availability = document.querySelector('input[name="bulk_availability"]:checked').value;
    const category = document.getElementById('bulk_category').value;
    const priceType = document.getElementById('bulk_price_type').value;
    const priceValue = document.getElementById('bulk_price_value').value;
    
    // Prepare data
    const data = {
        product_ids: selectedProducts,
        availability: availability,
        category_id: category,
        price_type: priceType,
        price_value: priceValue
    };
    
    // Show loading
    const submitButton = document.querySelector('#bulk-edit-modal button[onclick="applyBulkEdit()"]');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Applying...';
    submitButton.disabled = true;
    
    // Send AJAX request
    fetch('/restaurant/products/bulk-update', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        // Reset button
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
        
        if (data.success) {
            alert(`Successfully updated ${data.updated_count} products!`);
            closeBulkEditModal();
            
            // Uncheck all checkboxes
            document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = false);
            updateBulkButton();
            
            // Reload page to show changes
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            alert('Error updating products: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        // Reset button
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
        
        console.error('Error:', error);
        alert('Error updating products. Please try again.');
    });
}

// Enable/disable price value input based on price type selection
document.addEventListener('DOMContentLoaded', function() {
    const priceTypeSelect = document.getElementById('bulk_price_type');
    const priceValueInput = document.getElementById('bulk_price_value');
    
    if (priceTypeSelect) {
        priceTypeSelect.addEventListener('change', function() {
            priceValueInput.disabled = this.value === '';
            if (this.value === '') {
                priceValueInput.value = '';
            }
        });
    }
});

function toggleAvailability(productId) {
    if (confirm('Are you sure you want to toggle the availability of this item?')) {
        // AJAX call to toggle availability
        fetch(`/restaurant/products/${productId}/toggle-availability`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Reload to show updated status
            } else {
                alert('Error toggling availability: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error toggling availability');
        });
    }
}

function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/restaurant/products/${productId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

function bulkUpdateAvailability() {
    // This function is replaced by openBulkEditModal()
    openBulkEditModal();
}
</script>
@endsection 