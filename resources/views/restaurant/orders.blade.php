@extends('layouts.restaurant')

@section('title', 'Orders Management')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Orders Management</h1>
            <p class="text-gray-600">Manage and track all your restaurant orders</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('restaurant.live-orders.index') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                <i class="fas fa-bolt mr-2"></i>Live Orders
                @if(isset($pendingCount) && $pendingCount > 0)
                    <span class="ml-2 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-bold">{{ $pendingCount }}</span>
                @endif
            </a>
            <button onclick="refreshOrders()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                <i class="fas fa-sync-alt mr-2" id="refresh-icon"></i>Refresh
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Orders</h3>
        
        <form action="{{ route('restaurant.orders') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>Preparing</option>
                    <option value="ready_for_pickup" {{ request('status') == 'ready_for_pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                    <option value="out_for_delivery" {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-clock text-yellow-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $orders->where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-utensils text-blue-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Preparing</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $orders->whereIn('status', ['processing', 'preparing'])->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Today's Orders</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $orders->where('created_at', '>=', today())->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-dollar-sign text-purple-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Today's Revenue</p>
                    <p class="text-lg font-semibold text-gray-900">${{ number_format($orders->where('created_at', '>=', today())->where('status', 'delivered')->sum('total_amount'), 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="hidden lg:block bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Order History</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Time</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <a href="{{ route('restaurant.orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-900">
                                    #{{ $order->order_number ?? $order->id }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $order->user->name ?? 'Guest' }}
                                <div class="text-xs text-gray-400">{{ ($order->user && $order->user->email) ? $order->user->email : '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($order->items && $order->items->count() > 0)
                                    <div class="space-y-1">
                                        @foreach($order->items->take(3) as $item)
                                            <div>{{ $item->quantity }}x {{ $item->product->name ?? 'Unknown Product' }}</div>
                                        @endforeach
                                        @if($order->items->count() > 3)
                                            <div class="text-xs text-gray-400">+{{ $order->items->count() - 3 }} more items</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">No items</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <span class="font-medium">${{ number_format($order->total_amount ?? $order->subtotal, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800 
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800 
                                    @elseif($order->status == 'preparing') bg-indigo-100 text-indigo-800 
                                    @elseif($order->status == 'ready_for_pickup') bg-purple-100 text-purple-800 
                                    @elseif($order->status == 'out_for_delivery') bg-orange-100 text-orange-800 
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-800 
                                    @elseif($order->status == 'cancelled') bg-red-100 text-red-800 
                                    @elseif($order->status == 'refunded') bg-pink-100 text-pink-800 
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $order->created_at->format('M d, Y H:i') }}
                                <div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('restaurant.orders.show', $order->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 text-xs px-2 py-1 rounded hover:bg-blue-50">
                                        View
                                    </a>
                                    
                                    @if($order->status == 'pending')
                                        <button type="button" onclick="openAcceptModal({{ $order->id }})" 
                                                class="text-yellow-600 hover:text-yellow-900 text-xs px-2 py-1 rounded hover:bg-yellow-50">
                                            Accept
                                        </button>
                                    @elseif($order->status == 'processing')
                                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="preparing">
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-xs px-2 py-1 rounded hover:bg-indigo-50">
                                                Start Preparing
                                            </button>
                                        </form>
                                    @elseif($order->status == 'preparing')
                                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @if($order->delivery_type == 'pickup')
                                                <input type="hidden" name="status" value="ready_for_pickup">
                                                <button type="submit" class="text-purple-600 hover:text-purple-900 text-xs px-2 py-1 rounded hover:bg-purple-50">
                                                    Ready for Pickup
                                                </button>
                                            @else
                                                <input type="hidden" name="status" value="out_for_delivery">
                                                <button type="submit" class="text-orange-600 hover:text-orange-900 text-xs px-2 py-1 rounded hover:bg-orange-50">
                                                    Send to Delivery
                                                </button>
                                            @endif
                                        </form>
                                    @elseif($order->status == 'ready_for_pickup' || $order->status == 'out_for_delivery')
                                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="delivered">
                                            <button type="submit" class="text-green-600 hover:text-green-900 text-xs px-2 py-1 rounded hover:bg-green-50">
                                                Mark as Delivered
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-shopping-bag text-4xl text-gray-300 mb-4"></i>
                                <p class="text-lg font-medium">No orders found</p>
                                <p class="text-sm">Orders will appear here when customers place them</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="lg:hidden space-y-4">
        @forelse($orders as $order)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center justify-between mb-2">
                    <a href="{{ route('restaurant.orders.show', $order->id) }}" 
                       class="text-blue-600 hover:text-blue-900 font-semibold">
                        #{{ $order->order_number ?? $order->id }}
                    </a>
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800 
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800 
                        @elseif($order->status == 'preparing') bg-indigo-100 text-indigo-800 
                        @elseif($order->status == 'ready_for_pickup') bg-purple-100 text-purple-800 
                        @elseif($order->status == 'out_for_delivery') bg-orange-100 text-orange-800 
                        @elseif($order->status == 'delivered') bg-green-100 text-green-800 
                        @elseif($order->status == 'cancelled') bg-red-100 text-red-800 
                        @elseif($order->status == 'refunded') bg-pink-100 text-pink-800 
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>
                <div class="text-sm text-gray-500">
                    {{ $order->created_at->format('M d, Y H:i') }} • {{ $order->created_at->diffForHumans() }}
                </div>
            </div>
            
            <div class="p-4">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <div class="text-xs text-gray-500 uppercase font-medium">Customer</div>
                        <div class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                        @if($order->user && $order->user->email)
                            <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                        @endif
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase font-medium">Total</div>
                        <div class="text-sm font-medium text-gray-900">${{ number_format($order->total_amount ?? $order->subtotal, 2) }}</div>
                        <div class="text-xs text-gray-500">{{ $order->items->count() }} items</div>
                    </div>
                </div>
                
                @if($order->items && $order->items->count() > 0)
                <div class="mb-4">
                    <div class="text-xs text-gray-500 uppercase font-medium mb-2">Items</div>
                    <div class="space-y-1">
                        @foreach($order->items->take(3) as $item)
                            <div class="text-sm text-gray-600">{{ $item->quantity }}x {{ $item->product->name ?? 'Unknown Product' }}</div>
                        @endforeach
                        @if($order->items->count() > 3)
                            <div class="text-xs text-gray-400">+{{ $order->items->count() - 3 }} more items</div>
                        @endif
                    </div>
                </div>
                @endif
                
                <div class="flex justify-end space-x-2">
                    <a href="{{ route('restaurant.orders.show', $order->id) }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm transition-colors">
                        View Details
                    </a>
                    
                    @if($order->status == 'pending')
                        <button type="button" onclick="openAcceptModal({{ $order->id }})" 
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition-colors">
                            Accept
                        </button>
                    @elseif($order->status == 'processing')
                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="preparing">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                Start Preparing
                            </button>
                        </form>
                    @elseif($order->status == 'preparing')
                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                            @csrf
                            @if($order->delivery_type == 'pickup')
                                <input type="hidden" name="status" value="ready_for_pickup">
                                <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                    Ready for Pickup
                                </button>
                            @else
                                <input type="hidden" name="status" value="out_for_delivery">
                                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                    Send to Delivery
                                </button>
                            @endif
                        </form>
                    @elseif($order->status == 'ready_for_pickup' || $order->status == 'out_for_delivery')
                        <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                Mark as Delivered
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-shopping-bag text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No orders found</h3>
            <p class="text-gray-600">Orders will appear here when customers place them</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="mt-8">
        {{ $orders->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Modal para capturar empleado que acepta el pedido -->
<div id="acceptModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Accept Order</h3>
            
            <form id="acceptForm" method="POST">
                @csrf
                <input type="hidden" name="status" value="processing">
                
                <div class="mb-4">
                    <label for="accepted_by" class="block text-sm font-medium text-gray-700 mb-2">Accepted by (Employee Name)</label>
                    <input type="text" id="accepted_by" name="accepted_by" required 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter employee name">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAcceptModal()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition-colors">
                        Accept Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAcceptModal(orderId) {
    const modal = document.getElementById('acceptModal');
    const form = document.getElementById('acceptForm');
    form.action = `/restaurant/orders/${orderId}/update-status`;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAcceptModal() {
    const modal = document.getElementById('acceptModal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
    document.getElementById('acceptForm').reset();
}

function refreshOrders() {
    const refreshIcon = document.getElementById('refresh-icon');
    refreshIcon.classList.add('fa-spin');
    
    setTimeout(() => {
        location.reload();
    }, 500);
}

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    const modal = document.getElementById('acceptModal');
    if (e.target === modal) {
        closeAcceptModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAcceptModal();
    }
});
</script>
@endsection 