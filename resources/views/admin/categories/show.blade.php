<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.category') }}: {{ $category->name }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-4 py-2 bg-yellow-500 rounded-md text-white hover:bg-yellow-600 transition">
                        <i class="fas fa-edit mr-1"></i> {{ __('admin.edit') }}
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.category_details') }}</h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.name') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->name }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.slug') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->slug }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.description') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->description ?: __('admin.no_description') }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.position') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->position }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.state') }}</h3>
                                    <p class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $category->is_active ? __('admin.active') : __('admin.inactive') }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.restaurants_count') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $restaurantsCount }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.created_at') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500">{{ __('admin.updated_at') }}</h3>
                                    <p class="mt-1 text-sm text-gray-900">{{ $category->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ __('admin.visual_elements') }}</h2>
                            
                            <div class="space-y-6">
                                @if ($category->image)
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 mb-2">{{ __('admin.image') }}</h3>
                                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="h-40 w-auto object-cover rounded-md">
                                    </div>
                                @endif
                                
                                @if ($category->icon)
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 mb-2">{{ __('admin.icon') }}</h3>
                                        <div class="flex items-center space-x-4">
                                            <span class="inline-flex items-center justify-center h-12 w-12 rounded-full {{ $category->color ? 'bg-' . $category->color : 'bg-gray-200' }}">
                                                <i class="fas fa-{{ $category->icon }} text-white text-xl"></i>
                                            </span>
                                            <div>
                                                <p class="text-sm text-gray-900">fa-{{ $category->icon }}</p>
                                                @if ($category->color)
                                                    <p class="text-sm text-gray-500">{{ $category->color }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end space-x-4">
                        <form action="{{ route('admin.categories.toggle', $category->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-md {{ $category->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white transition">
                                <i class="fas {{ $category->is_active ? 'fa-ban' : 'fa-check' }} mr-1"></i>
                                {{ $category->is_active ? __('admin.deactivate') : __('admin.activate') }}
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('admin.are_you_sure_delete_category') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-md text-white transition">
                                <i class="fas fa-trash mr-1"></i> {{ __('admin.delete') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 