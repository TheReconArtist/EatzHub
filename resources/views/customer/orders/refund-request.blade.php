<x-app-layout>
    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-semibold text-gray-800">{{ __('Request Refund') }}</h1>
                        
                        <a href="{{ route('customer.orders.show', $order->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('Back to Order') }}
                        </a>
                    </div>
                    
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-700">Order #{{ $order->order_number }}</h2>
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">{{ __('Date') }}:</span> {{ $order->created_at->format('M d, Y h:i A') }} <br>
                            <span class="font-medium">{{ __('Restaurant') }}:</span> {{ $order->restaurant->name ?? 'N/A' }} <br>
                            <span class="font-medium">{{ __('Total Amount') }}:</span> ${{ number_format($order->total_amount, 2) }}
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-md mb-6">
                        <h3 class="font-medium text-gray-700 mb-2">{{ __('Order Items') }}</h3>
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
                            </table>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('customer.refunds.request.submit', $order->id) }}" class="space-y-6" enctype="multipart/form-data">
                        @csrf
                        
                        <div>
                            <label for="refund_reason" class="block text-sm font-medium text-gray-700">{{ __('Refund Reason') }}</label>
                            <select id="refund_reason" name="refund_reason" required class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">{{ __('Select a reason') }}</option>
                                <option value="food_quality">{{ __('Food Quality Issues') }}</option>
                                <option value="delivery_issues">{{ __('Delivery Issues') }}</option>
                                <option value="incorrect_order">{{ __('Incorrect Order') }}</option>
                                <option value="missing_items">{{ __('Missing Items') }}</option>
                                <option value="order_too_late">{{ __('Order Arrived Too Late') }}</option>
                                <option value="other">{{ __('Other') }}</option>
                            </select>
                            @error('refund_reason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="refund_details" class="block text-sm font-medium text-gray-700">{{ __('Details') }}</label>
                            <textarea id="refund_details" name="refund_details" rows="4" required placeholder="{{ __('Please explain why you need a refund...') }}" class="mt-1 block w-full sm:text-sm border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('refund_details') }}</textarea>
                            @error('refund_details')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="refund_amount" class="block text-sm font-medium text-gray-700">{{ __('Refund Amount Requested') }}</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="refund_amount" id="refund_amount" step="0.01" min="0.01" max="{{ $order->total_amount }}" value="{{ old('refund_amount', $order->total_amount) }}" required class="block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">{{ __('Max') }}: ${{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">{{ __('You can request a full or partial refund') }}</p>
                            @error('refund_amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="photos" class="block text-sm font-medium text-gray-700">{{ __('orders.photos_optional') }}</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4h-12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex flex-col text-sm text-gray-600">
                                        <label for="photos" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 mx-auto mb-2">
                                            <span>{{ __('orders.upload_photos') }}</span>
                                            <input id="photos" name="photos[]" type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" multiple accept="image/jpeg,image/png,image/jpg,image/gif">
                                        </label>
                                        <p class="text-xs text-gray-500">{{ __('orders.photo_formats') }}</p>
                                    </div>
                                </div>
                            </div>
                            @error('photos.*')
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
                                        {{ __('Your refund request will be reviewed by the restaurant. You will be notified when your request is processed.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <a href="{{ route('customer.orders.show', $order->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                {{ __('Submit Refund Request') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 