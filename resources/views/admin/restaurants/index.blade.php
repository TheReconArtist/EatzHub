<x-admin-layout>
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 gap-4">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">{{ __('Manage Restaurants') }}</h1>
        <div class="flex gap-2">
            <!-- Bulk Delete Button (hidden initially) -->
            <button id="bulkDeleteBtn" type="button" 
                    class="hidden inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                    onclick="confirmBulkDelete()">
                <i class="fas fa-trash mr-2"></i>
                <span class="hidden sm:inline">Delete Selected</span>
                <span class="sm:hidden">Delete</span>
                (<span id="selectedCount">0</span>)
            </button>
            <a href="{{ route('admin.restaurants.create') }}" class="inline-flex items-center px-4 py-2 bg-primary rounded-md text-white hover:bg-primary-dark transition-colors">
                <i class="fas fa-plus mr-2"></i>
                <span class="hidden sm:inline">{{ __('Add Restaurant') }}</span>
                <span class="sm:hidden">{{ __('Add') }}</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-md" role="alert">
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-4 lg:p-6 mb-6">
        <form action="{{ route('admin.restaurants.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Search') }}</label>
                <input type="text" 
                       name="search" 
                       id="search" 
                       value="{{ request('search') }}" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
                    placeholder="{{ __('Restaurant name or ID...') }}">
            </div>
            <div class="lg:w-48">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Status') }}</label>
                <select name="status" 
                        id="status" 
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                </select>
            </div>
            <div class="lg:self-end">
                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 lg:flex-initial px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark transition-colors">
                        <i class="fas fa-search mr-2"></i>{{ __('Filter') }}
                </button>
                    <a href="{{ route('admin.restaurants.index') }}" class="flex-1 lg:flex-initial px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 transition-colors">
                        <i class="fas fa-redo mr-2"></i>{{ __('Reset') }}
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Desktop Table View (hidden on small screens) -->
    <div class="hidden lg:block bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg mb-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" onchange="toggleAll(this)">
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Restaurant') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Owner') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stats') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($restaurants as $restaurant)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <input type="checkbox" name="restaurant_ids[]" value="{{ $restaurant->id }}" 
                                   class="restaurant-checkbox rounded border-gray-300 text-primary focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" 
                                   onchange="updateBulkDeleteButton()">
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-lg bg-primary flex items-center justify-center text-white font-semibold text-lg">
                                        {{ substr($restaurant->name, 0, 2) }}
                                    </div>
                                </div>
                                <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</div>
                                    <div class="text-sm text-gray-500">#{{ $restaurant->id }}</div>
                            @if($restaurant->address)
                                        <div class="text-xs text-gray-400 mt-1">{{ Str::limit($restaurant->address, 40) }}</div>
                            @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                            {{ $restaurant->seller->name ?? 'N/A' }}
                            </div>
                            @if($restaurant->seller)
                                <div class="text-xs text-gray-500">{{ $restaurant->seller->email }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-shopping-bag text-gray-400 mr-2"></i>
                            <span class="font-medium">{{ $restaurant->orders_count }}</span>
                                    <span class="text-gray-500 ml-1">orders</span>
                                </div>
                                <div class="flex items-center mt-1">
                                    <i class="fas fa-dollar-sign text-green-500 mr-2"></i>
                            <span class="font-medium text-green-600">${{ number_format($restaurant->total_revenue ?? 0, 2) }}</span>
                                </div>
                                <div class="flex items-center mt-1">
                                    <i class="fas fa-percentage text-blue-500 mr-2"></i>
                            <span class="font-medium text-blue-600">${{ number_format($restaurant->total_commission ?? 0, 2) }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="space-y-2">
                            <form action="{{ route('admin.restaurants.toggle', $restaurant->id) }}" method="POST" class="inline">
                                @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium transition-colors
                                    {{ $restaurant->is_active 
                                        ? 'bg-green-100 text-green-800 hover:bg-green-200' 
                                            : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                        <div class="w-2 h-2 rounded-full mr-1.5 {{ $restaurant->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                    {{ $restaurant->is_active ? __('Active') : __('Inactive') }}
                                </button>
                            </form>
                                <br>
                            <form action="{{ route('admin.restaurants.toggle-featured', $restaurant->id) }}" method="POST" class="inline">
                                @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium transition-colors
                                    {{ $restaurant->is_featured 
                                        ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' 
                                            : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                        <i class="fas fa-star mr-1.5 {{ $restaurant->is_featured ? 'text-yellow-500' : 'text-gray-400' }}"></i>
                                        {{ $restaurant->is_featured ? __('Featured') : __('Not Featured') }}
                                </button>
                            </form>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-1">
                                <a href="{{ route('admin.restaurants.show', $restaurant->id) }}" 
                                   class="inline-flex items-center p-2 text-white bg-primary hover:bg-primary-dark rounded transition-colors" 
                                   title="{{ __('View') }}">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('restaurants.show', $restaurant->id) }}" 
                                   target="_blank"
                                   class="inline-flex items-center p-2 text-white bg-purple-500 hover:bg-purple-600 rounded transition-colors" 
                                   title="{{ __('admin.preview') }}">
                                    <i class="fas fa-external-link-alt text-xs"></i>
                                </a>
                                <a href="{{ route('admin.restaurants.menu.index', $restaurant) }}" 
                                   class="inline-flex items-center p-2 text-white bg-green-500 hover:bg-green-600 rounded transition-colors" 
                                   title="{{ __('Manage Menu') }}">
                                    <i class="fas fa-utensils text-xs"></i>
                                </a>
                                <a href="{{ route('admin.restaurants.tax-settings', $restaurant->id) }}" 
                                   class="inline-flex items-center p-2 text-white bg-blue-500 hover:bg-blue-600 rounded transition-colors" 
                                   title="{{ __('Tax Settings') }}">
                                    <i class="fas fa-percentage text-xs"></i>
                                </a>
                                <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" 
                                   class="inline-flex items-center p-2 text-white bg-yellow-500 hover:bg-yellow-600 rounded transition-colors" 
                                   title="{{ __('Edit') }}">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.restaurants.destroy', $restaurant->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this restaurant?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center p-2 text-white bg-red-600 hover:bg-red-700 rounded transition-colors" 
                                            title="{{ __('Delete') }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-store text-gray-300 text-6xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('No restaurants found') }}</h3>
                                <p class="text-sm text-gray-500">{{ __('Try adjusting your search criteria or add a new restaurant') }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Cards View (visible only on small screens) -->
    <div class="lg:hidden space-y-4">
        @forelse($restaurants as $restaurant)
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10 bg-primary rounded-lg flex items-center justify-center text-white font-semibold">
                        {{ substr($restaurant->name, 0, 2) }}
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</h3>
                        <p class="text-xs text-gray-500">#{{ $restaurant->id }}</p>
                    </div>
                </div>
            </div>
            
            @if($restaurant->address)
                <div class="mb-3">
                    <p class="text-xs text-gray-600 flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                        {{ Str::limit($restaurant->address, 60) }}
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500 mb-1">Owner</div>
                    <div class="text-sm font-medium text-gray-900">{{ $restaurant->seller->name ?? 'N/A' }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500 mb-1">Orders</div>
                    <div class="text-sm font-medium text-gray-900">{{ $restaurant->orders_count }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500 mb-1">Revenue</div>
                    <div class="text-sm font-medium text-green-600">${{ number_format($restaurant->total_revenue ?? 0, 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="text-xs text-gray-500 mb-1">Commission</div>
                    <div class="text-sm font-medium text-blue-600">${{ number_format($restaurant->total_commission ?? 0, 2) }}</div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 mb-4">
                <form action="{{ route('admin.restaurants.toggle', $restaurant->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-colors
                        {{ $restaurant->is_active 
                            ? 'bg-green-100 text-green-800 hover:bg-green-200' 
                            : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                        <div class="w-2 h-2 rounded-full mr-1.5 {{ $restaurant->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                        {{ $restaurant->is_active ? __('Active') : __('Inactive') }}
                    </button>
                </form>
                
                <form action="{{ route('admin.restaurants.toggle-featured', $restaurant->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-colors
                        {{ $restaurant->is_featured 
                            ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' 
                            : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        <i class="fas fa-star mr-1 {{ $restaurant->is_featured ? 'text-yellow-500' : 'text-gray-400' }}"></i>
                        {{ $restaurant->is_featured ? 'Featured' : 'Not Featured' }}
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-2 gap-2 mb-2">
                <a href="{{ route('admin.restaurants.show', $restaurant->id) }}" 
                   class="inline-flex items-center justify-center px-3 py-2 text-white bg-primary hover:bg-primary-dark rounded transition-colors text-xs" 
                   title="{{ __('View') }}">
                    <i class="fas fa-eye mr-1"></i>View
                </a>
                <a href="{{ route('restaurants.show', $restaurant->id) }}" 
                   target="_blank"
                   class="inline-flex items-center justify-center px-3 py-2 text-white bg-purple-500 hover:bg-purple-600 rounded transition-colors text-xs" 
                   title="{{ __('admin.preview') }}">
                    <i class="fas fa-external-link-alt mr-1"></i>Preview
                </a>
                <a href="{{ route('admin.restaurants.menu.index', $restaurant) }}" 
                   class="inline-flex items-center justify-center px-3 py-2 text-white bg-green-500 hover:bg-green-600 rounded transition-colors text-xs" 
                   title="{{ __('Menu') }}">
                    <i class="fas fa-utensils mr-1"></i>Menu
                </a>
                <a href="{{ route('admin.restaurants.tax-settings', $restaurant->id) }}" 
                   class="inline-flex items-center justify-center px-3 py-2 text-white bg-blue-500 hover:bg-blue-600 rounded transition-colors text-xs" 
                   title="{{ __('Tax Settings') }}">
                    <i class="fas fa-percentage mr-1"></i>Tax
                </a>
                <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" 
                   class="inline-flex items-center justify-center px-3 py-2 text-white bg-yellow-500 hover:bg-yellow-600 rounded transition-colors text-xs" 
                   title="{{ __('Edit') }}">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
            </div>
            <div class="flex space-x-2">
                <form action="{{ route('admin.restaurants.destroy', $restaurant->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this restaurant?') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-3 py-2 text-white bg-red-600 hover:bg-red-700 rounded transition-colors text-xs" 
                            title="{{ __('Delete') }}">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-store text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('No restaurants found') }}</h3>
                <p class="text-sm text-gray-500 mb-4">{{ __('Try adjusting your search criteria or add a new restaurant') }}</p>
                <a href="{{ route('admin.restaurants.create') }}" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark transition-colors">
                    <i class="fas fa-plus mr-2"></i>{{ __('Add Restaurant') }}
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $restaurants->links() }}
    </div>

    <!-- Hidden form for bulk delete -->
    <form id="bulkDeleteForm" action="{{ route('admin.restaurants.bulk-delete') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" id="selectedRestaurantIds" name="restaurant_ids">
    </form>

    <script>
        function toggleAll(checkbox) {
            const checkboxes = document.querySelectorAll('.restaurant-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
            updateBulkDeleteButton();
        }

        function updateBulkDeleteButton() {
            const checkboxes = document.querySelectorAll('.restaurant-checkbox:checked');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');
            
            if (checkboxes.length > 0) {
                bulkDeleteBtn.classList.remove('hidden');
                selectedCount.textContent = checkboxes.length;
            } else {
                bulkDeleteBtn.classList.add('hidden');
            }

            // Update "select all" checkbox
            const selectAllCheckbox = document.getElementById('selectAll');
            const allCheckboxes = document.querySelectorAll('.restaurant-checkbox');
            selectAllCheckbox.checked = checkboxes.length === allCheckboxes.length;
        }

        function confirmBulkDelete() {
            const checkboxes = document.querySelectorAll('.restaurant-checkbox:checked');
            const selectedIds = Array.from(checkboxes).map(cb => cb.value);
            
            if (selectedIds.length === 0) {
                alert('Please select restaurants to delete.');
                return;
            }

            const restaurantNames = Array.from(checkboxes).map(cb => {
                const row = cb.closest('tr');
                return row.querySelector('.text-sm.font-medium.text-gray-900').textContent.trim();
            });

            const confirmMessage = `Are you sure you want to delete ${selectedIds.length} restaurant(s)?\n\nThis will also delete:\n- All orders for these restaurants\n- All products for these restaurants\n- All related data\n\nRestaurants to delete:\n${restaurantNames.join('\n')}\n\nThis action cannot be undone!`;
            
            if (confirm(confirmMessage)) {
                document.getElementById('selectedRestaurantIds').value = JSON.stringify(selectedIds);
                document.getElementById('bulkDeleteForm').submit();
            }
        }

        // Initialize button state on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateBulkDeleteButton();
        });
    </script>
</x-admin-layout> 