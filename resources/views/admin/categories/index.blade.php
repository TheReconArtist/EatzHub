<x-admin-layout>
    <div style="width: 100%; padding: 24px;">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.categories_title') }}</h1>
            @can('create.categories')
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-primary rounded-md text-white hover:bg-primary-dark transition">
                <i class="fas fa-plus mr-1"></i> {{ __('admin.new_category') }}
            </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg" style="width: 100%;">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="overflow-x-auto" style="width: 100%;">
                    <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.position') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.image') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.icon') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.restaurants_count') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.state') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $category->position }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if ($category->image)
                                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}"
                                                class="h-12 w-12 object-cover rounded-md">
                                        @else
                                            <div class="h-12 w-12 bg-gray-200 rounded-md flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                        @if ($category->description)
                                            <div class="text-sm text-gray-500">{{ Str::limit($category->description, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if ($category->icon)
                                            <span class="inline-flex items-center justify-center h-8 w-8 rounded-full {{ $category->color ? 'bg-' . $category->color : 'bg-gray-200' }}">
                                                <i class="fas fa-{{ $category->icon }} text-white"></i>
                                            </span>
                                        @else
                                            <span class="text-gray-400">{{ __('admin.no_icon') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $category->restaurants_count }} {{ __('admin.restaurants') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $category->is_active ? __('admin.active') : __('admin.inactive') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-1">
                                            @can('view.categories')
                                            <a href="{{ route('admin.categories.show', $category->id) }}" class="text-white bg-primary hover:bg-primary-dark px-2 py-1 rounded text-xs" title="{{ __('admin.view') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @endcan
                                            @can('edit.categories')
                                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-white bg-yellow-500 hover:bg-yellow-600 px-2 py-1 rounded text-xs" title="{{ __('admin.edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endcan
                                            <form action="{{ route('admin.categories.toggle', $category->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-white px-2 py-1 rounded text-xs {{ $category->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}" title="{{ $category->is_active ? __('admin.deactivate') : __('admin.activate') }}">
                                                    <i class="fas {{ $category->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                                </button>
                                            </form>
                                            @can('delete.categories')
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('admin.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-2 py-1 rounded text-xs" title="{{ __('admin.delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-tags text-gray-300 text-4xl mb-2"></i>
                                            <p class="text-lg font-medium">{{ __('admin.no_categories') }}</p>
                                            <p class="text-sm">{{ __('admin.create_first_category') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-6">
            {{ $categories->links() }}
        </div>
    </div>
</x-admin-layout> 