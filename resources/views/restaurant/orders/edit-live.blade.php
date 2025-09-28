@extends('layouts.restaurant')

@section('title', 'Edit Order')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Edit Order') }} #{{ $order->order_number ?? $order->id }}</h1>
                <p class="text-gray-600">{{ __('Make changes before approving the order and processing payment') }}</p>
            </div>
            
            <div class="flex space-x-3">
                <a href="{{ route('restaurant.live-orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-800 transition">
                    <i class="fas fa-arrow-left mr-2"></i> {{ __('Back to Live Orders') }}
                </a>
            </div>
        </div>

        <!-- Alert Info -->
        <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <div>
                    <h5 class="font-bold">{{ __('Order Pending Approval') }}</h5>
                    <p class="text-sm">{{ __('This order has not been charged yet. You can edit items, quantities, and notes before approving and processing payment.') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Order Items') }}</h3>
                        <button type="button" onclick="addNewItem()" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-plus mr-1"></i> {{ __('Add Item') }}
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="order-items-container">
                            @foreach($order->items as $index => $item)
                                <div class="order-item-row border border-gray-200 rounded-lg p-4 mb-4" data-index="{{ $index }}">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-md font-medium text-gray-900">{{ __('Item') }} #{{ $index + 1 }}</h4>
                                        @if($index > 0)
                                            <button type="button" onclick="removeItem({{ $index }})" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">{{ __('Product') }}</label>
                                            <select name="items[{{ $index }}][product_id]" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm product-select" data-index="{{ $index }}" required>
                                                <option value="">{{ __('Select a product') }}</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">{{ __('Quantity') }}</label>
                                            <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm quantity-input" data-index="{{ $index }}" required>
                                        </div>
                                        
                                        <div class="flex items-end">
                                            <div class="w-full">
                                                <label class="block text-sm font-medium text-gray-700">{{ __('Subtotal') }}</label>
                                                <div class="mt-1 text-lg font-semibold text-gray-900 item-subtotal" data-index="{{ $index }}">
                                                    ${{ number_format($item->total_price, 2) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700">{{ __('Special Instructions') }}</label>
                                        <input type="text" name="items[{{ $index }}][special_instructions]" value="{{ $item->special_instructions }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="{{ __('Optional special instructions') }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Order Summary -->
                        <div class="border-t pt-4 mt-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">{{ __('Order Summary') }}</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ __('Subtotal') }}</span>
                                    <span class="font-medium" id="summary-subtotal">${{ number_format($order->subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ __('Tax') }}</span>
                                    <span class="font-medium" id="summary-tax">${{ number_format($order->tax_amount, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ __('Platform Fee') }}</span>
                                    <span class="font-medium" id="summary-platform-fee">${{ number_format($order->platform_fee, 2) }}</span>
                                </div>
                                @if($order->delivery_type === 'delivery')
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ __('Delivery Fee') }}</span>
                                    <span class="font-medium" id="summary-delivery-fee">${{ number_format($order->delivery_fee, 2) }}</span>
                                </div>
                                @endif
                                <div class="border-t pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-base font-medium text-gray-900">{{ __('Total') }}</span>
                                        <span class="text-lg font-bold text-gray-900" id="summary-total">${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Actions') }}</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex space-x-4">
                            <button onclick="saveChanges()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition">
                                <i class="fas fa-save mr-2"></i>{{ __('Save Changes') }}
                            </button>
                            <button onclick="approveOrder()" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-4 rounded-lg transition">
                                <i class="fas fa-credit-card mr-2"></i>{{ __('Approve & Charge') }}
                            </button>
                            <button onclick="rejectOrder()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-4 rounded-lg transition">
                                <i class="fas fa-times mr-2"></i>{{ __('Reject Order') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Order Info -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Order Info') }}</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="text-gray-600">{{ __('Order Number:') }}</span>
                                <span class="font-medium text-gray-900">{{ $order->order_number ?? $order->id }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">{{ __('Status:') }}</span>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">
                                    {{ __('Awaiting Approval') }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-600">{{ __('Created:') }}</span>
                                <span class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">{{ __('Customer:') }}</span>
                                <span class="font-medium text-gray-900">{{ $order->user->name ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">{{ __('Email:') }}</span>
                                <span class="font-medium text-gray-900">{{ $order->user->email ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">{{ __('Type:') }}</span>
                                <span class="font-medium text-gray-900">{{ ucfirst($order->delivery_type) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Notes -->
                @if($order->notes)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Customer Notes') }}</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700">{{ $order->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Delivery Address -->
                @if($order->delivery_type === 'delivery' && $order->delivery_address)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Delivery Address') }}</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700">{{ $order->delivery_address }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <div class="flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span class="text-gray-700">{{ __('Processing...') }}</span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const orderId = {{ $order->id }};
let itemIndex = {{ count($order->items) }};

// Template para nuevos items
const itemTemplate = `
<div class="order-item-row border border-gray-200 rounded-lg p-4 mb-4" data-index="${itemIndex}">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-md font-medium text-gray-900">{{ __('Item') }} #${itemIndex + 1}</h4>
                <button type="button" onclick="removeItem(${itemIndex})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">{{ __('Product') }}</label>
                    <select name="items[${itemIndex}][product_id]" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm product-select" data-index="${itemIndex}" required>
                        <option value="">{{ __('Select a product') }}</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - ${{ number_format($product->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Quantity') }}</label>
                    <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm quantity-input" data-index="${itemIndex}" required>
                </div>
                
                <div class="flex items-end">
                    <div class="w-full">
                        <label class="block text-sm font-medium text-gray-700">{{ __('Subtotal') }}</label>
                        <div class="mt-1 text-lg font-semibold text-gray-900 item-subtotal" data-index="${itemIndex}">
                            $0.00
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700">{{ __('Special Instructions') }}</label>
                <input type="text" name="items[${itemIndex}][special_instructions]" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="{{ __('Optional special instructions') }}">
            </div>
        </div>
`;

// Agregar nuevo item
function addNewItem() {
    const container = document.getElementById('order-items-container');
    const newItem = document.createElement('div');
    newItem.innerHTML = itemTemplate;
    container.appendChild(newItem.firstElementChild);
    
    // Configurar event listeners para el nuevo item
    setupItemEventListeners(itemIndex);
    itemIndex++;
    
    updateOrderSummary();
}

// Remover item
function removeItem(index) {
    const item = document.querySelector(`[data-index="${index}"]`);
    if (item) {
        item.remove();
        updateOrderSummary();
    }
}

// Configurar event listeners para items
function setupItemEventListeners(index) {
    const productSelect = document.querySelector(`[data-index="${index}"] .product-select`);
    const quantityInput = document.querySelector(`[data-index="${index}"] .quantity-input`);
    
    if (productSelect) {
        productSelect.addEventListener('change', () => updateItemSubtotal(index));
    }
    
    if (quantityInput) {
        quantityInput.addEventListener('input', () => updateItemSubtotal(index));
    }
}

// Actualizar subtotal de un item
function updateItemSubtotal(index) {
    const productSelect = document.querySelector(`[data-index="${index}"] .product-select`);
    const quantityInput = document.querySelector(`[data-index="${index}"] .quantity-input`);
    const subtotalElement = document.querySelector(`[data-index="${index}"] .item-subtotal`);
    
    if (productSelect && quantityInput && subtotalElement) {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price || 0);
        const quantity = parseInt(quantityInput.value || 0);
        const subtotal = price * quantity;
        
        subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
        updateOrderSummary();
    }
}

// Actualizar resumen de la orden
function updateOrderSummary() {
    let subtotal = 0;
    
    document.querySelectorAll('.order-item-row').forEach(row => {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');
        
        if (productSelect && quantityInput && productSelect.value && quantityInput.value) {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = parseFloat(selectedOption.dataset.price || 0);
            const quantity = parseInt(quantityInput.value || 0);
            subtotal += price * quantity;
        }
    });
    
    // Calcular impuestos y tarifas (usando los mismos porcentajes que el backend)
    const taxRate = 0.08; // 8%
    const platformFeeRate = 0.03; // 3%
    const deliveryFee = {{ $order->delivery_type === 'delivery' ? '5.00' : '0.00' }};
    
    const taxAmount = subtotal * taxRate;
    const platformFee = subtotal * platformFeeRate;
    const total = subtotal + taxAmount + platformFee + parseFloat(deliveryFee);
    
    // Actualizar elementos del DOM
    document.getElementById('summary-subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('summary-tax').textContent = `$${taxAmount.toFixed(2)}`;
    document.getElementById('summary-platform-fee').textContent = `$${platformFee.toFixed(2)}`;
    document.getElementById('summary-total').textContent = `$${total.toFixed(2)}`;
}

// Recopilar datos del formulario
function collectFormData() {
    const items = [];
    
    document.querySelectorAll('.order-item-row').forEach(row => {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');
        const instructionsInput = row.querySelector('input[name*="special_instructions"]');
        
        if (productSelect.value && quantityInput.value) {
            items.push({
                product_id: productSelect.value,
                quantity: parseInt(quantityInput.value),
                special_instructions: instructionsInput.value || null
            });
        }
    });
    
    return {
        items: items,
        delivery_address: document.getElementById('delivery_address')?.value || null,
        notes: document.getElementById('order_notes')?.value || null
    };
}

// Función para guardar cambios
function saveChanges() {
    const formData = collectFormData();
    
    if (formData.items.length === 0) {
        showNotification('error', 'Debe haber al menos un item en la orden');
        return;
    }
    
    showLoading(true);
    
    fetch(`/restaurant/live-orders/${orderId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        showLoading(false);
        if (data.success) {
            showNotification('success', data.message);
            updateOrderSummary(); // Actualizar con los nuevos datos
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        showLoading(false);
        console.error('Error:', error);
        showNotification('error', 'Error al guardar los cambios');
    });
}

// Función para aprobar orden
function approveOrder() {
    if (confirm('¿Estás seguro de que quieres aprobar esta orden? Se procesará el pago inmediatamente.')) {
        showLoading(true);
        
        fetch(`/restaurant/live-orders/${orderId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                approval_notes: 'Orden aprobada desde edición'
            })
        })
        .then(response => response.json())
        .then(data => {
            showLoading(false);
            if (data.success) {
                showNotification('success', data.message);
                setTimeout(() => {
                    window.location.href = '/restaurant/live-orders';
                }, 2000);
            } else {
                showNotification('error', data.message);
            }
        })
        .catch(error => {
            showLoading(false);
            console.error('Error:', error);
            showNotification('error', 'Error al aprobar la orden');
        });
    }
}

// Función para rechazar orden
function rejectOrder() {
    const reason = prompt('Por favor proporciona una razón para rechazar esta orden:');
    if (reason && reason.trim()) {
        showLoading(true);
        
        fetch(`/restaurant/live-orders/${orderId}/reject`, {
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
            showLoading(false);
            if (data.success) {
                showNotification('success', data.message);
                setTimeout(() => {
                    window.location.href = '/restaurant/live-orders';
                }, 2000);
            } else {
                showNotification('error', data.message);
            }
        })
        .catch(error => {
            showLoading(false);
            console.error('Error:', error);
            showNotification('error', 'Error al rechazar la orden');
        });
    }
}

// Función para mostrar/ocultar loading
function showLoading(show) {
    const overlay = document.getElementById('loading-overlay');
    if (show) {
        overlay.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
    }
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
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Remover después de 5 segundos
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    // Configurar event listeners para items existentes
    document.querySelectorAll('.order-item-row').forEach((row, index) => {
        setupItemEventListeners(index);
    });
    
    // Actualizar resumen inicial
    updateOrderSummary();
});
</script>
@endpush 