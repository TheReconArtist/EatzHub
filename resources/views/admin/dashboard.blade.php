<x-admin-layout>
    <div style="width: 100%; padding: 24px;">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Panel</h1>
        
        <!-- Module Shortcuts -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-8">
            <a href="{{ route('admin.commissions.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs">Manage</p>
                        <p class="text-lg font-bold" style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; line-height: 1.2;">Commissions</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.restaurants.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs">Manage</p>
                        <p class="text-lg font-bold" style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; line-height: 1.2;">Restaurants</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs">Manage</p>
                        <p class="text-lg font-bold" style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; line-height: 1.2;">Orders</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs">Manage</p>
                        <p class="text-lg font-bold" style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; line-height: 1.2;">Categories</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.special-offers.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs">Manage</p>
                        <p class="text-lg font-bold" style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; line-height: 1.2;">Special Offers</p>
                    </div>
                </div>
            </a>
        </div>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs" style="word-wrap: break-word; overflow-wrap: break-word; line-height: 1.2;">Total Restaurants</p>
                        <p class="text-xl font-bold">{{ number_format($totalRestaurants) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs" style="word-wrap: break-word; overflow-wrap: break-word; line-height: 1.2;">Total Orders</p>
                        <p class="text-xl font-bold">{{ number_format($totalOrders) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs" style="word-wrap: break-word; overflow-wrap: break-word; line-height: 1.2;">Total Revenue</p>
                        <p class="text-xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div style="min-width: 0; flex: 1;">
                        <p class="text-gray-500 text-xs" style="word-wrap: break-word; overflow-wrap: break-word; line-height: 1.2;">Total Commissions</p>
                        <p class="text-xl font-bold">${{ number_format($totalCommissions, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Performance</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Avg. Order Value</p>
                            <p class="text-lg font-bold">${{ number_format($averageOrderValue, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Cancellation Rate</p>
                            <p class="text-lg font-bold">{{ $cancellationRate }}%</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Avg. Delivery Time</p>
                            <p class="text-lg font-bold">{{ (int)$averageDeliveryTime }} min</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Pending Orders</p>
                            <p class="text-lg font-bold">{{ number_format($pendingOrders) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">System Health</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Active Restaurants</span>
                        <span class="text-sm font-medium text-green-600">{{ $activeRestaurants }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Active Orders</span>
                        <span class="text-sm font-medium text-blue-600">{{ $activeOrders }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">Total Users</span>
                        <span class="text-sm font-medium text-purple-600">{{ $totalUsers }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-600">System Status</span>
                        <span class="text-sm font-medium text-green-600">✓ Online</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.restaurants.create') }}" class="block w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-plus mr-2"></i>Add Restaurant
                    </a>
                    <a href="{{ route('admin.commissions.create') }}" class="block w-full py-3 px-4 bg-green-600 hover:bg-green-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-percentage mr-2"></i>New Commission Rule
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="block w-full py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-tags mr-2"></i>New Category
                    </a>
                    <a href="{{ route('admin.special-offers.create') }}" class="block w-full py-3 px-4 bg-yellow-600 hover:bg-yellow-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-gift mr-2"></i>New Special Offer
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="block w-full py-3 px-4 bg-red-600 hover:bg-red-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-eye mr-2"></i>View Live Orders
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="block w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-center rounded-lg font-medium transition duration-200">
                        <i class="fas fa-user-plus mr-2"></i>Add New User
                    </a>
                </div>
            </div>
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="space-y-4">
                        @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-shopping-bag text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Order #{{ $order->id }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->restaurant->name ?? 'Unknown Restaurant' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-shopping-bag text-gray-300 text-4xl mb-2"></i>
                            <p>No recent orders found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Restaurants -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Performing Restaurants</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Restaurant</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Orders</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Commission</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($topRestaurants as $restaurant)
                        <tr>
                            <td class="px-4 py-2 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-utensils text-gray-500 text-xs"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                {{ number_format($restaurant->orders_count) }}
                            </td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                ${{ number_format($restaurant->orders_sum_total_amount ?? 0, 2) }}
                            </td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                ${{ number_format($restaurant->commissions_sum_platform_commission_amount ?? 0, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                No restaurants found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Monthly Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Monthly Orders</h3>
                <div class="h-64">
                    <canvas id="ordersChart"></canvas>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Monthly Revenue</h3>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- User Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">User Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Users</span>
                        <span class="text-sm font-medium text-blue-600">{{ number_format($totalUsers) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Active Users (30d)</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($activeUsers) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Daily Active Users</span>
                        <span class="text-sm font-medium text-purple-600">{{ number_format($dailyActiveUsers) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Repeat Customer Rate</span>
                        <span class="text-sm font-medium text-orange-600">{{ $repeatRate }}%</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Monthly Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">This Month Revenue</span>
                        <span class="text-sm font-medium text-green-600">${{ number_format($monthlyRevenue, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Average Order Value</span>
                        <span class="text-sm font-medium text-blue-600">${{ number_format($averageOrderValue, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Average Rating</span>
                        <span class="text-sm font-medium text-yellow-600">{{ number_format($averageRating, 1) }}/5</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Completed Orders</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($completedOrders) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">System Overview</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Restaurants</span>
                        <span class="text-sm font-medium text-indigo-600">{{ number_format($totalRestaurants) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Active Restaurants</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($activeRestaurants) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Orders</span>
                        <span class="text-sm font-medium text-blue-600">{{ number_format($totalOrders) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Revenue</span>
                        <span class="text-sm font-medium text-green-600">${{ number_format($totalRevenue, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Orders Chart
            const ordersCtx = document.getElementById('ordersChart').getContext('2d');
            const ordersChart = new Chart(ordersCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($monthlyOrdersData)) !!},
                    datasets: [{
                        label: 'Orders',
                        data: {!! json_encode(array_values($monthlyOrdersData)) !!},
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_keys($monthlyRevenueData)) !!},
                    datasets: [{
                        label: 'Revenue ($)',
                        data: {!! json_encode(array_values($monthlyRevenueData)) !!},
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-admin-layout> 