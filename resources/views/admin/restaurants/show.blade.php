<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6 ">
                <h1 class="text-3xl font-bold text-gray-800">{{ $restaurant->name }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" class="px-4 py-2 bg-yellow-500 rounded-md text-white hover:bg-yellow-600 transition">
                        <i class="fas fa-edit mr-1"></i> {{ __('Edit Restaurant') }}
                    </a>
                    <a href="{{ route('admin.restaurants.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to List') }}
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row">
                        <!-- Imagen y detalles básicos -->
                        <div class="lg:w-1/3 mb-6 lg:mb-0">
                            <div class="flex flex-col items-center">
                                @if($restaurant->logo)
                                    <img class="w-48 h-48 object-cover rounded-lg shadow mb-4" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                @else
                                    <div class="w-48 h-48 bg-gray-200 rounded-lg shadow mb-4 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                @endif
                                
                                <form action="{{ route('admin.restaurants.toggle', $restaurant->id) }}" method="POST" class="w-full flex justify-center mt-2">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 text-sm font-semibold rounded-full w-32 text-center
                                        {{ $restaurant->is_active 
                                            ? 'bg-green-100 text-green-800 hover:bg-green-200' 
                                            : 'bg-red-100 text-red-800 hover:bg-red-200' }} 
                                        transition">
                                        {{ $restaurant->is_active ? __('Active') : __('Inactive') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Información detallada -->
                        <div class="lg:w-2/3 lg:pl-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('ID') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">#{{ $restaurant->id }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Owner') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->seller->name ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Email') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->email }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Phone') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->phone }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Opening Hours') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">
                                        {{ $restaurant->opening_time }} - {{ $restaurant->closing_time }}
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Base Commission Rate') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->base_commission_rate }}%</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Delivery Radius') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->delivery_radius }} miles</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('Created At') }}</h3>
                                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->created_at->format('Y-m-d H:i') }}</p>
                                </div>
                            </div>
                            
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-500">{{ __('Address') }}</h3>
                                <p class="mt-1 text-base font-semibold text-gray-900">{{ $restaurant->address }}</p>
                            </div>
                            
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-500">{{ __('Description') }}</h3>
                                <p class="mt-1 text-base text-gray-900">{{ $restaurant->description ?? __('No description available') }}</p>
                            </div>
                            
                            <!-- Location and Classification Details -->
                            @if($restaurant->city || $restaurant->state || $restaurant->zip_code || $restaurant->restaurant_type || $restaurant->cuisine_country || $restaurant->cuisine_type)
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Location & Classification') }}</h3>
                                
                                <!-- Location Details -->
                                @if($restaurant->city || $restaurant->state || $restaurant->zip_code)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('Location Details') }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @if($restaurant->city)
                                        <div class="bg-gray-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-gray-500">{{ __('City') }}</p>
                                            <p class="text-sm font-semibold text-gray-900">{{ $restaurant->city }}</p>
                                        </div>
                                        @endif
                                        @if($restaurant->state)
                                        <div class="bg-gray-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-gray-500">{{ __('State') }}</p>
                                            <p class="text-sm font-semibold text-gray-900">{{ $restaurant->state }}</p>
                                        </div>
                                        @endif
                                        @if($restaurant->zip_code)
                                        <div class="bg-gray-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-gray-500">{{ __('Zip Code') }}</p>
                                            <p class="text-sm font-semibold text-gray-900">{{ $restaurant->zip_code }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Restaurant Classification -->
                                @if($restaurant->restaurant_type || $restaurant->cuisine_country || $restaurant->cuisine_type)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('Restaurant Classification') }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @if($restaurant->restaurant_type)
                                        <div class="bg-blue-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-blue-600">{{ __('Restaurant Type') }}</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                                {{ ucfirst(str_replace('_', ' ', $restaurant->restaurant_type)) }}
                                            </span>
                                        </div>
                                        @endif
                                        @if($restaurant->cuisine_country)
                                        <div class="bg-green-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-green-600">{{ __('Cuisine Origin') }}</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                                {{ ucfirst($restaurant->cuisine_country) }}
                                            </span>
                                        </div>
                                        @endif
                                        @if($restaurant->cuisine_type)
                                        <div class="bg-purple-50 p-3 rounded-md">
                                            <p class="text-xs font-medium text-purple-600">{{ __('Cuisine Types') }}</p>
                                            <p class="text-sm font-semibold text-purple-900 mt-1">{{ $restaurant->cuisine_type }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Estadísticas -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">{{ __('Performance Statistics') }}</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-blue-500 mb-1">{{ __('Total Orders') }}</h3>
                            <p class="text-2xl font-bold text-blue-800">{{ $restaurant->orders_count }}</p>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-green-500 mb-1">{{ __('Total Revenue') }}</h3>
                            <p class="text-2xl font-bold text-green-800">${{ number_format($restaurant->total_revenue ?? 0, 2) }}</p>
                        </div>
                        
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-purple-500 mb-1">{{ __('Total Commission') }}</h3>
                            <p class="text-2xl font-bold text-purple-800">${{ number_format($restaurant->total_commission ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Acciones de administración -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">{{ __('Administrative Actions') }}</h2>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('admin.restaurants.menu.index', $restaurant) }}" class="px-6 py-2 bg-green-500 rounded-md text-white hover:bg-green-600 transition">
                            <i class="fas fa-utensils mr-1"></i> {{ __('Manage Menu') }}
                        </a>
                        
                        <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" class="px-6 py-2 bg-yellow-500 rounded-md text-white hover:bg-yellow-600 transition">
                            <i class="fas fa-edit mr-1"></i> {{ __('Edit Restaurant') }}
                        </a>
                        
                        <form action="{{ route('admin.restaurants.toggle', $restaurant->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-2 rounded-md text-white hover:bg-opacity-80 transition
                                {{ $restaurant->is_active 
                                    ? 'bg-red-500 hover:bg-red-600' 
                                    : 'bg-green-500 hover:bg-green-600' }}">
                                <i class="fas {{ $restaurant->is_active ? 'fa-ban' : 'fa-check' }} mr-1"></i>
                                {{ $restaurant->is_active ? __('Deactivate Restaurant') : __('Activate Restaurant') }}
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.restaurants.toggle-featured', $restaurant->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-2 rounded-md text-white hover:bg-opacity-80 transition
                                {{ $restaurant->is_featured 
                                    ? 'bg-yellow-500 hover:bg-yellow-600' 
                                    : 'bg-indigo-500 hover:bg-indigo-600' }}">
                                <i class="fas {{ $restaurant->is_featured ? 'fa-star' : 'fa-star' }} mr-1"></i>
                                {{ $restaurant->is_featured ? __('Remove from Featured') : __('Mark as Featured') }}
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.restaurants.destroy', $restaurant->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure? This action cannot be undone.') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2 bg-red-600 rounded-md text-white hover:bg-red-700 transition">
                                <i class="fas fa-trash mr-1"></i> {{ __('Delete Restaurant') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 