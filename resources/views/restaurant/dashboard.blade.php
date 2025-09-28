@extends('layouts.restaurant')

@section('title', 'Dashboard de Restaurante')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 px-4 sm:px-0">{{ __('Restaurant Dashboard') }}</h1>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 px-4 sm:px-0">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Today\'s Revenue') }}</p>
                        <p class="text-2xl font-bold">${{ number_format($todayRevenue, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Today\'s Orders') }}</p>
                        <p class="text-2xl font-bold">{{ $todayOrderCount }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Menu Items') }}</p>
                        <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Pending Orders') }}</p>
                        <p class="text-2xl font-bold">{{ $pendingOrders->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Active Orders -->
        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Active Orders') }}</h3>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Live Updates') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order ID') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Customer') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Items') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Time') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($pendingOrders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $order->order_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $order->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($order->items && $order->items->count() > 0)
                                    @foreach($order->items as $item)
                                        {{ $item->quantity }}x {{ $item->product->name ?? 'Unknown Product' }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                @else
                                    {{ __('No items') }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($order->status == 'pending')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('New Order') }}</span>
                                @elseif($order->status == 'processing')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Preparing') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->created_at->format('H:i') }} 
                                ({{ $order->created_at->diffForHumans() }})
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($order->status == 'pending')
                                    <button type="button" onclick="openAcceptModal({{ $order->id }})" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm mr-2">{{ __('Accept') }}</button>
                                    
                                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm">{{ __('Reject') }}</button>
                                    </form>
                                @elseif($order->status == 'processing')
                                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm mr-2">{{ __('Ready') }}</button>
                                    </form>
                                    
                                    <a href="{{ route('restaurant.orders') }}?id={{ $order->id }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-md text-sm">{{ __('View') }}</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No active orders') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Menu Management & Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 px-4 sm:px-0">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Popular Items') }}</h3>
                    <a href="{{ route('restaurant.menu') }}" class="text-sm text-primary font-medium hover:text-primary-dark">{{ __('Manage Menu') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Item') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Orders') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Revenue') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($topProducts as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->total_ordered }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($product->total_revenue, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No data available') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Restaurant Status') }}</h3>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">{{ __('Current Status') }}</p>
                            <p class="text-lg font-semibold {{ $restaurant->is_open ? 'text-green-500' : 'text-red-500' }}">
                                {{ $restaurant->is_open ? __('Open') : __('Closed') }}
                            </p>
                        </div>
                        <form action="{{ route('restaurant.toggle-status') }}" method="POST">
                            @csrf
                            <button type="submit" class="{{ $restaurant->is_open ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white px-4 py-2 rounded-md">
                                {{ $restaurant->is_open ? __('Close Restaurant') : __('Open Restaurant') }}
                            </button>
                        </form>
                    </div>
                    
                    <div class="mb-6">
                        <p class="text-sm font-medium text-gray-500 mb-2">{{ __('Today\'s Hours') }}</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Opening Time') }}</p>
                                <p class="text-base font-medium">{{ $restaurant->opening_time ?? '09:00 AM' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Closing Time') }}</p>
                                <p class="text-base font-medium">{{ $restaurant->closing_time ?? '10:00 PM' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-2">{{ __('Estimated Delivery Time') }}</p>
                        <div class="flex items-center">
                            <p class="text-lg font-semibold mr-3">{{ $restaurant->delivery_time ?? '25-35 min' }}</p>
                            <a href="{{ route('restaurant.settings.delivery') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded-md text-sm">{{ __('Update') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gráficos de rendimiento -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 px-4 sm:px-0 mt-6">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Weekly Orders') }}</h3>
                </div>
                <div class="p-6">
                    <canvas id="weeklyOrdersChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Weekly Revenue') }}</h3>
                </div>
                <div class="p-6">
                    <canvas id="weeklyRevenueChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para capturar empleado que acepta el pedido -->
<div id="acceptModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Aceptar Pedido</h3>
                <button onclick="closeAcceptModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="acceptOrderForm" method="POST">
                @csrf
                <input type="hidden" name="status" value="processing">
                
                <div class="mb-4">
                    <label for="accepted_by" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre del empleado que recibe el pedido
                    </label>
                    <input type="text" 
                           id="accepted_by" 
                           name="accepted_by" 
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ej: Juan Pérez">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeAcceptModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition">
                        Aceptar Pedido
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Weekly Orders Chart
        const ordersCtx = document.getElementById('weeklyOrdersChart');
        new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($weeklyOrdersLabels) !!},
                datasets: [{
                    label: '# of Orders',
                    data: {!! json_encode($weeklyOrdersData) !!},
                    backgroundColor: 'rgba(99, 102, 241, 0.5)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
        
        // Weekly Revenue Chart
        const revenueCtx = document.getElementById('weeklyRevenueChart');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($weeklyRevenueLabels) !!},
                datasets: [{
                    label: 'Revenue ($)',
                    data: {!! json_encode($weeklyRevenueData) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });
    });

    // Funciones para el modal de aceptar pedido
    let currentOrderId = null;

    function openAcceptModal(orderId) {
        currentOrderId = orderId;
        const form = document.getElementById('acceptOrderForm');
        form.action = `{{ url('/restaurant/orders') }}/${orderId}/status`;
        
        document.getElementById('acceptModal').classList.remove('hidden');
        document.getElementById('accepted_by').focus();
    }

    function closeAcceptModal() {
        document.getElementById('acceptModal').classList.add('hidden');
        document.getElementById('accepted_by').value = '';
        currentOrderId = null;
    }

    // Cerrar modal al hacer clic fuera de él
    document.getElementById('acceptModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAcceptModal();
        }
    });

    // Cerrar modal con la tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('acceptModal').classList.contains('hidden')) {
            closeAcceptModal();
        }
    });
</script>
@endsection 