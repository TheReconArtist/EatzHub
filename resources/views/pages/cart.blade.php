<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ __('cart.cart_title') }}</h1>
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if(count($cartItems) > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('cart.product') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('cart.quantity') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('cart.price') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('cart.total') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('cart.actions') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($cartItems as $key => $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-16 w-16">
                                                        @if(isset($item['product']) && $item['product']->image)
                                                            <img class="h-16 w-16 object-cover rounded" src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['name'] }}">
                                                        @else
                                                            <div class="h-16 w-16 bg-gray-200 rounded flex items-center justify-center">
                                                                <span class="text-gray-500 text-xs">{{ __('cart.no_image') }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $item['name'] }}
                                                        </div>
                                                        @if(isset($item['special_offer']) && $item['special_offer'])
                                                            <div class="text-xs font-medium text-green-600 mt-1 flex items-center">
                                                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                                                                </svg>
                                                                {{ __('cart.special_offer') }}: {{ $item['special_offer']['title'] }}
                                                                @if($item['special_offer']['code'])
                                                                    ({{ __('cart.code') }}: {{ $item['special_offer']['code'] }})
                                                                @endif
                                                            </div>
                                                        @endif
                                                        @if(!empty($item['customizations']))
                                                            <div class="text-xs text-gray-500 mt-1">
                                                                <strong>{{ __('cart.customizations') }}:</strong>
                                                                <ul class="list-disc list-inside ml-2">
                                                                    @foreach($item['customizations'] as $customization)
                                                                        <li>
                                                                            @if($customization['type'] == 'option')
                                                                                {{ $customization['option_name'] }}: {{ $customization['value_name'] }}
                                                                            @else
                                                                                {{ $customization['group_name'] }}: {{ $customization['ingredient_name'] }}
                                                                            @endif
                                                                            
                                                                            @if($customization['price_adjustment'] != 0)
                                                                                <span class="font-medium">
                                                                                    ({{ $customization['price_adjustment'] > 0 ? '+' : '' }}${{ number_format($customization['price_adjustment'], 2) }})
                                                                                </span>
                                                                            @endif
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <button type="button" class="bg-gray-200 text-gray-600 hover:text-gray-700 hover:bg-gray-300 h-7 w-7 rounded-full cursor-pointer outline-none" onclick="decrementItemQuantity('{{ $key }}')">
                                                        <span class="m-auto text-lg font-thin">−</span>
                                                    </button>
                                                    <input type="number" id="quantity-{{ $key }}" class="mx-2 border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm w-14 text-center" value="{{ $item['quantity'] }}" min="1" readonly>
                                                    <button type="button" class="bg-gray-200 text-gray-600 hover:text-gray-700 hover:bg-gray-300 h-7 w-7 rounded-full cursor-pointer outline-none" onclick="incrementItemQuantity('{{ $key }}')">
                                                        <span class="m-auto text-lg font-thin">+</span>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    @if(isset($item['original_price']) && isset($item['special_offer']) && $item['price'] < $item['original_price'])
                                                        <span class="line-through text-gray-500">${{ number_format($item['original_price'], 2) }}</span>
                                                        <span class="font-medium text-green-600">${{ number_format($item['price'], 2) }}</span>
                                                    @else
                                                        ${{ number_format($item['price'], 2) }}
                                                    @endif
                                                </div>
                                                @if(!empty($item['customizations']))
                                                    @php
                                                        $customizationTotal = 0;
                                                        foreach($item['customizations'] as $customization) {
                                                            $customizationTotal += $customization['price_adjustment'];
                                                        }
                                                    @endphp
                                                    @if($customizationTotal > 0)
                                                        <div class="text-xs text-gray-500">
                                                            + ${{ number_format($customizationTotal, 2) }} {{ __('cart.customization_costs') }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    @php
                                                        $itemPrice = $item['price'];
                                                        $customizationTotal = 0;
                                                        if(!empty($item['customizations'])) {
                                                            foreach($item['customizations'] as $customization) {
                                                                $customizationTotal += $customization['price_adjustment'];
                                                            }
                                                        }
                                                        $totalPrice = ($itemPrice + $customizationTotal) * $item['quantity'];
                                                    @endphp
                                                    ${{ number_format($totalPrice, 2) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="item_id" value="{{ $key }}">
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        {{ __('cart.remove') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:justify-between">
                            <div class="mb-6 md:mb-0">
                                <form action="{{ route('cart.clear') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('cart.clear_cart') }}
                                    </button>
                                </form>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between text-gray-700">
                                    <span>{{ __('cart.subtotal') }}:</span>
                                    <span>${{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-700">
                                    <span>{{ __('cart.shipping') }}:</span>
                                    <span>${{ number_format($deliveryFee, 2) }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg">
                                    <span>{{ __('cart.total') }}:</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="pt-4">
                                    <a href="{{ route('checkout') }}" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('cart.proceed_to_checkout') }}
                                    </a>
                                    @guest
                                        <p class="text-sm text-gray-500 mt-2 text-center">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Don't have an account? No problem! We'll create one for you during checkout.
                                        </p>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('cart.cart_empty') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('cart.add_products_message') }}</p>
                            <div class="mt-6">
                                <a href="{{ route('restaurants.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ __('cart.view_restaurants') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function incrementItemQuantity(key) {
            const input = document.getElementById(`quantity-${key}`);
            const newQuantity = parseInt(input.value) + 1;
            input.value = newQuantity;
            updateCartItem(key, newQuantity);
        }
        
        function decrementItemQuantity(key) {
            const input = document.getElementById(`quantity-${key}`);
            const currentQuantity = parseInt(input.value);
            if (currentQuantity > 1) {
                const newQuantity = currentQuantity - 1;
                input.value = newQuantity;
                updateCartItem(key, newQuantity);
            }
        }
        
        function updateCartItem(key, quantity) {
            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    item_id: key,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Recargar la página para actualizar los totales
                    window.location.reload();
                } else {
                    alert('Error al actualizar la cantidad');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar la cantidad');
            });
        }
    </script>
</x-app-layout> 