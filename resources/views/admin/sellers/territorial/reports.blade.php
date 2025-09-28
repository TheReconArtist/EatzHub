<x-admin-layout>
    <div class="py-3">
        <div class="max-w-full mx-auto px-3 sm:px-4 lg:px-6">
            <!-- Header compacto -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 space-y-2 sm:space-y-0">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Territorial Reports</h1>
                    <p class="text-sm text-gray-600">Performance analytics for territorial sellers</p>
                </div>
                <a href="{{ route('admin.sellers.territorial.index') }}" class="px-3 py-1.5 bg-gray-200 rounded text-gray-700 hover:bg-gray-300 text-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
            </div>

            <!-- Resumen ejecutivo compacto -->
            <div class="bg-white shadow rounded-lg mb-4 border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">Executive Summary (Last 30 days)</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="text-xl font-bold text-blue-600">
                                ${{ number_format(collect($salesByTerritory)->sum('total_sales'), 2) }}
                            </div>
                            <div class="text-xs text-gray-600">Total Sales</div>
                        </div>
                        
                        <div class="text-center">
                            <div class="text-xl font-bold text-green-600">
                                {{ collect($salesByTerritory)->sum('restaurants_count') }}
                            </div>
                            <div class="text-xs text-gray-600">Active Restaurants</div>
                        </div>
                        
                        <div class="text-center">
                            <div class="text-xl font-bold text-purple-600">
                                {{ collect($salesByTerritory)->sum('territories_count') }}
                            </div>
                            <div class="text-xs text-gray-600">Territories</div>
                        </div>
                        
                        <div class="text-center">
                            <div class="text-xl font-bold text-orange-600">
                                {{ count($salesByTerritory) }}
                            </div>
                            <div class="text-xs text-gray-600">Territorial Sellers</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ranking de sellers -->
            <div class="bg-white shadow rounded-lg mb-4 border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">Sellers Ranking by Sales</h3>
                </div>
                <div class="p-4">
                    @if(count($salesByTerritory) > 0)
                        <!-- Vista desktop -->
                        <div class="hidden lg:block overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Seller</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Territories</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Restaurants</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sales (30d)</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Commission</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Earnings</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($salesByTerritory as $index => $data)
                                    <tr class="{{ $index < 3 ? 'bg-yellow-50' : 'hover:bg-gray-50' }}">
                                        <td class="px-3 py-2">
                                            @if($index === 0)
                                                <i class="fas fa-trophy text-yellow-500"></i>
                                            @elseif($index === 1)
                                                <i class="fas fa-medal text-gray-400"></i>
                                            @elseif($index === 2)
                                                <i class="fas fa-award text-orange-600"></i>
                                            @else
                                                <span class="text-gray-500 text-sm">{{ $index + 1 }}</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2">
                                            <div class="text-sm font-medium text-gray-900">{{ $data['seller']->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $data['seller']->email }}</div>
                                        </td>
                                        <td class="px-3 py-2 text-sm">
                                            <span class="font-medium">{{ $data['territories_count'] }}</span>
                                            @if($data['seller']->territories->count() > 0)
                                                <div class="text-xs text-gray-500">
                                                    {{ $data['seller']->territories->pluck('state')->unique()->take(2)->implode(', ') }}
                                                    @if($data['seller']->territories->pluck('state')->unique()->count() > 2)
                                                        +{{ $data['seller']->territories->pluck('state')->unique()->count() - 2 }}
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 text-sm">{{ $data['restaurants_count'] }}</td>
                                        <td class="px-3 py-2 text-sm font-medium text-green-600">${{ number_format($data['total_sales'], 2) }}</td>
                                        <td class="px-3 py-2 text-sm">{{ $data['seller']->territorial_commission_rate }}%</td>
                                        <td class="px-3 py-2 text-sm font-medium text-blue-600">
                                            ${{ number_format($data['total_sales'] * ($data['seller']->territorial_commission_rate / 100), 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Vista móvil -->
                        <div class="lg:hidden space-y-3">
                            @foreach($salesByTerritory as $index => $data)
                            <div class="border rounded-lg p-3 {{ $index < 3 ? 'bg-yellow-50 border-yellow-200' : '' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        @if($index === 0)
                                            <i class="fas fa-trophy text-yellow-500"></i>
                                        @elseif($index === 1)
                                            <i class="fas fa-medal text-gray-400"></i>
                                        @elseif($index === 2)
                                            <i class="fas fa-award text-orange-600"></i>
                                        @else
                                            <span class="text-gray-500 text-sm font-medium">{{ $index + 1 }}</span>
                                        @endif
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">{{ $data['seller']->name }}</h4>
                                            <p class="text-xs text-gray-500">{{ $data['seller']->email }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-green-600">${{ number_format($data['total_sales'], 2) }}</div>
                                        <div class="text-xs text-gray-500">30d sales</div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-3 text-xs">
                                    <div>
                                        <span class="text-gray-500">Territories:</span>
                                        <span class="font-medium">{{ $data['territories_count'] }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Restaurants:</span>
                                        <span class="font-medium">{{ $data['restaurants_count'] }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Earnings:</span>
                                        <span class="font-medium text-blue-600">
                                            ${{ number_format($data['total_sales'] * ($data['seller']->territorial_commission_rate / 100), 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500 py-6">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-chart-line text-gray-400"></i>
                            </div>
                            <h4 class="text-base font-medium mb-1">No sales data</h4>
                            <p class="text-sm">No sales found in the last 30 days for territorial sellers.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gráfico de ventas -->
            @if(count($salesByTerritory) > 0)
            <div class="bg-white shadow rounded-lg mb-4 border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">Sales Distribution by Territory</h3>
                </div>
                <div class="p-4">
                    <div class="h-80">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Cobertura territorial -->
            <div class="bg-white shadow rounded-lg border">
                <div class="px-4 py-3 border-b">
                    <h3 class="text-base font-medium text-gray-900">Territorial Coverage</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($salesByTerritory as $data)
                            @if($data['seller']->territories->count() > 0)
                            <div class="border rounded-lg p-3 bg-gray-50">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $data['seller']->name }}</h4>
                                    <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">
                                        {{ $data['territories_count'] }} territories
                                    </span>
                                </div>
                                
                                <div class="space-y-1">
                                    @foreach($data['seller']->territories->groupBy('state') as $state => $territories)
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-700">{{ $state }}</span>
                                        <div>
                                            @if($territories->where('city', null)->count() > 0)
                                                <span class="px-1.5 py-0.5 text-xs rounded bg-green-100 text-green-800">Full state</span>
                                            @else
                                                <span class="px-1.5 py-0.5 text-xs rounded bg-blue-100 text-blue-800">
                                                    {{ $territories->count() }} cities
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <div class="mt-2 pt-2 border-t border-gray-200">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-gray-600">Sales (30d):</span>
                                        <span class="font-medium text-green-600">${{ number_format($data['total_sales'], 2) }}</span>
                                    </div>
                                    <div class="flex justify-between text-xs">
                                        <span class="text-gray-600">Restaurants:</span>
                                        <span class="font-medium">{{ $data['restaurants_count'] }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if(count($salesByTerritory) > 0)
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesData = @json($salesByTerritory);
        
        const labels = salesData.map(item => item.seller.name);
        const data = salesData.map(item => item.total_sales);
        const colors = [
            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', 
            '#06B6D4', '#84CC16', '#F97316', '#EC4899', '#6B7280'
        ];
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors.slice(0, data.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: $${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush
    @endif
</x-admin-layout> 