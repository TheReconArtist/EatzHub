<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="bg-gray-100 py-8">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="md:flex">
                    <!-- Imagen del producto -->
                    <div class="md:w-1/2 p-4">
                        <div class="bg-gray-200 rounded-lg overflow-hidden h-80 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Información del producto -->
                    <div class="md:w-1/2 p-8">
                        <div class="mb-2">
                            <a href="{{ route('restaurants.show', $restaurant->id) }}" class="text-primary hover:underline flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {{ __('product.back_to') }} {{ $restaurant->name }}
                            </a>
                        </div>
                        
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        
                        @if($product->is_customizable)
                            <div class="mb-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ __('product.customizable') }}
                                </span>
                            </div>
                        @endif
                        
                        <p class="text-gray-700 mb-4">{{ $product->description }}</p>
                        
                        <!-- Mostrar oferta especial si existe -->
                        @if(isset($specialOffer) && $specialOffer)
                            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-md">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-green-800">{{ __('product.special_offer') }} {{ $specialOffer->title }}</h3>
                                        @if($specialOffer->description)
                                            <p class="mt-1 text-sm text-green-700">{{ $specialOffer->description }}</p>
                                        @endif
                                        <div class="mt-2 text-sm text-green-700">
                                            @if($specialOffer->discount_amount)
                                                <p>{{ __('product.discount') }}: ${{ number_format($specialOffer->discount_amount, 2) }}</p>
                                            @endif
                                            @if($specialOffer->discount_percentage)
                                                <p>{{ __('product.discount') }}: {{ $specialOffer->discount_percentage }}%</p>
                                            @endif
                                            @if($specialOffer->code)
                                                <p class="mt-1">{{ __('product.code') }}: <span class="font-semibold">{{ $specialOffer->code }}</span> ({{ __('product.already_applied') }})</p>
                                            @endif
                                            @if($specialOffer->end_date)
                                                <p class="mt-1 text-xs">{{ __('product.valid_until') }}: {{ \Carbon\Carbon::parse($specialOffer->end_date)->format('d/m/Y') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif(isset($restaurantOffer) && $restaurantOffer)
                            <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-blue-800">{{ __('product.restaurant_offer') }} {{ $restaurantOffer->title }}</h3>
                                        @if($restaurantOffer->description)
                                            <p class="mt-1 text-sm text-blue-700">{{ $restaurantOffer->description }}</p>
                                        @endif
                                        <div class="mt-2 text-sm text-blue-700">
                                            @if($restaurantOffer->discount_amount)
                                                <p>{{ __('product.discount') }}: ${{ number_format($restaurantOffer->discount_amount, 2) }}</p>
                                            @endif
                                            @if($restaurantOffer->discount_percentage)
                                                <p>{{ __('product.discount') }}: {{ $restaurantOffer->discount_percentage }}%</p>
                                            @endif
                                            @if($restaurantOffer->code)
                                                <p class="mt-1">{{ __('product.code') }}: <span class="font-semibold">{{ $restaurantOffer->code }}</span> ({{ __('product.already_applied') }})</p>
                                            @endif
                                            @if($restaurantOffer->min_order_amount)
                                                <p class="mt-1 text-xs">{{ __('product.minimum_order') }}: ${{ number_format($restaurantOffer->min_order_amount, 2) }}</p>
                                            @endif
                                            @if($restaurantOffer->end_date)
                                                <p class="mt-1 text-xs">{{ __('product.valid_until') }}: {{ \Carbon\Carbon::parse($restaurantOffer->end_date)->format('d/m/Y') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="mb-6">
                            @php
                                $discountedPrice = $product->price;
                                
                                if (isset($specialOffer) && $specialOffer) {
                                    if ($specialOffer->discount_amount) {
                                        $discountedPrice = max(0, $product->price - $specialOffer->discount_amount);
                                    }
                                    if ($specialOffer->discount_percentage) {
                                        $discountAmount = $product->price * ($specialOffer->discount_percentage / 100);
                                        $discountedPrice = max(0, $product->price - $discountAmount);
                                    }
                                } elseif (isset($restaurantOffer) && $restaurantOffer) {
                                    if ($restaurantOffer->discount_amount) {
                                        $discountedPrice = max(0, $product->price - $restaurantOffer->discount_amount);
                                    }
                                    if ($restaurantOffer->discount_percentage) {
                                        $discountAmount = $product->price * ($restaurantOffer->discount_percentage / 100);
                                        $discountedPrice = max(0, $product->price - $discountAmount);
                                    }
                                }
                            @endphp
                            
                            @if($discountedPrice < $product->price)
                                <span class="text-2xl font-bold text-primary" id="base-price">${{ number_format($discountedPrice, 2) }}</span>
                                <span class="text-lg text-gray-500 line-through ml-2">${{ number_format($product->price, 2) }}</span>
                                <input type="hidden" id="base-price-value" value="{{ $discountedPrice }}">
                            @else
                                <span class="text-2xl font-bold text-primary" id="base-price">${{ number_format($product->price, 2) }}</span>
                                @if($product->discount_price)
                                    <span class="text-lg text-gray-500 line-through ml-2">${{ number_format($product->discount_price, 2) }}</span>
                                @endif
                                <input type="hidden" id="base-price-value" value="{{ $product->price }}">
                            @endif
                            <p class="text-sm text-gray-600 mt-1">{{ __('product.base_price_notice') }}</p>
                        </div>
                        
                        <form id="add-to-cart-form" class="space-y-6">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @if(isset($specialOffer) && $specialOffer)
                                <input type="hidden" name="special_offer_id" value="{{ $specialOffer->id }}">
                            @elseif(isset($restaurantOffer) && $restaurantOffer)
                                <input type="hidden" name="special_offer_id" value="{{ $restaurantOffer->id }}">
                            @endif
                            
                            <!-- Opciones del producto (tamaños, tipos, etc.) -->
                            @if($product->productOptions->count() > 0)
                                @foreach($product->productOptions as $option)
                                    <div class="border-b pb-4">
                                        <div class="flex justify-between items-start mb-2">
                                            <label class="text-gray-800 font-medium">
                                                {{ $option->name }}
                                                @if($option->is_required)
                                                    <span class="text-red-500">*</span>
                                                @endif
                                            </label>
                                            <span class="text-xs text-gray-500">
                                                @if($option->is_required)
                                                    {{ __('product.required') }}
                                                    @if($option->max_selections > 1)
                                                        , {{ __('product.choose') }} {{ $option->min_selections }}-{{ $option->max_selections }}
                                                    @else
                                                        , {{ __('product.choose_one') }}
                                                    @endif
                                                @else
                                                    {{ __('product.optional') }}
                                                @endif
                                            </span>
                                        </div>
                                        
                                        <div class="space-y-2" data-option-container="option-{{ $option->id }}">
                                            <!-- Valores de la opción -->
                                            @foreach($option->optionValues as $value)
                                                <div class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:border-primary hover:bg-primary-50 transition-all cursor-pointer option-wrapper" 
                                                     onclick="document.getElementById('option-{{ $option->id }}-value-{{ $value->id }}').click()">
                                                    <div class="flex items-center">
                                                        <input type="{{ $option->max_selections > 1 ? 'checkbox' : 'radio' }}" 
                                                               id="option-{{ $option->id }}-value-{{ $value->id }}" 
                                                               name="options[{{ $option->id }}]{{ $option->max_selections > 1 ? '[]' : '' }}" 
                                                               value="{{ $value->id }}"
                                                               data-price="{{ $value->price_adjustment }}"
                                                               @if($option->is_required && $value->is_default) checked @endif
                                                               class="h-5 w-5 text-primary focus:ring-primary focus:ring-2 border-2 border-gray-400 {{ $option->max_selections > 1 ? 'rounded' : '' }} product-option cursor-pointer"
                                                               data-option-id="{{ $option->id }}"
                                                               data-required="{{ $option->is_required ? 'true' : 'false' }}"
                                                               data-type="{{ $option->max_selections > 1 ? 'multi' : 'single' }}">
                                                        <label for="option-{{ $option->id }}-value-{{ $value->id }}" class="ml-3 block text-base text-gray-900 cursor-pointer font-medium hover:text-primary transition-colors">
                                                            {{ $value->name }}
                                                        </label>
                                                    </div>
                                                    <span class="text-sm text-gray-700 price-badge font-medium">
                                                        @if($value->price_adjustment > 0)
                                                            +${{ number_format($value->price_adjustment, 2) }}
                                                        @elseif($value->price_adjustment < 0)
                                                            -${{ number_format(abs($value->price_adjustment), 2) }}
                                                        @else
                                                            $0.00
                                                        @endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            
                            <!-- Grupos de personalización (ingredientes, etc.) -->
                            @if($product->customizationGroups->count() > 0)
                                <div id="customization-groups">
                                    @foreach($product->customizationGroups as $group)
                                        <div class="border-b pb-4">
                                            <div class="flex justify-between items-start mb-2">
                                                <label class="text-gray-800 font-medium">
                                                    {{ $group->name }}
                                                    @if($group->is_required)
                                                        <span class="text-red-500">*</span>
                                                    @endif
                                                </label>
                                                <span class="text-xs text-gray-500">
                                                    @if($group->is_required)
                                                        {{ __('product.required') }}
                                                        @if($group->max_selections > 1)
                                                            , {{ __('product.choose') }} {{ $group->min_selections }}-{{ $group->max_selections }}
                                                        @else
                                                            , {{ __('product.choose_one') }}
                                                        @endif
                                                    @else
                                                        {{ __('product.optional') }}
                                                    @endif
                                                </span>
                                            </div>
                                            
                                            <div class="space-y-2" data-group-container="group-{{ $group->id }}">
                                                <!-- Ingredientes del grupo -->
                                                @foreach($group->ingredients as $ingredient)
                                                    @if($ingredient->is_available)
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <input type="{{ $group->max_selections > 1 ? 'checkbox' : 'radio' }}" 
                                                                       id="group-{{ $group->id }}-ingredient-{{ $ingredient->id }}" 
                                                                       name="groups[{{ $group->id }}]{{ $group->max_selections > 1 ? '[]' : '' }}" 
                                                                       value="{{ $ingredient->id }}"
                                                                       data-price="{{ $ingredient->price_adjustment }}"
                                                                       @if($group->is_required && $ingredient->is_default) checked @endif
                                                                       class="h-4 w-4 text-primary focus:ring-primary border-gray-300 {{ $group->max_selections > 1 ? 'rounded' : '' }} product-ingredient"
                                                                       data-group-id="{{ $group->id }}"
                                                                       data-required="{{ $group->is_required ? 'true' : 'false' }}"
                                                                       data-type="{{ $group->max_selections > 1 ? 'multi' : 'single' }}">
                                                                <label for="group-{{ $group->id }}-ingredient-{{ $ingredient->id }}" class="ml-2 block text-sm text-gray-900">
                                                                    {{ $ingredient->name }}
                                                                </label>
                                                            </div>
                                                            <span class="text-sm text-gray-700">
                                                                @if($ingredient->price_adjustment > 0)
                                                                    +${{ number_format($ingredient->price_adjustment, 2) }}
                                                                @elseif($ingredient->price_adjustment < 0)
                                                                    -${{ number_format(abs($ingredient->price_adjustment), 2) }}
                                                                @else
                                                                    $0.00
                                                                @endif
                                                            </span>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            
                            <!-- Instrucciones especiales -->
                            <div class="border-b pb-4">
                                <div class="flex justify-between items-start mb-2">
                                    <label for="special-instructions" class="text-gray-800 font-medium">
                                        {{ __('product.special_instructions') }}
                                    </label>
                                    <span class="text-xs text-gray-500">{{ __('product.optional') }}</span>
                                </div>
                                
                                <textarea id="special-instructions" 
                                          name="special_instructions" 
                                          rows="2" 
                                          placeholder="{{ __('product.special_instructions_placeholder') }}" 
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
                            </div>
                            
                            <!-- Cantidad y precio total -->
                            <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
                                <div class="w-full md:w-1/3">
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">{{ __('product.quantity') }}</label>
                                    <div class="flex rounded-md shadow-sm">
                                        <button type="button" id="decrease-quantity" class="inline-flex items-center px-3 py-2 border border-r-0 border-gray-300 bg-gray-50 text-gray-500 rounded-l-md hover:bg-gray-100">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <input type="number" name="quantity" id="quantity" min="1" value="1" class="focus:ring-primary focus:border-primary flex-1 block w-full text-center border-gray-300">
                                        <button type="button" id="increase-quantity" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 bg-gray-50 text-gray-500 rounded-r-md hover:bg-gray-100">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="w-full md:w-2/3">
                                    <button type="submit" id="add-to-cart-button" class="w-full bg-primary text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                        {{ __('product.add_to_cart') }} <span id="total-price">${{ number_format($product->price, 2) }}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notificación de éxito -->
    <div id="success-notification" class="fixed inset-0 flex items-end justify-center px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end" style="display: none;">
        <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto overflow-hidden">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-gray-900" id="notification-message"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button id="close-notification" class="inline-flex text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Referencias a elementos DOM
            const quantityInput = document.getElementById('quantity');
            const decreaseBtn = document.getElementById('decrease-quantity');
            const increaseBtn = document.getElementById('increase-quantity');
            const totalPriceElement = document.getElementById('total-price');
            const form = document.getElementById('add-to-cart-form');
            const basePrice = parseFloat(document.getElementById('base-price-value').value);
            
            // Translations for JavaScript
            const translations = {
                please_select_required_options: @json(__('ui.please_select_required_options')),
                product_added_to_cart: @json(__('ui.product_added_to_cart')),
                error_adding_to_cart: @json(__('ui.error_adding_to_cart'))
            };
            
            // Variables para seguimiento de precios
            let quantity = 1;
            let totalCustomizationPrice = 0;
            
            // Función para calcular el precio total
            function calculateTotal() {
                const optionsPrice = calculateOptionsPrice();
                const ingredientsPrice = calculateIngredientsPrice();
                totalCustomizationPrice = optionsPrice + ingredientsPrice;
                
                const total = (basePrice + totalCustomizationPrice) * quantity;
                
                // Actualizar el elemento de texto del precio total
                document.getElementById('base-price').textContent = '$' + basePrice.toFixed(2);
                totalPriceElement.textContent = '$' + total.toFixed(2);
                
                // Actualizar texto del botón para mostrar claramente el precio
                const addToCartButton = document.getElementById('add-to-cart-button');
                addToCartButton.innerHTML = `{{ __('product.add_to_cart') }} <span id="total-price">$${total.toFixed(2)}</span>`;
                
                // Debug en consola con valores detallados
                console.log('Precio base:', basePrice);
                console.log('Precio opciones:', optionsPrice);
                console.log('Precio ingredientes:', ingredientsPrice);
                console.log('Precio total:', total);

                // Imprimir información detallada para debugging
                console.log('Opciones seleccionadas:');
                document.querySelectorAll('.product-option:checked').forEach(option => {
                    console.log(`- ${option.closest('div').querySelector('label').textContent.trim()}: +$${parseFloat(option.dataset.price || 0)}`);
                });
                
                console.log('Ingredientes seleccionados:');
                document.querySelectorAll('.product-ingredient:checked').forEach(ingredient => {
                    console.log(`- ${ingredient.closest('div').querySelector('label').textContent.trim()}: +$${parseFloat(ingredient.dataset.price || 0)}`);
                });
            }
            
            // Calcular precio de opciones seleccionadas
            function calculateOptionsPrice() {
                let totalOptionsPrice = 0;
                const selectedOptions = document.querySelectorAll('.product-option:checked');
                
                console.log('Total de opciones seleccionadas:', selectedOptions.length);
                
                selectedOptions.forEach(option => {
                    const price = parseFloat(option.dataset.price || 0);
                    const label = option.closest('.flex.items-center').querySelector('label').textContent.trim();
                    console.log(`Opción seleccionada: ${label}, precio: ${price}, data-price:`, option.dataset.price);
                    totalOptionsPrice += price;
                });
                
                // Imprimir valores actuales en consola para depuración
                console.log('Precio base:', basePrice);
                console.log('Precio opciones:', totalOptionsPrice);
                
                return totalOptionsPrice;
            }
            
            // Calcular precio de ingredientes seleccionados
            function calculateIngredientsPrice() {
                let totalIngredientsPrice = 0;
                const selectedIngredients = document.querySelectorAll('.product-ingredient:checked');
                
                console.log('Total de ingredientes seleccionados:', selectedIngredients.length);
                
                selectedIngredients.forEach(ingredient => {
                    const price = parseFloat(ingredient.dataset.price || 0);
                    const label = ingredient.closest('.flex.items-center').querySelector('label').textContent.trim();
                    console.log(`Ingrediente seleccionado: ${label}, precio: ${price}, data-price:`, ingredient.dataset.price);
                    totalIngredientsPrice += price;
                });
                
                console.log('Precio ingredientes:', totalIngredientsPrice);
                
                return totalIngredientsPrice;
            }
            
            // Verificar requisitos de selección
            function checkRequirements() {
                let allRequirementsMet = true;
                
                // Verificar opciones requeridas
                document.querySelectorAll('[data-option-container]').forEach(container => {
                    const optionId = container.getAttribute('data-option-container').replace('option-', '');
                    const inputs = container.querySelectorAll('input');
                    const required = inputs.length > 0 ? inputs[0].dataset.required === 'true' : false;
                    
                    if (required) {
                        const selectedCount = container.querySelectorAll('input:checked').length;
                        if (selectedCount === 0) {
                            allRequirementsMet = false;
                        }
                    }
                });
                
                // Verificar grupos requeridos
                document.querySelectorAll('[data-group-container]').forEach(container => {
                    const groupId = container.getAttribute('data-group-container').replace('group-', '');
                    const inputs = container.querySelectorAll('input');
                    const required = inputs.length > 0 ? inputs[0].dataset.required === 'true' : false;
                    
                    if (required) {
                        const selectedCount = container.querySelectorAll('input:checked').length;
                        if (selectedCount === 0) {
                            allRequirementsMet = false;
                        }
                    }
                });
                
                return allRequirementsMet;
            }
            
            // Manejo de opciones e ingredientes
            document.querySelectorAll('.product-option, .product-ingredient').forEach(input => {
                input.addEventListener('change', function() {
                    // Si es radio, desmarcar otros del mismo grupo
                    if (this.type === 'radio') {
                        const name = this.name;
                        document.querySelectorAll(`input[name="${name}"]`).forEach(radio => {
                            const radioWrapper = radio.closest('.option-wrapper');
                            if (radio !== this && radio.checked) {
                                radio.checked = false;
                                if (radioWrapper) radioWrapper.classList.remove('selected');
                            }
                        });
                    }
                    
                    // Agregar/remover clase 'selected' del wrapper
                    const wrapper = this.closest('.option-wrapper');
                    if (wrapper) {
                        if (this.checked) {
                            wrapper.classList.add('selected');
                        } else {
                            wrapper.classList.remove('selected');
                        }
                    }
                    
                    // Depuración cuando cambia una opción
                    if (this.classList.contains('product-option')) {
                        console.log('Opción cambiada:', this.id);
                        console.log('Precio de la opción:', this.dataset.price);
                        console.log('Está seleccionada:', this.checked);
                    }
                    // Depuración cuando cambia un ingrediente
                    else if (this.classList.contains('product-ingredient')) {
                        console.log('Ingrediente cambiado:', this.id);
                        console.log('Precio del ingrediente:', this.dataset.price);
                        console.log('Está seleccionado:', this.checked);
                    }
                    
                    calculateTotal();
                });
            });
            
            // Manejo de cantidad
            decreaseBtn.addEventListener('click', function() {
                const currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                    quantity = currentValue - 1;
                    calculateTotal();
                }
            });
            
            increaseBtn.addEventListener('click', function() {
                const currentValue = parseInt(quantityInput.value);
                quantityInput.value = currentValue + 1;
                quantity = currentValue + 1;
                calculateTotal();
            });
            
            quantityInput.addEventListener('change', function() {
                quantity = parseInt(this.value) || 1;
                if (quantity < 1) {
                    quantity = 1;
                    this.value = 1;
                }
                calculateTotal();
            });
            
            // Inicializar precio total
            calculateTotal();
            
            // Validación antes de enviar el formulario
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (!checkRequirements()) {
                    showNotification(translations.please_select_required_options, false);
                    return;
                }
                
                // Recopilar datos del formulario
                const formData = new FormData(form);
                
                // Recopilar opciones seleccionadas
                const options = {};
                document.querySelectorAll('.product-option:checked').forEach(option => {
                    const optionId = option.dataset.optionId;
                    const optionName = document.querySelector(`label[for="${option.id}"]`).textContent.trim();
                    
                    if (!options[optionId]) {
                        options[optionId] = [];
                    }
                    
                    options[optionId].push(option.value);
                });
                
                // Recopilar grupos seleccionados
                const groups = {};
                document.querySelectorAll('.product-ingredient:checked').forEach(ingredient => {
                    const groupId = ingredient.dataset.groupId;
                    
                    if (!groups[groupId]) {
                        groups[groupId] = [];
                    }
                    
                    groups[groupId].push(ingredient.value);
                });
                
                // Crear objeto para enviar por AJAX
                const formObject = {
                    product_id: formData.get('product_id'),
                    quantity: parseInt(formData.get('quantity')),
                    special_instructions: formData.get('special_instructions') || '',
                    options: options,
                    groups: groups,
                    // Añadir precio total calculado
                    total_price: (basePrice + totalCustomizationPrice) * quantity
                };
                
                console.log('Enviando datos:', formObject);
                
                // Añadir al carrito mediante AJAX
                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formObject)
                })
                .then(response => {
                    console.log('Status:', response.status);
                    // Verificar si la respuesta es JSON antes de intentar parsearla
                    const contentType = response.headers.get('content-type');
                    console.log('Content-Type:', contentType);
                    
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        // Si no es JSON, mostrar mensaje y devolver un objeto para no romper la cadena
                        console.log('Respuesta no es JSON');
                        showNotification(translations.product_added_to_cart);
                        return { success: true, message: translations.product_added_to_cart };
                    }
                })
                .then(async (data) => {
                    console.log('Respuesta:', data);
                    if (data && data.code === 'DIFFERENT_RESTAURANT') {
                        const confirmSwitch = confirm('Your cart contains items from another restaurant. Clear cart and switch to this restaurant?');
                        if (confirmSwitch) {
                            formObject.clear_and_switch = 1;
                            const retryResponse = await fetch('{{ route("cart.add") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify(formObject)
                            });
                            const retryData = await retryResponse.json();
                            if (retryData && retryData.success) {
                                const totalPrice = (basePrice + totalCustomizationPrice) * quantity;
                                const formattedPrice = totalPrice.toFixed(2);
                                showNotification(`${translations.product_added_to_cart}: $${formattedPrice}`);
                                updateMiniCart();
                                return;
                            } else {
                                showNotification(retryData.message || translations.error_adding_to_cart, false);
                                return;
                            }
                        } else {
                            showNotification('Action cancelled.', false);
                            return;
                        }
                    }
                    if (data.success) {
                        // Calcular y mostrar el precio total con las personalizaciones
                        const totalPrice = (basePrice + totalCustomizationPrice) * quantity;
                        const formattedPrice = totalPrice.toFixed(2);
                        
                        // Mostrar notificación con el precio exacto
                        showNotification(`${translations.product_added_to_cart}: $${formattedPrice}`);
                        
                        // Actualizar el mini-carrito sin recargar la página
                        updateMiniCart();
                    } else {
                        showNotification(data.message || translations.error_adding_to_cart, false);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification(translations.error_adding_to_cart, false);
                });
            });
            
            // Función para mostrar notificación
            function showNotification(message, success = true) {
                const notification = document.getElementById('success-notification');
                const messageElement = document.getElementById('notification-message');
                
                messageElement.textContent = message;
                notification.style.display = 'flex';
                
                // Cambiar color según éxito o error
                const iconElement = notification.querySelector('svg');
                if (success) {
                    iconElement.classList.remove('text-red-400');
                    iconElement.classList.add('text-green-400');
                } else {
                    iconElement.classList.remove('text-green-400');
                    iconElement.classList.add('text-red-400');
                }
                
                // Ocultar después de 3 segundos
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            }
            
            // Cerrar notificación manualmente
            document.getElementById('close-notification').addEventListener('click', function() {
                document.getElementById('success-notification').style.display = 'none';
            });
            
            // Función para actualizar el mini-carrito después de añadir un producto
            function updateMiniCart() {
                // Hacer una petición AJAX para obtener los datos actualizados del carrito
                fetch('{{ route("cart.mini") }}', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Datos del mini-carrito:', data);
                    
                    // Actualizar el contador del carrito
                    const cartCounters = document.querySelectorAll('.cart-count');
                    cartCounters.forEach(counter => {
                        counter.textContent = data.cartCount;
                        counter.classList.add('animate-pulse');
                        setTimeout(() => {
                            counter.classList.remove('animate-pulse');
                        }, 1000);
                    });
                    
                    // Reemplazar completamente el contenido del mini-carrito en el header
                    const cartDropdownContent = document.getElementById('cart-dropdown-content');
                    if (cartDropdownContent) {
                        cartDropdownContent.innerHTML = data.html;
                    } else {
                        // Si no encontramos el elemento por ID, intentar con el selector de clase
                        const cartDropdowns = document.querySelectorAll('.p-4');
                        if (cartDropdowns.length > 0) {
                            // Crear elemento temporal para interpretar el HTML
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = data.html;
                            
                            // Reemplazar el contenido
                            cartDropdowns.forEach(dropdown => {
                                dropdown.innerHTML = '';
                                const clone = tempDiv.cloneNode(true);
                                dropdown.append(...clone.childNodes);
                            });
                        }
                    }
                    
                    // Simular clic en el botón del carrito para abrirlo (opcional)
                    const cartToggleButton = document.getElementById('cart-toggle-button');
                    if (cartToggleButton) {
                        // Si quieres abrir el carrito automáticamente, descomentar:
                        // cartToggleButton.click();
                    }
                })
                .catch(error => {
                    console.error('Error al actualizar mini-carrito:', error);
                    // Recargar la página como fallback si falla el AJAX
                    window.location.reload();
                });
            }
        });
    </script>
</x-app-layout>
