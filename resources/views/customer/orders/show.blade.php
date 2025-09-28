<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6 px-4 sm:px-0">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Order Details') }}</h1>
                <a href="{{ route('customer.orders') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Orders') }}
                </a>
            </div>

            <!-- Order Status Alert -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Order #{{ $order->order_number }}</h2>
                        <p class="text-gray-500">{{ $order->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    <div>
                        @switch($order->status)
                            @case('pending')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                @break
                            @case('processing')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('Processing') }}</span>
                                @break
                            @case('ready')
                            @case('ready_for_pickup')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-purple-100 text-purple-800">{{ __('Ready for Pickup') }}</span>
                                @break
                            @case('out_for_delivery')
                            @case('in_delivery')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-orange-100 text-orange-800">{{ __('On the Way') }}</span>
                                @break
                            @case('delivered')
                            @case('completed')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">{{ __('Delivered') }}</span>
                                @break
                            @case('cancelled')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                @break
                            @case('refunded')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-pink-100 text-pink-800">{{ __('Refunded') }}</span>
                                @break
                            @case('refund_requested')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Refund Requested') }}</span>
                                @break
                            @case('refund_approved')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">{{ __('Refund Approved') }}</span>
                                @break
                            @case('refund_rejected')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">{{ __('Refund Rejected') }}</span>
                                @break
                            @case('refund_partial')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('Partial Refund Approved') }}</span>
                                @break
                            @default
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                        @endswitch
                    </div>
                </div>

                <!-- Order Actions -->
                <div class="mt-4">
                    @if($order->status == 'delivered' || $order->status == 'completed')
                        @if($order->canBeRefunded())
                            <a href="{{ route('customer.refunds.request.form', $order->id) }}" class="inline-flex items-center px-4 py-2 bg-pink-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg>
                                {{ __('Request Refund') }}
                            </a>
                        @elseif($order->refunded_at)
                            <span class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('Refunded') }}
                            </span>
                        @elseif($order->status == 'refund_requested')
                            <span class="inline-flex items-center px-4 py-2 bg-yellow-200 border border-transparent rounded-md font-semibold text-xs text-yellow-700 uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Refund in Process') }}
                            </span>
                        @elseif($order->status == 'refund_approved')
                            <span class="inline-flex items-center px-4 py-2 bg-green-200 border border-transparent rounded-md font-semibold text-xs text-green-700 uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('Refund Approved') }}
                            </span>
                        @elseif($order->status == 'refund_partial')
                            <span class="inline-flex items-center px-4 py-2 bg-blue-200 border border-transparent rounded-md font-semibold text-xs text-blue-700 uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('Partial Refund Approved') }}
                            </span>
                        @elseif($order->status == 'refund_rejected')
                            <span class="inline-flex items-center px-4 py-2 bg-red-200 border border-transparent rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                {{ __('Refund Rejected') }}
                            </span>
                        @endif
                    @endif

                    <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z" />
                        </svg>
                        {{ __('Print Receipt') }}
                    </button>
                </div>
            </div>

            <!-- Refund Information (if applicable) -->
            @if(in_array($order->status, ['refund_requested', 'refund_approved', 'refund_rejected', 'refund_partial', 'refunded']))
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Refund Information') }}</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Refund Status') }}:</p>
                        <p class="text-sm font-medium">
                            @if($order->status == 'refund_requested')
                                <span class="text-yellow-600">{{ __('Pending Review') }}</span>
                            @elseif($order->status == 'refund_approved')
                                <span class="text-green-600">{{ __('Approved') }}</span>
                            @elseif($order->status == 'refund_partial')
                                <span class="text-blue-600">{{ __('Partially Approved') }}</span>
                            @elseif($order->status == 'refund_rejected')
                                <span class="text-red-600">{{ __('Rejected') }}</span>
                            @elseif($order->status == 'refunded')
                                <span class="text-purple-600">{{ __('Refunded') }}</span>
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Requested Amount') }}:</p>
                        <p class="text-sm font-medium">${{ number_format($order->refund_amount, 2) }}</p>
                    </div>
                    
                    @if(in_array($order->status, ['refund_approved', 'refund_partial']))
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Approved Amount') }}:</p>
                        <p class="text-sm font-medium">${{ number_format($order->approved_refund_amount, 2) }}</p>
                    </div>
                    @endif
                    
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Request Date') }}:</p>
                        <p class="text-sm font-medium">{{ $order->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    
                    @if($order->refund_response_at)
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Response Date') }}:</p>
                        <p class="text-sm font-medium">{{ $order->refund_response_at->format('F d, Y h:i A') }}</p>
                    </div>
                    @endif
                </div>
                
                @if($order->refund_notes)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">{{ __('Your Reason') }}:</p>
                    <div class="bg-gray-50 rounded p-3 text-sm">{{ $order->refund_notes }}</div>
                </div>
                @endif
                
                @if($order->refund_admin_notes)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">{{ __('Restaurant Response') }}:</p>
                    <div class="bg-gray-50 rounded p-3 text-sm">{{ $order->refund_admin_notes }}</div>
                </div>
                @endif
                
                @if($order->refund_photos)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">{{ __('Photos') }}:</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach(json_decode($order->refund_photos) as $photo)
                            <a href="{{ Storage::url($photo) }}" target="_blank" class="block">
                                <img src="{{ Storage::url($photo) }}" alt="Refund evidence" class="w-full h-32 object-cover rounded-md hover:opacity-75 transition">
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Order Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Restaurant Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Restaurant Information') }}</h2>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Restaurant Name') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ $order->restaurant->name ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Address') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ $order->restaurant->address ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Phone') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ $order->restaurant->phone ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Delivery Information') }}</h2>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Delivery Type') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ ucfirst($order->delivery_type ?? 'Delivery') }}</span>
                        </div>
                        @if($order->delivery_type == 'delivery')
                            <div>
                                <span class="text-sm text-gray-500">{{ __('Delivery Address') }}:</span>
                                <span class="block text-sm font-medium text-gray-900">{{ $order->delivery_address ?? 'N/A' }}</span>
                            </div>
                        @endif
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Payment Method') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ ucfirst($order->payment_method ?? 'Cash') }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">{{ __('Payment Status') }}:</span>
                            <span class="block text-sm font-medium text-gray-900">{{ ucfirst($order->payment_status ?? 'Paid') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Items') }}</h2>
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
                            @forelse($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name ?? 'Unknown Product' }}</div>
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
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                        {{ __('No items found for this order') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-500">{{ __('Subtotal') }}:</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-500">{{ __('Tax') }}:</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->tax_amount, 2) }}</td>
                            </tr>
                            @if($order->delivery_fee > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-500">{{ __('Delivery Fee') }}:</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->delivery_fee, 2) }}</td>
                                </tr>
                            @endif
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-500">{{ __('Discount') }}:</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">-${{ number_format($order->discount_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-gray-900">{{ __('Total') }}:</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Timeline') }}</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-500">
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

                    @if($order->accepted_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ __('Order Accepted by Restaurant') }}</p>
                                <p class="text-sm text-gray-500">{{ $order->accepted_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($order->prepared_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ __('Order Prepared') }}</p>
                                <p class="text-sm text-gray-500">{{ $order->prepared_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($order->delivered_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-full bg-green-100 text-green-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ __('Order Delivered') }}</p>
                                <p class="text-sm text-gray-500">{{ $order->delivered_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($order->refunded_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-full bg-pink-100 text-pink-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ __('Order Refunded') }}</p>
                                <p class="text-sm text-gray-500">{{ $order->refunded_at->format('M d, Y H:i') }}</p>
                                @if($order->refund_reason)
                                    <p class="text-sm text-gray-700 mt-1">
                                        <span class="font-medium">{{ __('Reason') }}:</span> 
                                        {{ $order->refund_reason }}
                                    </p>
                                @endif
                                @if($order->refund_amount)
                                    <p class="text-sm text-gray-700">
                                        <span class="font-medium">{{ __('Amount') }}:</span> 
                                        ${{ number_format($order->refund_amount, 2) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 