@extends('layouts.restaurant')

@section('title', 'Menu Templates')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Menu Templates</h1>
            <p class="text-gray-600 mt-1">Choose from our professionally designed menu templates to quickly set up your restaurant menu</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('restaurant.menu-templates.create') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors font-medium">
                <i class="fas fa-plus mr-2"></i>Create New Template
            </a>
            <a href="{{ route('restaurant.menu') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Menu
            </a>
        </div>
    </div>

    <!-- Featured Templates -->
    @if($featuredTemplates->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Featured Templates</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredTemplates as $template)
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
                        <i class="fas fa-star mr-1"></i>Featured
                    </span>
                    <span class="text-sm text-gray-600">{{ $template->usage_count }} restaurants using</span>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $template->name }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($template->description, 100) }}</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span class="capitalize">{{ str_replace('_', ' ', $template->cuisine_type) }}</span>
                    <span>{{ $template->total_items }} items</span>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('restaurant.menu-templates.show', $template) }}" 
                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        View Details
                    </a>
                    <a href="{{ route('restaurant.menu-templates.edit', $template) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-3 rounded-lg transition-colors" title="Edit Template">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('restaurant.menu-templates.preview', $template) }}" 
                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 py-2 px-3 rounded-lg transition-colors" title="Preview">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Templates</h3>
        
        <form method="GET" action="{{ route('restaurant.menu-templates.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Template name..." 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cuisine Type</label>
                <select name="cuisine_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Cuisines</option>
                    @foreach($cuisineTypes as $value => $label)
                        <option value="{{ $value }}" {{ request('cuisine_type') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Restaurant Type</label>
                <select name="restaurant_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    @foreach($restaurantTypes as $value => $label)
                        <option value="{{ $value }}" {{ request('restaurant_type') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Template Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($templates as $template)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            @if($template->image)
                <div class="h-48 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $template->image) }}')"></div>
            @else
                <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-utensils text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 text-sm">{{ $template->cuisine_type ? ucfirst($template->cuisine_type) : 'Menu' }} Template</p>
                    </div>
                </div>
            @endif
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex space-x-2">
                        @if($template->cuisine_type)
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
                                {{ ucfirst(str_replace('_', ' ', $template->cuisine_type)) }}
                            </span>
                        @endif
                        @if($template->restaurant_type)
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                                {{ ucfirst(str_replace('_', ' ', $template->restaurant_type)) }}
                            </span>
                        @endif
                    </div>
                    
                    @if($template->is_featured)
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full">
                            <i class="fas fa-star mr-1"></i>Featured
                        </span>
                    @endif
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $template->name }}</h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $template->description }}</p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <div class="flex items-center space-x-4">
                        <span><i class="fas fa-list mr-1"></i>{{ $template->total_items }} items</span>
                        <span><i class="fas fa-award mr-1"></i>{{ $template->signature_items_count ?? 0 }} signature</span>
                    </div>
                    <span class="text-xs">{{ $template->usage_count }} using</span>
                </div>
                
                @if($template->estimated_setup_cost)
                <div class="mb-4">
                    <span class="text-lg font-bold text-green-600">${{ number_format($template->estimated_setup_cost, 0) }}</span>
                    <span class="text-sm text-gray-500">estimated setup cost</span>
                </div>
                @endif
                
                <div class="flex space-x-2">
                    <a href="{{ route('restaurant.menu-templates.show', $template) }}" 
                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        View Template
                    </a>
                    <a href="{{ route('restaurant.menu-templates.edit', $template) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-3 rounded-lg transition-colors" title="Edit Template">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('restaurant.menu-templates.preview', $template) }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded-lg transition-colors"
                       title="Preview">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No templates found</h3>
            <p class="text-gray-600 mb-4">Try adjusting your filters or search criteria.</p>
            <a href="{{ route('restaurant.menu-templates.index') }}" class="text-blue-600 hover:text-blue-800">
                Clear all filters
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($templates->hasPages())
    <div class="mt-8">
        {{ $templates->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection