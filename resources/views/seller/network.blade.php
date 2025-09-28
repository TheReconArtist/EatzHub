@extends('layouts.seller')

@section('title', 'My Restaurant Network')

@section('content')
    <div class="py-6">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">My Restaurant Network</h1>
                        <p class="text-gray-600 mt-2">Manage and track all restaurants linked to your seller program</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('seller.register-restaurant') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                            <i class="fas fa-plus"></i>
                            <span>Add Restaurant</span>
                        </a>
                        <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                            <i class="fas fa-print"></i>
                            <span>View Report</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 lg:p-3 rounded-full bg-green-100 text-green-600 mr-3 lg:mr-4">
                            <i class="fas fa-store text-xl lg:text-2xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-500 text-xs lg:text-sm font-medium">Total Restaurants</p>
                            <p class="text-xl lg:text-2xl font-bold text-gray-900 truncate">{{ $stats['total_restaurants'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 lg:p-3 rounded-full bg-blue-100 text-blue-600 mr-3 lg:mr-4">
                            <i class="fas fa-check-circle text-xl lg:text-2xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-500 text-xs lg:text-sm font-medium">Active Restaurants</p>
                            <div class="flex items-baseline">
                                <p class="text-xl lg:text-2xl font-bold text-gray-900">{{ $stats['active_restaurants'] }}</p>
                                <p class="text-xs text-green-600 ml-2 font-medium">
                                    {{ $stats['total_restaurants'] > 0 ? round(($stats['active_restaurants'] / $stats['total_restaurants']) * 100, 1) : 0 }}%
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 lg:p-3 rounded-full bg-yellow-100 text-yellow-600 mr-3 lg:mr-4">
                            <i class="fas fa-dollar-sign text-xl lg:text-2xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-500 text-xs lg:text-sm font-medium">Total Commissions</p>
                            <p class="text-xl lg:text-2xl font-bold text-gray-900 truncate">${{ number_format($stats['total_commissions'], 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 lg:p-3 rounded-full bg-purple-100 text-purple-600 mr-3 lg:mr-4">
                            <i class="fas fa-shopping-bag text-xl lg:text-2xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-500 text-xs lg:text-sm font-medium">Total Orders</p>
                            <p class="text-xl lg:text-2xl font-bold text-gray-900 truncate">{{ number_format($stats['total_orders']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Growth Chart & Geographic Distribution -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 lg:gap-6 mb-8">
                <!-- Growth Chart -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Network Growth</h3>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-500">Last 6 months</span>
                        </div>
                    </div>
                    <div class="relative h-64">
                        <canvas id="growthChart" class="w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Geographic Distribution -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Geographic Distribution</h3>
                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                    </div>
                    <div class="space-y-3">
                        @forelse($geographicDistribution as $location)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">{{ $location['location'] }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-600">{{ $location['count'] }} restaurants</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['total_restaurants'] > 0 ? ($location['count'] / $stats['total_restaurants']) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500">No geographic data available</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Top Performers & Attention Needed -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 lg:gap-6 mb-8">
                <!-- Top Performers -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Top Performers</h3>
                        <i class="fas fa-trophy text-yellow-500"></i>
                    </div>
                    <div class="space-y-4">
                        @forelse($topPerformers as $index => $restaurant)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-yellow-500 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                    {{ $index + 1 }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-gray-900 truncate">{{ $restaurant->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $restaurant->orders_count }} orders</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600">${{ number_format($restaurant->total_commission, 2) }}</p>
                                <p class="text-xs text-gray-500">commission</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500">No performance data available</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Attention Needed -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 lg:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Needs Attention</h3>
                        <i class="fas fa-exclamation-triangle text-orange-500"></i>
                    </div>
                    <div class="space-y-4">
                        @forelse($needsAttention as $restaurant)
                        <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-500 text-white rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-exclamation text-sm"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-gray-900 truncate">{{ $restaurant->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $restaurant->reason }}</p>
                                </div>
                            </div>
                            <a href="{{ route('restaurants.show', $restaurant->id) }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium whitespace-nowrap">
                                View Details
                            </a>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500">All restaurants are performing well!</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- All Restaurants Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-4 lg:px-6 py-4 border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <h3 class="text-lg font-semibold text-gray-900">All Restaurants</h3>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text" id="searchInput" placeholder="Search restaurants..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                            <select id="statusFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="restaurantsTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restaurant</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commission</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                                <th class="px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($restaurants as $restaurant)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            @if($restaurant->logo)
                                                <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="h-10 w-10 rounded-full object-cover">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-medium">
                                                    {{ substr($restaurant->name, 0, 2) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 min-w-0 flex-1">
                                            <div class="text-sm font-medium text-gray-900 truncate">{{ $restaurant->name }}</div>
                                            <div class="text-sm text-gray-500 truncate">{{ $restaurant->cuisine_type ?? 'Various' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $restaurant->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $restaurant->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $restaurant->city ?? 'N/A' }}
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    {{ number_format($restaurant->orders_count) }}
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    ${{ number_format($restaurant->commissions_sum_seller_commission_amount, 2) }}
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $restaurant->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('restaurants.show', $restaurant->id) }}" class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full hover:bg-green-200 transition-colors">
                                        <i class="fas fa-eye mr-1"></i>
                                        View Restaurant
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 lg:px-6 py-8 whitespace-nowrap text-sm text-gray-500 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <p>No restaurants found in your network</p>
                                        <a href="{{ route('seller.register-restaurant') }}" class="mt-2 text-green-600 hover:text-green-800 font-medium">
                                            Add your first restaurant
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Growth Chart
        const ctx = document.getElementById('growthChart').getContext('2d');
        const growthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($growthData['labels']),
                datasets: [{
                    label: 'Restaurants Added',
                    data: @json($growthData['data']),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Initialize search and filter functionality
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        
        if (searchInput && statusFilter) {
            searchInput.addEventListener('input', filterTable);
            statusFilter.addEventListener('change', filterTable);
        }

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusFilterValue = statusFilter.value;
            const table = document.getElementById('restaurantsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                if (row.cells.length < 2) continue; // Skip empty state row
                
                const name = row.cells[0].textContent.toLowerCase();
                const status = row.cells[1].textContent.toLowerCase();
                
                const matchesSearch = name.includes(searchTerm);
                const matchesStatus = statusFilterValue === '' || status.includes(statusFilterValue);
                
                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    });
</script>
@endsection 