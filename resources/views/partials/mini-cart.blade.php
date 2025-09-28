<div class="mini-cart-content">
    <h3 class="text-lg font-semibold border-b pb-2">{{ __('Shopping Cart') }}</h3>
    
    @if(count($cartItems) > 0)
        <div class="py-2 max-h-60 overflow-y-auto">
            @foreach($cartItems as $item)
                @php
                    // Usar el precio unitario si está disponible, sino el precio base
                    $itemPrice = isset($item['unit_price']) ? $item['unit_price'] : $item['price'];
                    $itemTotal = $itemPrice * $item['quantity'];
                @endphp
                
                <div class="flex items-center py-2 border-b">
                    <div class="flex-1">
                        <p class="font-medium">{{ $item['name'] }}</p>
                        <p class="text-sm text-gray-500">Cant: {{ $item['quantity'] }}</p>
                        
                        @if(!empty($item['customizations']))
                            <div class="text-xs text-gray-500 mt-1">
                                <!-- Agrupar personalizaciones por tipo -->
                                @php
                                    $optionCustomizations = [];
                                    $ingredientCustomizations = [];
                                    
                                    foreach($item['customizations'] as $custom) {
                                        if(isset($custom['type']) && $custom['type'] === 'option') {
                                            $optionCustomizations[] = $custom;
                                        } elseif(isset($custom['type']) && $custom['type'] === 'ingredient') {
                                            $ingredientCustomizations[] = $custom;
                                        }
                                    }
                                @endphp
                                
                                <!-- Mostrar opciones (tamaños, tipos, etc.) -->
                                @if(count($optionCustomizations) > 0)
                                    @php
                                        $optionsByGroup = [];
                                        foreach($optionCustomizations as $custom) {
                                            $optionName = $custom['option_name'];
                                            if(!isset($optionsByGroup[$optionName])) {
                                                $optionsByGroup[$optionName] = [];
                                            }
                                            $optionsByGroup[$optionName][] = $custom;
                                        }
                                    @endphp
                                    
                                    @foreach($optionsByGroup as $optionName => $options)
                                        <p class="font-medium text-gray-700">{{ $optionName }}:</p>
                                        @foreach($options as $option)
                                            <div class="flex justify-between">
                                                <span>{{ $option['value_name'] }}</span>
                                                @if($option['price_adjustment'] != 0)
                                                    <span class="text-right">
                                                        @if($option['price_adjustment'] > 0)
                                                            +${{ number_format($option['price_adjustment'], 2) }}
                                                        @else
                                                            -${{ number_format(abs($option['price_adjustment']), 2) }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endforeach
                                @endif
                                
                                <!-- Mostrar ingredientes -->
                                @if(count($ingredientCustomizations) > 0)
                                    @php
                                        $ingredientsByGroup = [];
                                        foreach($ingredientCustomizations as $custom) {
                                            $groupName = $custom['group_name'];
                                            if(!isset($ingredientsByGroup[$groupName])) {
                                                $ingredientsByGroup[$groupName] = [];
                                            }
                                            $ingredientsByGroup[$groupName][] = $custom;
                                        }
                                    @endphp
                                    
                                    @foreach($ingredientsByGroup as $groupName => $ingredients)
                                        <p class="font-medium text-gray-700">{{ $groupName }}:</p>
                                        @foreach($ingredients as $ingredient)
                                            <div class="flex justify-between">
                                                <span>{{ $ingredient['ingredient_name'] }}</span>
                                                @if($ingredient['price_adjustment'] != 0)
                                                    <span class="text-right">
                                                        @if($ingredient['price_adjustment'] > 0)
                                                            +${{ number_format($ingredient['price_adjustment'], 2) }}
                                                        @else
                                                            -${{ number_format(abs($ingredient['price_adjustment']), 2) }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endforeach
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="font-medium">${{ number_format($itemTotal, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="py-2 border-t mt-2">
            <div class="flex justify-between font-bold">
                <span>{{ __('Total') }}:</span>
                <span>${{ number_format($cartTotal, 2) }}</span>
            </div>
        </div>
        
        <a href="{{ route('cart.index') }}" class="btn-primary w-full text-center block mt-4">{{ __('Go to Cart') }}</a>
    @else
        <div class="py-4 text-center text-gray-500">
            {{ __('Your cart is empty') }}
        </div>
        <a href="{{ route('restaurants.index') }}" class="btn-primary w-full text-center block">{{ __('Find Restaurants') }}</a>
    @endif
</div> 