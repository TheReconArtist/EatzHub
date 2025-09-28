<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-center mb-8">
                        <div class="flex justify-center">
                            <div class="h-20 w-20 rounded-full bg-green-100 flex items-center justify-center mb-4">
                                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Thank you for your order!</h1>
                        <p class="text-lg text-gray-600 mb-4">Your order has been received and is being processed.</p>
                        <p class="text-xl font-semibold text-gray-800">Order number: #{{ $order->order_number }}</p>
                    </div>

                    <div class="border-t border-b border-gray-200 py-6 mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Order Details</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Product
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantity
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Price
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        @if($item->product && $item->product->image)
                                                            <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                                        @else
                                                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                                <span class="text-xs text-gray-500">No img</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $item->product ? $item->product->name : 'Product not available' }}
                                                        </div>
                                                        @if($item->customizations)
                                                            <div class="text-xs text-gray-500">
                                                                @php
                                                                    $customizationsData = is_string($item->customizations) ? json_decode($item->customizations, true) : $item->customizations;
                                                                @endphp
                                                                @foreach($customizationsData as $customization)
                                                                    <div>
                                                                        @php
                                                                            $type = isset($customization['type']) ? $customization['type'] : (isset($customization->type) ? $customization->type : '');
                                                                            $optionName = isset($customization['option_name']) ? $customization['option_name'] : (isset($customization->option_name) ? $customization->option_name : '');
                                                                            $valueName = isset($customization['value_name']) ? $customization['value_name'] : (isset($customization->value_name) ? $customization->value_name : '');
                                                                            $groupName = isset($customization['group_name']) ? $customization['group_name'] : (isset($customization->group_name) ? $customization->group_name : '');
                                                                            $ingredientName = isset($customization['ingredient_name']) ? $customization['ingredient_name'] : (isset($customization->ingredient_name) ? $customization->ingredient_name : '');
                                                                            $priceAdjustment = isset($customization['price_adjustment']) ? $customization['price_adjustment'] : (isset($customization->price_adjustment) ? $customization->price_adjustment : 0);
                                                                        @endphp
                                                                        
                                                                        @if($type == 'option')
                                                                            {{ $optionName }}: {{ $valueName }}
                                                                        @else
                                                                            {{ $groupName }}: {{ $ingredientName }}
                                                                        @endif
                                                                        
                                                                        @if($priceAdjustment != 0)
                                                                            ({{ $priceAdjustment > 0 ? '+' : '' }}${{ number_format($priceAdjustment, 2) }})
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                ${{ number_format($item->unit_price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                ${{ number_format($item->total_price, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 border-t pt-4">
                            <div class="flex justify-between text-sm">
                                <span class="font-medium text-gray-600">Subtotal:</span>
                                <span class="text-gray-800">${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="font-medium text-gray-600">Sales Tax & Platform Fee:</span>
                                <span class="text-gray-800">${{ number_format($order->tax_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="font-medium text-gray-600">Merchant Fee:</span>
                                <span class="text-gray-800">${{ number_format($order->merchant_fee ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="font-medium text-gray-600">Delivery Fee:</span>
                                <span class="text-gray-800">${{ number_format($order->delivery_fee, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg mt-2">
                                <span>Total:</span>
                                <span>${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Delivery Information</h3>
                            <p class="text-gray-700"><span class="font-medium">Address:</span> {{ $order->delivery_address }}</p>
                            @if($order->notes)
                                <p class="text-gray-700"><span class="font-medium">Additional Instructions:</span> {{ $order->notes }}</p>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Payment Information</h3>
                            <p class="text-gray-700"><span class="font-medium">Payment Method:</span> 
                                {{ $order->payment_method == 'cash' ? 'Cash on Delivery' : 'Credit Card' }}
                            </p>
                            <p class="text-gray-700"><span class="font-medium">Payment Status:</span> 
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $order->payment_status == 'completed' ? 'green' : 'yellow' }}-100 text-{{ $order->payment_status == 'completed' ? 'green' : 'yellow' }}-800">
                                    {{ $order->payment_status == 'completed' ? 'Completed' : 'Pending' }}
                                </span>
                            </p>
                            <p class="text-gray-700"><span class="font-medium">Order Status:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $order->status == 'pending' ? 'Pending' : $order->status }}
                                </span>
                            </p>
                            <p class="text-gray-700"><span class="font-medium">Order Date:</span> {{ $order->created_at->format('m/d/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 