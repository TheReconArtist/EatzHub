@extends('layouts.restaurant')

@section('title', 'Live Orders')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('Live Orders') }}</h1>
            
            <div class="flex space-x-2">
                <a href="{{ route('restaurant.orders') }}?live=true" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-800 transition ring-2 ring-offset-2 ring-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z" />
                    </svg>
                    {{ __('Live Orders') }}
                </a>
                <a href="{{ route('restaurant.orders') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    {{ __('All Orders') }}
                </a>
            </div>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
            <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> {{ __('Live Orders Mode') }}</h5>
            <p>{{ __('This page automatically refreshes every 30 seconds to show you the latest orders. New orders will trigger a sound notification.') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Pending Orders Column -->
            <div class="col-span-1 space-y-4">
                <div class="bg-yellow-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-yellow-800 mb-3 flex items-center">
                        <i class="fas fa-hourglass-half mr-2"></i> {{ __('Pending Orders') }}
                        <span class="ml-auto bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full text-xs font-bold">{{ $pendingOrders->count() }}</span>
                    </h2>
                </div>

                @forelse($pendingOrders as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition" id="order-{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center">
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                    #{{ $order->order_number ?? $order->id }}
                                </a>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                {{ $order->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <div class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email ?? 'N/A' }}</div>
                            </div>
                            <div class="text-sm text-gray-600 mb-3">
                                <div class="font-medium">{{ __('Items') }}: {{ $order->items->sum('quantity') }}</div>
                                <div class="font-medium">{{ __('Total') }}: ${{ number_format($order->total_amount, 2) }}</div>
                                <div>{{ ucfirst($order->delivery_type) }}</div>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button type="button" onclick="openAcceptModal({{ $order->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    {{ __('Accept') }}
                                </button>
                                <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" onclick="return confirm('{{ __('Are you sure you want to cancel this order?') }}')">
                                        {{ __('Reject') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                        <p class="text-gray-600">{{ __('No pending orders at the moment') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Processing Orders Column -->
            <div class="col-span-1 space-y-4">
                <div class="bg-blue-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-blue-800 mb-3 flex items-center">
                        <i class="fas fa-spinner fa-spin mr-2"></i> {{ __('Processing') }}
                        <span class="ml-auto bg-blue-200 text-blue-800 px-2 py-1 rounded-full text-xs font-bold">{{ $processingOrders->count() }}</span>
                    </h2>
                </div>

                @forelse($processingOrders as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition" id="order-{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center">
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                    #{{ $order->order_number ?? $order->id }}
                                </a>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                {{ $order->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <div class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email ?? 'N/A' }}</div>
                            </div>
                            <div class="text-sm text-gray-600 mb-3">
                                <div class="font-medium">{{ __('Items') }}: {{ $order->items->sum('quantity') }}</div>
                                <div class="font-medium">{{ __('Total') }}: ${{ number_format($order->total_amount, 2) }}</div>
                                <div>{{ ucfirst($order->delivery_type) }}</div>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="preparing">
                                    <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Start Preparing') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <p class="text-gray-600">{{ __('No orders being processed') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Ready/Delivery Orders Column -->
            <div class="col-span-1 space-y-4">
                <div class="bg-green-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-green-800 mb-3 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i> {{ __('Ready/Delivery') }}
                        <span class="ml-auto bg-green-200 text-green-800 px-2 py-1 rounded-full text-xs font-bold">{{ $readyOrders->count() }}</span>
                    </h2>
                </div>

                @forelse($readyOrders as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition" id="order-{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center">
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                    #{{ $order->order_number ?? $order->id }}
                                </a>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->status == 'ready_for_pickup') bg-purple-100 text-purple-800 
                                    @elseif($order->status == 'out_for_delivery') bg-orange-100 text-orange-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                {{ $order->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <div class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email ?? 'N/A' }}</div>
                            </div>
                            <div class="text-sm text-gray-600 mb-3">
                                <div class="font-medium">{{ __('Items') }}: {{ $order->items->sum('quantity') }}</div>
                                <div class="font-medium">{{ __('Total') }}: ${{ number_format($order->total_amount, 2) }}</div>
                                <div>{{ ucfirst($order->delivery_type) }}</div>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="delivered">
                                    <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        {{ __('Mark as Delivered') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-600">{{ __('No orders ready for pickup/delivery') }}</p>
                    </div>
                @endforelse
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
<script>
    // Función para reproducir sonido de notificación cuando llegan nuevos pedidos
    function playNotificationSound() {
        const audio = new Audio('/audio/notification.mp3');
        audio.play();
    }
    
    // Función para recargar la página automáticamente
    function autoRefresh() {
        setTimeout(function() {
            location.reload();
        }, 30000); // Recargar cada 30 segundos
    }
    
    // Iniciar la recarga automática cuando el documento esté listo
    document.addEventListener('DOMContentLoaded', function() {
        autoRefresh();
        
        // Animar los pedidos nuevos
        const newOrders = document.querySelectorAll('.new-order');
        newOrders.forEach(order => {
            order.classList.add('animate-pulse');
            setTimeout(function() {
                order.classList.remove('animate-pulse');
            }, 5000);
        });
        
        // Reproducir sonido si hay pedidos nuevos
        if (newOrders.length > 0) {
            playNotificationSound();
        }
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