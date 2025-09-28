<x-admin-layout>
    <div class="py-3">
        <div class="max-w-full mx-auto px-3 sm:px-4 lg:px-6">
            <!-- Header compacto -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 space-y-2 sm:space-y-0">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Assign Restaurants: {{ $seller->name }}</h1>
                    <p class="text-sm text-gray-600">Manage restaurant assignments for this seller</p>
                </div>
                <a href="{{ route('admin.sellers.territorial.edit', $seller) }}" class="px-3 py-1.5 bg-gray-200 rounded text-gray-700 hover:bg-gray-300 text-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
            </div>

            <!-- Alertas -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 text-green-800 px-3 py-2 rounded mb-3 text-sm">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 text-red-800 px-3 py-2 rounded mb-3 text-sm">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Info del Seller compacta -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mb-4 rounded">
                <div class="flex">
                    <i class="fas fa-info-circle text-blue-400 mt-0.5 mr-2"></i>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800">Seller Information</h3>
                        <div class="mt-1 text-sm text-blue-700 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <p><strong>Type:</strong> {{ ucfirst($seller->seller_type) }}</p>
                            <p><strong>Commission:</strong> {{ $seller->getApplicableCommission() }}%</p>
                            @if($seller->isTerritorial())
                                <p><strong>Territories:</strong> {{ $seller->activeTerritories->count() }} assigned</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Restaurantes Asignados -->
            @if($seller->affiliatedRestaurants->count() > 0)
            <div class="bg-white shadow rounded-lg mb-4 border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">
                        Assigned Restaurants ({{ $seller->affiliatedRestaurants->count() }})
                    </h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($seller->affiliatedRestaurants as $restaurant)
                        <div class="border rounded-lg p-3 bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="text-sm font-medium text-gray-900 truncate">{{ $restaurant->name }}</h4>
                                <form action="{{ route('admin.sellers.territorial.remove-restaurant-assignment', $seller) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                                    <button type="submit" onclick="return confirm('Remove this restaurant assignment?')"
                                        class="text-red-600 hover:text-red-900 text-sm p-1" title="Remove assignment">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                            <p class="text-xs text-gray-600">{{ $restaurant->city }}, {{ $restaurant->state }}</p>
                            <p class="text-xs text-gray-500">Joined: {{ $restaurant->affiliated_at->format('M d, Y') }}</p>
                            @if($restaurant->user)
                                <p class="text-xs text-gray-500">Owner: {{ $restaurant->user->name }}</p>
                            @endif
                            <div class="mt-2">
                                <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i> Assigned
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Restaurantes Disponibles -->
            <div class="bg-white shadow rounded-lg border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">
                        Available Restaurants ({{ $availableRestaurants->count() }})
                    </h3>
                </div>
                <div class="p-4">
                    @if($availableRestaurants->count() > 0)
                        <form action="{{ route('admin.sellers.territorial.store-restaurant-assignment', $seller) }}" method="POST">
                            @csrf
                            
                            <!-- Select all -->
                            <div class="mb-3">
                                <div class="flex items-center">
                                    <input type="checkbox" id="select_all" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                    <label for="select_all" class="ml-2 block text-sm text-gray-900">
                                        Select all
                                    </label>
                                </div>
                            </div>

                            <!-- Lista de restaurantes -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mb-4">
                                @foreach($availableRestaurants as $restaurant)
                                <div class="border rounded-lg p-3 hover:bg-gray-50">
                                    <div class="flex items-start">
                                        <input type="checkbox" name="restaurant_ids[]" value="{{ $restaurant->id }}" 
                                            class="restaurant-checkbox rounded border-gray-300 text-blue-600 shadow-sm mt-1 mr-3">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $restaurant->name }}</h4>
                                            <p class="text-xs text-gray-600">{{ $restaurant->city }}, {{ $restaurant->state }}</p>
                                            @if($restaurant->user)
                                                <p class="text-xs text-gray-500">Owner: {{ $restaurant->user->name }}</p>
                                            @endif
                                            <p class="text-xs text-gray-500 truncate">{{ $restaurant->email }}</p>
                                            
                                            @if($seller->isTerritorial())
                                                <div class="mt-2">
                                                    @if($seller->hasTerritory($restaurant->state, $restaurant->city))
                                                        <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">
                                                            <i class="fas fa-map-marker-alt mr-1"></i> In territory
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i> Outside territory
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Botones de acción -->
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-2 sm:space-y-0">
                                <div class="text-sm text-gray-600">
                                    <span id="selected_count">0</span> restaurants selected
                                </div>
                                <button type="submit" id="assign_button" disabled
                                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed">
                                    <i class="fas fa-plus mr-1"></i> Assign Selected
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center text-gray-500 py-6">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-store text-gray-400"></i>
                            </div>
                            <h4 class="text-base font-medium mb-1">No restaurants available</h4>
                            <p class="text-sm">
                                @if($seller->isTerritorial())
                                    No unassigned restaurants in this seller's territories.
                                @else
                                    All restaurants are already assigned or no restaurants are available.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Handle multiple selection
        const selectAllCheckbox = document.getElementById('select_all');
        const restaurantCheckboxes = document.querySelectorAll('.restaurant-checkbox');
        const selectedCountSpan = document.getElementById('selected_count');
        const assignButton = document.getElementById('assign_button');

        function updateSelectedCount() {
            const selectedCount = document.querySelectorAll('.restaurant-checkbox:checked').length;
            selectedCountSpan.textContent = selectedCount;
            assignButton.disabled = selectedCount === 0;
        }

        selectAllCheckbox.addEventListener('change', function() {
            restaurantCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });

        restaurantCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSelectedCount();
                
                // Update "Select all" state
                const totalCheckboxes = restaurantCheckboxes.length;
                const checkedCheckboxes = document.querySelectorAll('.restaurant-checkbox:checked').length;
                
                selectAllCheckbox.checked = checkedCheckboxes === totalCheckboxes;
                selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
            });
        });

        // Initialize counter
        updateSelectedCount();
    </script>
    @endpush
</x-admin-layout> 