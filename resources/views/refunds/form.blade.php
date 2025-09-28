@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-100">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-800">Process Refund</h1>
                    
                    <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-700">Order #{{ $order->order_number }}</h2>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium">Customer:</span> {{ $order->user->name ?? 'N/A' }} <br>
                        <span class="font-medium">Restaurant:</span> {{ $order->restaurant->name ?? 'N/A' }} <br>
                        <span class="font-medium">Order Date:</span> {{ $order->created_at->format('M d, Y h:i A') }} <br>
                        <span class="font-medium">Total Amount:</span> ${{ number_format($order->total_amount, 2) }}
                    </p>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-md mb-6">
                    <h3 class="font-medium text-gray-700 mb-2">Order Items</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name ?? 'Unknown Product' }}</div>
                                        @if($item->special_instructions)
                                            <div class="text-xs text-gray-500">Note: {{ $item->special_instructions }}</div>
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
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Subtotal:</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Tax:</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->tax_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Delivery Fee:</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">${{ number_format($order->delivery_fee, 2) }}</td>
                                </tr>
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Discount:</td>
                                    <td class="px-6 py-3 text-sm text-gray-500">-${{ number_format($order->discount_amount, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm font-bold text-gray-700">Total:</td>
                                    <td class="px-6 py-3 text-sm font-bold text-gray-700">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('refunds.process', $order->id) }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="refund_reason" class="block text-sm font-medium text-gray-700">Refund Reason</label>
                        <select id="refund_reason" name="refund_reason" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <option value="">Select a reason</option>
                            <option value="customer_request">Customer Request</option>
                            <option value="food_quality">Food Quality Issues</option>
                            <option value="delivery_issues">Delivery Issues</option>
                            <option value="incorrect_order">Incorrect Order</option>
                            <option value="restaurant_error">Restaurant Error</option>
                            <option value="other">Other</option>
                        </select>
                        @error('refund_reason')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="refund_amount" class="block text-sm font-medium text-gray-700">Refund Amount</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">$</span>
                            </div>
                            <input type="number" name="refund_amount" id="refund_amount" step="0.01" min="0.01" max="{{ $order->total_amount }}" value="{{ old('refund_amount', $order->total_amount) }}" required class="block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">Max: ${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                        @error('refund_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="refund_notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea id="refund_notes" name="refund_notes" rows="3" class="mt-1 block w-full sm:text-sm border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('refund_notes') }}</textarea>
                        @error('refund_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    <strong>Warning:</strong> This action cannot be undone. Processing this refund will update financial records and order status.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Process Refund
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 