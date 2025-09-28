@extends('layouts.seller')

@section('title', 'Order Details - #' . $order->order_number)

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Order Details</h1>
                        <p class="text-gray-600 mt-1">Order #{{ $order->order_number }}</p>
                    </div>
                    <a href="{{ route('seller.orders') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Orders
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Information -->
                <div class="lg:col-span-2">
                    <!-- Order Status -->
                    <div class="bg-white shadow-md rounded-lg mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Order Status</h3>
                        </div>
                        <div class="px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                            @break
                                        @case('processing')
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Processing</span>
                                            @break
                                        @case('completed')
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                            @break
                                        @case('cancelled')
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                                            @break
                                        @default
                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($order->status) }}</span>
                                    @endswitch
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white shadow-md rounded-lg mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Order Items</h3>
                        </div>
                        <div class="px-6 py-4">
                            <div class="space-y-4">
                                @foreach($order->items as $item)
                                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-gray-900">{{ $item->product->name ?? 'Product not found' }}</h4>
                                            <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                                            @if($item->customizations)
                                                <div class="mt-1">
                                                    <p class="text-xs text-gray-400">Customizations:</p>
                                                    <p class="text-xs text-gray-600">{{ $item->customizations }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-900">${{ number_format($item->price, 2) }}</p>
                                            <p class="text-xs text-gray-500">each</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Commission Information -->
                    @if($order->commission)
                        <div class="bg-white shadow-md rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Commission Details</h3>
                            </div>
                            <div class="px-6 py-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">Commission Rate</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $order->commission->commission_rate }}%</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Your Commission</p>
                                        <p class="text-lg font-semibold text-green-600">${{ number_format($order->commission->seller_commission_amount, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Platform Commission</p>
                                        <p class="text-lg font-semibold text-gray-900">${{ number_format($order->commission->platform_commission_amount, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Status</p>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $order->commission->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($order->commission->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Customer Information -->
                    <div class="bg-white shadow-md rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Customer</h3>
                        </div>
                        <div class="px-6 py-4">
                            @if($order->user)
                                <div class="space-y-3">
                                    <div>
                                        <p class="text-sm text-gray-500">Name</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->user?->name ?? 'User Deleted' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->user->email }}</p>
                                    </div>
                                    @if($order->user->phone)
                                        <div>
                                            <p class="text-sm text-gray-500">Phone</p>
                                            <p class="text-sm font-medium text-gray-900">{{ $order->user->phone }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-sm text-gray-500">Customer information not available</p>
                            @endif
                        </div>
                    </div>

                    <!-- Restaurant Information -->
                    <div class="bg-white shadow-md rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Restaurant</h3>
                        </div>
                        <div class="px-6 py-4">
                            @if($order->restaurant)
                                <div class="space-y-3">
                                    <div>
                                        <p class="text-sm text-gray-500">Name</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->restaurant->name }}</p>
                                    </div>
                                    @if($order->restaurant->address)
                                        <div>
                                            <p class="text-sm text-gray-500">Address</p>
                                            <p class="text-sm font-medium text-gray-900">{{ $order->restaurant->address }}</p>
                                        </div>
                                    @endif
                                    @if($order->restaurant->phone)
                                        <div>
                                            <p class="text-sm text-gray-500">Phone</p>
                                            <p class="text-sm font-medium text-gray-900">{{ $order->restaurant->phone }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-sm text-gray-500">Restaurant information not available</p>
                            @endif
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white shadow-md rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
                        </div>
                        <div class="px-6 py-4">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">Subtotal</span>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($order->subtotal ?? 0, 2) }}</span>
                                </div>
                                @if($order->tax_amount > 0)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-500">Tax</span>
                                        <span class="text-sm font-medium text-gray-900">${{ number_format($order->tax_amount, 2) }}</span>
                                    </div>
                                @endif
                                @if($order->delivery_fee > 0)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-500">Delivery Fee</span>
                                        <span class="text-sm font-medium text-gray-900">${{ number_format($order->delivery_fee, 2) }}</span>
                                    </div>
                                @endif
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-base font-medium text-gray-900">Total</span>
                                        <span class="text-base font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    @if($order->delivery_address)
                        <div class="bg-white shadow-md rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Delivery Address</h3>
                            </div>
                            <div class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ $order->delivery_address }}</p>
                                @if($order->delivery_notes)
                                    <div class="mt-3">
                                        <p class="text-sm text-gray-500">Notes</p>
                                        <p class="text-sm text-gray-900">{{ $order->delivery_notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection 