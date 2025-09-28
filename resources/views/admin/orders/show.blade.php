<x-admin-layout>
    <div class="w-full">
        <div class="w-full px-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Order Details') }} #{{ $order->order_number ?? $order->id }}</h1>
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Orders') }}
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Order Information -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Order Information') }}</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Order ID') }}</p>
                                    <p class="font-semibold">#{{ $order->order_number ?? $order->id }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Date') }}</p>
                                    <p class="font-semibold">{{ $order->created_at->format('Y-m-d H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Status') }}</p>
                                    <div class="mt-1">
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                                @break
                                            @case('processing')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('Processing') }}</span>
                                                @break
                                            @case('completed')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Completed') }}</span>
                                                @break
                                            @case('cancelled')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                                @break
                                            @default
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                        @endswitch
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Payment Method') }}</p>
                                    <p class="font-semibold">{{ $order->payment_method ?? __('Cash on Delivery') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Payment Status') }}</p>
                                    <p class="font-semibold">{{ $order->payment_status ?? __('Pending') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Customer Information -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Customer Information') }}</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Name') }}</p>
                                    <p class="font-semibold">{{ $order->user->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Email') }}</p>
                                    <p class="font-semibold">{{ $order->user->email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Phone') }}</p>
                                    <p class="font-semibold">{{ $order->user->phone ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Delivery Address') }}</p>
                                    <p class="font-semibold">{{ $order->delivery_address ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Restaurant Information -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Restaurant Information') }}</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Name') }}</p>
                                    <p class="font-semibold">{{ $order->restaurant->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Address') }}</p>
                                    <p class="font-semibold">{{ $order->restaurant->address ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Phone') }}</p>
                                    <p class="font-semibold">{{ $order->restaurant->phone ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('Email') }}</p>
                                    <p class="font-semibold">{{ $order->restaurant->email ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h2 class="text-lg font-bold text-gray-900">{{ __('Order Items') }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Item') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Price') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($order->items ?? [] as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $item->product->name ?? $item->product_name ?? 'Unknown Product' }}</div>
                                            <div class="text-sm text-gray-500">{{ $item->product->description ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No items found') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">{{ __('Subtotal') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($order->subtotal ?? ($order->total_amount - ($order->tax ?? 0) - ($order->delivery_fee ?? 0)), 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">{{ __('Tax') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($order->tax ?? 0, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">{{ __('Delivery Fee') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($order->delivery_fee ?? 0, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-base font-bold text-gray-900 text-right">{{ __('Total') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-base font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Order Actions -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h2 class="text-lg font-bold text-gray-900">{{ __('Order Actions') }}</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-md font-semibold text-gray-700 mb-3">{{ __('Update Order Status') }}</h3>
                            <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST">
                                @csrf
                                <div class="flex space-x-4">
                                    <select name="status" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>{{ __('Processing') }}</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                                    </select>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                        {{ __('Update Status') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div>
                            <h3 class="text-md font-semibold text-gray-700 mb-3">{{ __('Other Actions') }}</h3>
                            <div class="flex items-center space-x-4">
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this order?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                                        {{ __('Delete Order') }}
                                    </button>
                                </form>
                                <button onclick="window.print()" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">
                                    <i class="fas fa-print mr-1"></i> {{ __('Print Order') }}
                                </button>
                                
                                @if($order->status == 'delivered' || $order->status == 'completed')
                                    @if($order->canBeRefunded())
                                        <a href="{{ route('refunds.form', $order->id) }}" class="px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700 transition">
                                            <i class="fas fa-undo mr-1"></i> {{ __('Process Refund') }}
                                        </a>
                                    @elseif($order->refunded_at)
                                        <span class="px-4 py-2 bg-gray-200 text-gray-600 rounded-md">
                                            <i class="fas fa-check-circle mr-1"></i> {{ __('Refunded') }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 