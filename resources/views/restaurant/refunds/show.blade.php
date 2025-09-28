@extends('layouts.restaurant')

@section('title', __('Refund Request'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-800">{{ __('Refund Request') }}</h1>
                    
                    <a href="{{ route('restaurant.refunds.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                        <i class="fas fa-arrow-left mr-2"></i> {{ __('Back to Requests') }}
                    </a>
                </div>
                
                <!-- Información del pedido -->
                <div class="mb-6 bg-gray-50 p-4 rounded-md">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('Order') }}</h3>
                            <p class="mt-1 text-lg font-semibold">#{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('Customer') }}</h3>
                            <p class="mt-1">{{ $order->user?->name ?? 'User Deleted' }}</p>
                            <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('Request Date') }}</h3>
                            <p class="mt-1">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Estado actual -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-700 mb-2">{{ __('Current Status') }}</h3>
                    <div class="rounded-md bg-gray-50 p-4">
                        @if($order->status == 'refund_requested')
                            <div class="flex items-center">
                                <span class="flex-shrink-0 h-4 w-4 rounded-full bg-yellow-500"></span>
                                <span class="ml-2 text-sm font-medium text-yellow-800">{{ __('Request Pending Review') }}</span>
                            </div>
                        @elseif($order->status == 'refund_approved')
                            <div class="flex items-center">
                                <span class="flex-shrink-0 h-4 w-4 rounded-full bg-green-500"></span>
                                <span class="ml-2 text-sm font-medium text-green-800">{{ __('Refund Approved') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Approved by') }}: {{ $order->refundRespondedBy->name ?? 'N/A' }} {{ __('on') }} {{ $order->refund_response_at ? $order->refund_response_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        @elseif($order->status == 'refund_partial')
                            <div class="flex items-center">
                                <span class="flex-shrink-0 h-4 w-4 rounded-full bg-blue-500"></span>
                                <span class="ml-2 text-sm font-medium text-blue-800">{{ __('Partial Refund Approved') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Approved Amount') }}: ${{ number_format($order->approved_refund_amount, 2) }} {{ __('of') }} ${{ number_format($order->refund_amount, 2) }} {{ __('requested') }}<br>
                                {{ __('Approved by') }}: {{ $order->refundRespondedBy->name ?? 'N/A' }} {{ __('on') }} {{ $order->refund_response_at ? $order->refund_response_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        @elseif($order->status == 'refund_rejected')
                            <div class="flex items-center">
                                <span class="flex-shrink-0 h-4 w-4 rounded-full bg-red-500"></span>
                                <span class="ml-2 text-sm font-medium text-red-800">{{ __('Refund Rejected') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Rejected by') }}: {{ $order->refundRespondedBy->name ?? 'N/A' }} {{ __('on') }} {{ $order->refund_response_at ? $order->refund_response_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        @elseif($order->status == 'refunded')
                            <div class="flex items-center">
                                <span class="flex-shrink-0 h-4 w-4 rounded-full bg-purple-500"></span>
                                <span class="ml-2 text-sm font-medium text-purple-800">{{ __('Refund Processed') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Refunded by') }}: {{ $order->refundedBy->name ?? 'N/A' }} {{ __('on') }} {{ $order->refunded_at ? $order->refunded_at->format('d/m/Y H:i') : 'N/A' }}
                            </p>
                        @endif
                    </div>
                </div>
                
                <!-- Detalle de la solicitud -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-700 mb-2">{{ __('Request Details') }}</h3>
                    
                    <div class="bg-gray-50 p-4 rounded-md mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">{{ __('Reason for Refund') }}</h4>
                                <p class="mt-1">
                                    @switch($order->refund_reason)
                                        @case('food_quality')
                                            {{ __('Food Quality Issues') }}
                                            @break
                                        @case('delivery_issues')
                                            {{ __('Delivery Issues') }}
                                            @break
                                        @case('incorrect_order')
                                            {{ __('Incorrect Order') }}
                                            @break
                                        @case('missing_items')
                                            {{ __('Missing Items') }}
                                            @break
                                        @case('order_too_late')
                                            {{ __('Order Arrived Too Late') }}
                                            @break
                                        @case('other')
                                            {{ __('Other') }}
                                            @break
                                        @default
                                            {{ $order->refund_reason }}
                                    @endswitch
                                </p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">{{ __('Requested Amount') }}</h4>
                                <p class="mt-1 text-lg font-bold">${{ number_format($order->refund_amount, 2) }}</p>
                                <p class="text-xs text-gray-500">{{ __('Order Total') }}: ${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-500">{{ __('Details Provided by Customer') }}</h4>
                            <div class="mt-1 bg-white p-3 rounded border border-gray-200">
                                <p>{{ $order->refund_notes }}</p>
                            </div>
                        </div>
                        
                        @if($order->refund_photos)
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 mb-2">{{ __('Attached Photos') }}</h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                    @foreach(json_decode($order->refund_photos) as $photo)
                                        <a href="{{ Storage::url($photo) }}" target="_blank" class="block">
                                            <img src="{{ Storage::url($photo) }}" alt="Foto de soporte" class="w-full h-32 object-cover rounded-md hover:opacity-75 transition">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Elementos del pedido -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-700 mb-2">{{ __('Order Items') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Item') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Price') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name ?? 'Producto desconocido' }}</div>
                                        @if($item->special_instructions)
                                            <div class="text-xs text-gray-500">{{ __('Note') }}: {{ $item->special_instructions }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">{{ __('Subtotal') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                @if($order->tax_amount > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">{{ __('Taxes') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->tax_amount, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->delivery_fee > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">{{ __('Delivery Fee') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->delivery_fee, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">{{ __('Discount') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">-${{ number_format($order->discount_amount, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-700">{{ __('Total') }}</td>
                                    <td class="px-6 py-3 text-sm font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <!-- Acciones -->
                @if($order->status == 'refund_requested')
                <div class="border-t pt-6 space-y-4">
                    <h3 class="text-lg font-medium text-gray-700 mb-2">{{ __('Available Actions') }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Aprobar -->
                        <div class="bg-green-50 p-4 rounded-md border border-green-200">
                            <h4 class="font-medium text-green-800 mb-2">{{ __('Approve Full Refund') }}</h4>
                            <p class="text-sm text-green-600 mb-4">{{ __('Approve the total amount requested by the customer.') }}</p>
                            
                            <form action="{{ route('restaurant.refunds.approve', $order->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="approve_notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Notes (optional)') }}</label>
                                    <textarea id="approve_notes" name="refund_admin_notes" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50 text-sm"></textarea>
                                </div>
                                
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-check mr-2"></i> {{ __('Approve') }} ${{ number_format($order->refund_amount, 2) }}
                                </button>
                            </form>
                        </div>
                        
                        <!-- Aprobar parcial -->
                        <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                            <h4 class="font-medium text-blue-800 mb-2">{{ __('Approve Partial Refund') }}</h4>
                            <p class="text-sm text-blue-600 mb-4">{{ __('Approve a lower amount than requested by the customer.') }}</p>
                            
                            <form action="{{ route('restaurant.refunds.partial', $order->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="partial_amount" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Amount to Approve') }}</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">$</span>
                                        </div>
                                        <input type="number" name="approved_refund_amount" id="partial_amount" step="0.01" min="0.01" max="{{ $order->refund_amount }}" value="{{ old('approved_refund_amount', $order->refund_amount / 2) }}" required class="block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">USD</span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">{{ __('Maximum') }}: ${{ number_format($order->refund_amount, 2) }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="partial_notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Notes (optional)') }}</label>
                                    <textarea id="partial_notes" name="refund_admin_notes" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm"></textarea>
                                </div>
                                
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-percentage mr-2"></i> {{ __('Approve Partially') }}
                                </button>
                            </form>
                        </div>
                        
                        <!-- Rechazar -->
                        <div class="bg-red-50 p-4 rounded-md border border-red-200">
                            <h4 class="font-medium text-red-800 mb-2">{{ __('Reject Request') }}</h4>
                            <p class="text-sm text-red-600 mb-4">{{ __('Reject the customer refund request.') }}</p>
                            
                            <form action="{{ route('restaurant.refunds.reject', $order->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reject_notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Reason for Rejection') }} <span class="text-red-500">*</span></label>
                                    <textarea id="reject_notes" name="refund_admin_notes" rows="2" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm"></textarea>
                                    <p class="mt-1 text-xs text-gray-500">{{ __('Explain why the refund request is being rejected.') }}</p>
                                </div>
                                
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-times mr-2"></i> {{ __('Reject Request') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                    @if($order->refund_admin_notes)
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-700 mb-2">{{ __('Review Notes') }}</h3>
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p>{{ $order->refund_admin_notes }}</p>
                        </div>
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 