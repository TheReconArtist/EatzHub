@extends('layouts.restaurant')

@section('title', 'Live Orders Management')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('Live Orders Management') }}</h1>
            
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <i class="fas fa-circle text-green-500 mr-2 animate-pulse"></i>
                    {{ __('Live Updates') }}
                </span>
                <div class="text-sm text-gray-500">
                    {{ __('Last updated: ') }}<span id="last-update">{{ now()->format('H:i:s') }}</span>
                </div>
            </div>
        </div>

        <!-- Alert Info -->
        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
            <div class="flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                <div>
                    <h5 class="font-bold">{{ __('Live Order Management') }}</h5>
                    <p class="text-sm">{{ __('Orders require your approval before payment is processed. You can edit orders before approving them.') }}</p>
                </div>
            </div>
        </div>

        <!-- Orders Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Column 1: Awaiting Approval -->
            <div class="col-span-1 space-y-4">
                <div class="bg-orange-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-orange-800 mb-3 flex items-center">
                        <i class="fas fa-clock mr-2"></i> {{ __('Awaiting Approval') }}
                        <span class="ml-auto bg-orange-200 text-orange-800 px-2 py-1 rounded-full text-xs font-bold">{{ $awaitingApproval->count() }}</span>
                    </h2>
                </div>

                @forelse($awaitingApproval as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition order-card" data-order-id="{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-900">#{{ $order->order_number ?? $order->id }}</h3>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">
                                    {{ __('Pending') }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 mb-2">
                                <strong>{{ __('Customer:') }}</strong> {{ $order->user->name ?? 'N/A' }}<br>
                                <strong>{{ __('Type:') }}</strong> {{ ucfirst($order->delivery_type) }}<br>
                                <strong>{{ __('Total:') }}</strong> ${{ number_format($order->total_amount, 2) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ __('Created:') }} {{ $order->created_at->diffForHumans() }}
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <div class="space-y-2">
                                <!-- Edit Order Button -->
                                <button onclick="editOrder({{ $order->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                    <i class="fas fa-edit mr-1"></i> {{ __('Edit Order') }}
                                </button>
                                
                                <!-- Action Buttons -->
                                <div class="flex space-x-2">
                                    <button onclick="approveOrder({{ $order->id }})" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-check mr-1"></i> {{ __('Approve & Charge') }}
                                    </button>
                                    <button onclick="rejectOrder({{ $order->id }})" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-times mr-1"></i> {{ __('Reject') }}
                                    </button>
                                </div>
                                
                                <!-- View Details -->
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="w-full bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium py-2 px-3 rounded transition text-center block">
                                    <i class="fas fa-eye mr-1"></i> {{ __('View Details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <i class="fas fa-hourglass-half text-4xl text-orange-400 mb-3"></i>
                        <p class="text-gray-600">{{ __('No orders awaiting approval') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Column 2: Processing (Paid) -->
            <div class="col-span-1 space-y-4">
                <div class="bg-blue-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-blue-800 mb-3 flex items-center">
                        <i class="fas fa-spinner fa-spin mr-2"></i> {{ __('Processing') }}
                        <span class="ml-auto bg-blue-200 text-blue-800 px-2 py-1 rounded-full text-xs font-bold">{{ $processing->count() }}</span>
                    </h2>
                </div>

                @forelse($processing as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition order-card" data-order-id="{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-900">#{{ $order->order_number ?? $order->id }}</h3>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ __('Processing') }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 mb-2">
                                <strong>{{ __('Customer:') }}</strong> {{ $order->user->name ?? 'N/A' }}<br>
                                <strong>{{ __('Type:') }}</strong> {{ ucfirst($order->delivery_type) }}<br>
                                <strong>{{ __('Total:') }}</strong> ${{ number_format($order->total_amount, 2) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ __('Approved:') }} {{ $order->approved_at ? $order->approved_at->diffForHumans() : 'N/A' }}
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <div class="space-y-2">
                                @if($order->payment_status === 'pending')
                                    <!-- Botón para procesar pago si está pendiente -->
                                    <button onclick="processPayment({{ $order->id }})" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-credit-card mr-1"></i> {{ __('Process Payment') }}
                                    </button>
                                @else
                                    <!-- Botón para empezar a preparar si el pago ya está procesado -->
                                    <button onclick="startPreparing({{ $order->id }})" class="w-full bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-utensils mr-1"></i> {{ __('Start Preparing') }}
                                    </button>
                                @endif
                                
                                <div class="flex space-x-2">
                                    <a href="{{ route('restaurant.orders.show', $order->id) }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium py-2 px-3 rounded transition text-center">
                                        <i class="fas fa-eye mr-1"></i> {{ __('View Details') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <i class="fas fa-cogs text-4xl text-blue-400 mb-3"></i>
                        <p class="text-gray-600">{{ __('No orders being processed') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Column 3: Preparing -->
            <div class="col-span-1 space-y-4">
                <div class="bg-purple-100 p-4 rounded-lg shadow">
                    <h2 class="text-lg font-semibold text-purple-800 mb-3 flex items-center">
                        <i class="fas fa-utensils mr-2"></i> {{ __('Preparing') }}
                        <span class="ml-auto bg-purple-200 text-purple-800 px-2 py-1 rounded-full text-xs font-bold">{{ $preparing->count() }}</span>
                    </h2>
                </div>

                @forelse($preparing as $order)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition order-card" data-order-id="{{ $order->id }}">
                        <div class="p-4 border-b border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-900">#{{ $order->order_number ?? $order->id }}</h3>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ __('Preparing') }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 mb-2">
                                <strong>{{ __('Customer:') }}</strong> {{ $order->user->name ?? 'N/A' }}<br>
                                <strong>{{ __('Type:') }}</strong> {{ ucfirst($order->delivery_type) }}<br>
                                <strong>{{ __('Total:') }}</strong> ${{ number_format($order->total_amount, 2) }}
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <div class="flex space-x-2">
                                @if($order->delivery_type === 'pickup')
                                    <button onclick="markReady({{ $order->id }})" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-check mr-1"></i> {{ __('Ready for Pickup') }}
                                    </button>
                                @else
                                    <button onclick="markReady({{ $order->id }})" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                        <i class="fas fa-truck mr-1"></i> {{ __('Ready for Delivery') }}
                                    </button>
                                @endif
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium py-2 px-3 rounded transition">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <i class="fas fa-utensils text-4xl text-purple-400 mb-3"></i>
                        <p class="text-gray-600">{{ __('No orders being prepared') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal para aprobar orden -->
<div id="approveOrderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <i class="fas fa-credit-card text-green-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-2">{{ __('Approve Order & Process Payment') }}</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">{{ __('This will charge the customer and start the order. Are you sure?') }}</p>
                <textarea id="approvalNotes" class="mt-3 w-full border border-gray-300 rounded-md p-2 text-sm" rows="3" placeholder="{{ __('Approval notes (optional)') }}"></textarea>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirmApprove" class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300">
                    <i class="fas fa-credit-card mr-2"></i>{{ __('Approve & Charge Customer') }}
                </button>
                <button onclick="closeModal('approveOrderModal')" class="mt-3 px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    {{ __('Cancel') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para rechazar orden -->
<div id="rejectOrderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-times text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-2">{{ __('Reject Order') }}</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">{{ __('Please provide a reason for rejecting this order:') }}</p>
                <textarea id="rejectionReason" class="mt-3 w-full border border-gray-300 rounded-md p-2 text-sm" rows="3" placeholder="{{ __('Rejection reason') }}" required></textarea>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirmReject" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                    {{ __('Reject Order') }}
                </button>
                <button onclick="closeModal('rejectOrderModal')" class="mt-3 px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    {{ __('Cancel') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentOrderId = null;

// Funciones para gestión de órdenes
function editOrder(orderId) {
    // Redirigir a la página de edición de orden
    window.location.href = `/restaurant/live-orders/${orderId}/edit`;
}

function approveOrder(orderId) {
    currentOrderId = orderId;
    document.getElementById('approveOrderModal').classList.remove('hidden');
}

function rejectOrder(orderId) {
    currentOrderId = orderId;
    document.getElementById('rejectOrderModal').classList.remove('hidden');
}

function processPayment(orderId) {
                    if (confirm('Are you sure you want to process the payment for this order? This will charge the customer.')) {
        fetch(`/restaurant/live-orders/${orderId}/process-payment`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message);
                // Recargar la página para mostrar cambios
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Error al procesar el pago');
        });
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    currentOrderId = null;
}

// Confirmar aprobación
document.getElementById('confirmApprove').addEventListener('click', function() {
    if (!currentOrderId) return;
    
    const notes = document.getElementById('approvalNotes').value;
    
    fetch(`/restaurant/live-orders/${currentOrderId}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            approval_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            closeModal('approveOrderModal');
            // Recargar la página para mostrar cambios
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Error al aprobar la orden');
    });
});

// Confirmar rechazo
document.getElementById('confirmReject').addEventListener('click', function() {
    if (!currentOrderId) return;
    
    const reason = document.getElementById('rejectionReason').value;
    if (!reason.trim()) {
        showNotification('error', 'Por favor proporciona una razón para el rechazo');
        return;
    }
    
    fetch(`/restaurant/live-orders/${currentOrderId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            rejection_reason: reason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            closeModal('rejectOrderModal');
            // Recargar la página para mostrar cambios
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Error al rechazar la orden');
    });
});

// Funciones para cambiar estado de órdenes
function startPreparing(orderId) {
    updateOrderStatus(orderId, 'preparing');
}

function markReady(orderId) {
    const order = document.querySelector(`[data-order-id="${orderId}"]`);
    const deliveryType = order.textContent.includes('pickup') ? 'pickup' : 'delivery';
    const newStatus = deliveryType === 'pickup' ? 'ready_for_pickup' : 'out_for_delivery';
    updateOrderStatus(orderId, newStatus);
}

function updateOrderStatus(orderId, status) {
    fetch(`/restaurant/orders/${orderId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', 'Estado actualizado correctamente');
            // Recargar la página para mostrar cambios
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification('error', data.message || 'Error al actualizar el estado');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Error al actualizar el estado');
    });
}

// Función para mostrar notificaciones
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg ${
        type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' : 
        'bg-red-100 text-red-800 border border-red-200'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Remover después de 5 segundos
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Auto-refresh cada 30 segundos
setInterval(() => {
    document.getElementById('last-update').textContent = new Date().toLocaleTimeString();
    // Aquí podrías agregar lógica para actualizar solo las órdenes sin recargar toda la página
}, 30000);
</script>
@endpush 