@extends('layouts.restaurant')

@section('title', 'Order Details')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-2">
                <a href="{{ route('restaurant.orders') }}" class="text-indigo-600 hover:text-indigo-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Order') }} #{{ $order->order_number ?? $order->id }}</h1>
            </div>
            
            <div class="flex space-x-2">
                @if($order->status == 'pending')
                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="processing">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">{{ __('Accept Order') }}</button>
                    </form>
                    
                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" onclick="return confirm('{{ __('Are you sure you want to cancel this order?') }}')">{{ __('Reject Order') }}</button>
                    </form>
                @elseif($order->status == 'processing')
                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="preparing">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">{{ __('Start Preparing') }}</button>
                    </form>
                @elseif($order->status == 'preparing')
                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                        @csrf
                        @if($order->delivery_type == 'pickup')
                            <input type="hidden" name="status" value="ready_for_pickup">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">{{ __('Ready for Pickup') }}</button>
                        @else
                            <input type="hidden" name="status" value="out_for_delivery">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">{{ __('Send to Delivery') }}</button>
                        @endif
                    </form>
                @elseif($order->status == 'ready_for_pickup' || $order->status == 'out_for_delivery')
                    <form action="{{ route('restaurant.orders.update-status', $order->id) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">{{ __('Mark as Delivered') }}</button>
                    </form>
                @endif
                
                @if($order->status == 'delivered' && $order->canBeRefunded())
                    <a href="{{ route('refunds.form', $order->id) }}" class="inline-flex items-center px-4 py-2 bg-pink-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                        </svg>
                        {{ __('Process Refund') }}
                    </a>
                @endif
                
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    {{ __('Print') }}
                </button>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Information') }}</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Order ID') }}:</span>
                                <span class="text-sm font-medium text-gray-900">#{{ $order->order_number ?? $order->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Order Date') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $order->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Status') }}:</span>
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
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Payment Method') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ ucfirst($order->payment_method) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Delivery Type') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ ucfirst($order->delivery_type) }}</span>
                            </div>
                            @if($order->accepted_by)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('Accepted by') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->accepted_by }}</span>
                                </div>
                            @endif
                            @if($order->accepted_at)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('Accepted at') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->accepted_at->format('M d, Y H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Customer Information') }}</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Name') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Email') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $order->user->email ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-500">{{ __('Phone') }}:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $order->phone ?? $order->user->phone ?? 'N/A' }}</span>
                            </div>
                            @if($order->delivery_type == 'delivery')
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('Address') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->address ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('City') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->city ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('State') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->state ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">{{ __('Zip Code') }}:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $order->zip_code ?? 'N/A' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Items') }}</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Product') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Price') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if($order->items && $order->items->count() > 0)
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $item->product->name ?? 'Unknown Product' }}
                                            @if($item->options && count($item->options) > 0)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    @foreach($item->options as $option => $value)
                                                        <div>{{ ucfirst($option) }}: {{ is_array($value) ? implode(', ', $value) : $value }}</div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if($item->special_instructions)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <span class="font-semibold">{{ __('Special Instructions') }}:</span> {{ $item->special_instructions }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            ${{ number_format($item->price, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            ${{ number_format($item->price * $item->quantity, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No items found for this order') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Summary') }}</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">{{ __('Subtotal') }}:</span>
                        <span class="text-sm font-medium text-gray-900">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">{{ __('Discount') }}:</span>
                            <span class="text-sm font-medium text-red-600">-${{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    @if($order->coupon_code)
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">{{ __('Coupon Code') }}:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $order->coupon_code }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">{{ __('Tax') }}:</span>
                        <span class="text-sm font-medium text-gray-900">${{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">{{ __('Delivery Fee') }}:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($order->delivery_fee, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t border-gray-200">
                        <span class="text-base font-bold text-gray-900">{{ __('Total') }}:</span>
                        <span class="text-base font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($order->notes)
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mt-6">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Notes') }}</h2>
                    <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mt-6">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Timeline') }}</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-8 w-8 rounded-full bg-indigo-100 text-indigo-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">{{ __('Order Placed') }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($order->status_history && count($order->status_history) > 0)
                        @foreach($order->status_history as $history)
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center h-8 w-8 rounded-full bg-indigo-100 text-indigo-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ __('Status Changed to') }} {{ ucfirst($history['status']) }}</p>
                                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($history['timestamp'])->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 