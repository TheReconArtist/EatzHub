<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ __('Complete Order') }}</h1>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Payment Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4" id="section-title">{{ __('Delivery Details') }}</h2>
                            
                            <form method="POST" action="{{ route('checkout.process') }}" class="space-y-6" id="checkout-form">
                                @csrf
                                
                                @if ($errors->any())
                                    <div class="rounded-md bg-red-50 p-4 mb-6">
                                        <div class="flex">
                                            <div class="ml-3">
                                                <h3 class="text-sm font-medium text-red-800">
                                                    Hay errores en el formulario:
                                                </h3>
                                                <div class="mt-2 text-sm text-red-700">
                                                    <ul class="list-disc pl-5 space-y-1">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Delivery Type Selection -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-medium text-gray-900 mb-3">{{ __('Delivery Method') }}</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="relative">
                                            <input type="radio" id="delivery_type_delivery" name="delivery_type" value="delivery" checked 
                                                   class="peer hidden" onchange="toggleDeliveryFields()">
                                            <label for="delivery_type_delivery" 
                                                   class="flex items-center justify-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-gray-100 peer-checked:border-indigo-500 peer-checked:bg-indigo-50">
                                                <div class="text-center">
                                                    <i class="fas fa-truck text-2xl text-gray-600 mb-2"></i>
                                                    <div class="font-medium text-gray-900">{{ __('Delivery') }}</div>
                                                    <div class="text-sm text-gray-500">{{ __('We deliver to your address') }}</div>
                                                    <div class="text-sm font-medium text-indigo-600 mt-1">+ $<span id="delivery-fee-display">5.90</span></div>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="relative">
                                            <input type="radio" id="delivery_type_pickup" name="delivery_type" value="pickup" 
                                                   class="peer hidden" onchange="toggleDeliveryFields()">
                                            <label for="delivery_type_pickup" 
                                                   class="flex items-center justify-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-gray-100 peer-checked:border-green-500 peer-checked:bg-green-50">
                                                <div class="text-center">
                                                    <i class="fas fa-store text-2xl text-gray-600 mb-2"></i>
                                                    <div class="font-medium text-gray-900">{{ __('Pickup') }}</div>
                                                    <div class="text-sm text-gray-500">{{ __('Pick up at restaurant') }}</div>
                                                    <div class="text-sm font-medium text-green-600 mt-1">{{ __('FREE') }}</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Customer Information -->
                                @guest
                                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 rounded mb-6">
                                    <div class="flex items-start justify-between">
                                        <div class="flex">
                                            <i class="fas fa-info-circle mr-2 mt-0.5"></i>
                                            <div>
                                                <p class="font-medium mb-1">New to EatzHub?</p>
                                                <p class="text-sm">We'll automatically create your account to track your orders and save your preferences. No password needed!</p>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <a href="{{ route('register') }}" 
                                               class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-xs font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 hover:border-blue-400 transition duration-200">
                                                <i class="fas fa-user-plus mr-1"></i>
                                                Create Account
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-xs text-blue-600">
                                        <i class="fas fa-shield-alt mr-1"></i>
                                        <strong>Already have an account?</strong> 
                                        <a href="{{ route('login') }}" class="underline hover:text-blue-800">Sign in here</a> 
                                        to use your saved information.
                                    </div>
                                </div>
                                @else
                                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
                                    <div class="flex">
                                        <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                                        <div>
                                            @auth
                                            <p class="font-medium mb-1">Welcome back, {{ Auth::user()->name }}!</p>
                                            <p class="text-sm">You're signed in and ready to order.</p>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                                @endguest
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Full Name') }}</label>
                                        <input type="text" id="name" name="name" 
                                               value="{{ auth()->check() ? auth()->user()->name : old('name') }}"
                                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                    
                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Phone') }}</label>
                                        <input type="tel" id="phone" name="phone" 
                                               value="{{ auth()->check() ? auth()->user()->phone : old('phone') }}"
                                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">
                                        {{ __('Email') }} 
                                        <span class="text-sm text-gray-500 font-normal">(Optional - for order updates)</span>
                                    </label>
                                    <input type="email" id="email" name="email" 
                                           value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                                           placeholder="your-email@example.com">
                                    <p class="mt-1 text-xs text-gray-500">If not provided, we'll create a temporary email for your account</p>
                                </div>
                                
                                <!-- Delivery Address Fields (only for delivery) -->
                                <div id="delivery_address_fields">
                                <div>
                                    <div class="flex justify-between items-center">
                                            <label for="address" class="block text-sm font-medium text-gray-700">{{ __('Delivery Address') }}</label>
                                        <button type="button" id="detect-checkout-location" class="text-sm text-indigo-600 hover:text-indigo-500 flex items-center">
                                            <i class="fas fa-map-marker-alt mr-2"></i> Detect My Location
                                        </button>
                                    </div>
                                        <input type="text" id="address" name="address" 
                                               value="{{ auth()->check() ? auth()->user()->address : old('address') }}"
                                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700">{{ __('City') }}</label>
                                            <input type="text" id="city" name="city" 
                                                   value="{{ auth()->check() ? auth()->user()->city : old('city') }}"
                                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </div>
                                    
                                    <div>
                                        <label for="state" class="block text-sm font-medium text-gray-700">{{ __('State/Province') }}</label>
                                            <input type="text" id="state" name="state" 
                                                   value="{{ auth()->check() ? auth()->user()->state : old('state') }}"
                                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </div>
                                    
                                    <div>
                                        <label for="zip" class="block text-sm font-medium text-gray-700">{{ __('Zip Code') }}</label>
                                            <input type="text" id="zip" name="zip" 
                                                   value="{{ auth()->check() ? auth()->user()->zip_code : old('zip') }}"
                                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Pickup Information (only for pickup) -->
                                <div id="pickup_info" class="hidden bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-blue-900 mb-2">{{ __('Pickup Information') }}</h4>
                                    <p class="text-sm text-blue-700 mb-2">{{ __('Your order will be ready for pickup at the restaurant. We will notify you when it is ready.') }}</p>
                                    <div class="text-sm text-blue-600">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ __('Estimated pickup time: 15-25 minutes') }}
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700">
                                        <span id="notes_label">{{ __('Delivery Instructions (optional)') }}</span>
                                    </label>
                                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                                
                                <h2 class="text-xl font-semibold text-gray-800 mb-4 pt-4 border-t">{{ __('Payment Method') }}</h2>
                                
                                <div class="space-y-4">
                                    <div class="flex items-center">
                                        <input id="payment_method_card" name="payment_method" type="radio" value="card" checked 
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                        <label for="payment_method_card" class="ml-2 block text-sm font-medium text-gray-700">
                                            {{ __('Secure Payment with Credit/Debit Card') }}
                                        </label>
                                    </div>
                                </div>
                                
                                <div id="card_payment_fields" class="space-y-6 mt-4">
                                    <div id="payment-element">
                                        <!-- Stripe Elements se montará aquí -->
                                    </div>
                                    <div id="payment-message" class="hidden p-4 rounded-md"></div>
                                </div>
                                
                                <div class="flex justify-end">
                                    <button type="button" id="checkout-submit-btn" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Continue to Payment') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky top-8">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ __('Order Summary') }}</h2>
                            
                            <div class="space-y-4">
                                @php
                                    $cartItems = Session::get('cart', []);
                                    $subtotal = 0;
                                    $deliveryFee = 4.00; // Fixed value for example
                                    
                                    foreach ($cartItems as $item) {
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        
                                        // Add price adjustments for customizations
                                        if (isset($item['customizations'])) {
                                            foreach ($item['customizations'] as $customization) {
                                                if (isset($customization['price_adjustment'])) {
                                                    $itemTotal += $customization['price_adjustment'] * $item['quantity'];
                                                }
                                            }
                                        }
                                        
                                        $subtotal += $itemTotal;
                                    }
                                    
                                    $total = $subtotal + $deliveryFee;
                                @endphp
                                
                                <div class="space-y-2">
                                    @foreach($cartItems as $item)
                                        <div class="flex justify-between">
                                            <div>
                                                <span class="text-gray-800">{{ $item['name'] }}</span>
                                                <span class="text-gray-600">x{{ $item['quantity'] }}</span>
                                            </div>
                                            <span class="text-gray-800">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                        </div>
                                        
                                        @if(!empty($item['customizations']))
                                            <div class="pl-4 text-sm text-gray-600">
                                                @foreach($item['customizations'] as $customization)
                                                    <div class="flex justify-between">
                                                        <span>
                                                            @if($customization['type'] == 'option')
                                                                {{ $customization['value_name'] }}
                                                            @else
                                                                {{ $customization['ingredient_name'] }}
                                                            @endif
                                                        </span>
                                                        @if($customization['price_adjustment'] != 0)
                                                            <span>${{ number_format($customization['price_adjustment'] * $item['quantity'], 2) }}</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                
                                <div class="border-t pt-4 mt-4" id="fee-breakdown">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">{{ __('Subtotal') }}</span>
                                        <span class="text-gray-800 subtotal-amount">${{ number_format($subtotal, 2) }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between" id="sales-tax-platform-fee">
                                        <span class="text-gray-600">{{ __('Sales Tax & Platform Fee') }}</span>
                                        <span class="text-gray-800" id="sales-tax-platform-fee-amount">$0.00</span>
                                    </div>
                                    
                                    <div class="flex justify-between" id="merchant-fee">
                                        <span class="text-gray-600">{{ __('Merchant Fee') }}</span>
                                        <span class="text-gray-800" id="merchant-fee-amount">$0.00</span>
                                    </div>
                                    
                                    <div class="flex justify-between" id="delivery-fee">
                                        <span class="text-gray-600">{{ __('Delivery Fee') }}</span>
                                        <span class="text-gray-800 delivery-fee-amount" id="delivery-fee-amount">$5.90</span>
                                    </div>
                                    
                                    <div class="border-t pt-3 mt-3">
                                        <div class="flex justify-between mb-2">
                                            <span class="text-gray-600">{{ __('Tip') }}</span>
                                            <span class="text-gray-800" id="tip-amount">$0.00</span>
                                        </div>
                                        
                                        <div class="space-y-2">
                                            <div class="grid grid-cols-4 gap-2">
                                                <button type="button" class="tip-btn bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded text-sm" data-percentage="15">15%</button>
                                                <button type="button" class="tip-btn bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded text-sm" data-percentage="20">20%</button>
                                                <button type="button" class="tip-btn bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded text-sm" data-percentage="25">25%</button>
                                                <button type="button" class="tip-btn bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded text-sm" data-percentage="30">30%</button>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm text-gray-600">$</span>
                                                <input type="number" id="custom-tip" name="tip_amount" min="0" step="0.01" 
                                                       class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                                       placeholder="Custom amount">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-between mt-4 pt-3 border-t font-bold text-lg">
                                        <span>{{ __('Total') }}</span>
                                        <span class="total-amount" id="total-amount">$0.00</span>
                                    </div>
                                </div>
                                
                                <div class="border-t pt-4">
                                    <a href="{{ route('cart.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        {{ __('Back to Cart') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @php
    $googleMapsApiKey = App\Models\Setting::getValue('google_maps_api_key', '');
    $stripePublishableKey = App\Models\Setting::getValue('stripe_publishable_key', '');
    @endphp
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-maps-api-key" content="{{ $googleMapsApiKey }}">
    <meta name="stripe-publishable-key" content="{{ $stripePublishableKey }}">

    <!-- Stripe.js -->
    <script src="https://js.stripe.com/v3/"></script>

    <script src="{{ asset('js/checkout-geolocation.js') }}"></script>
    <script>
        // Variables globales para el checkout
        const restaurantId = {{ $restaurant->id }};
        const subtotal = {{ $subtotal }};
        let currentOrderType = 'delivery';
        let currentTip = 0;
        let currentFees = {};

        function toggleDeliveryFields() {
            const deliveryType = document.querySelector('input[name="delivery_type"]:checked').value;
            const deliveryFields = document.getElementById('delivery_address_fields');
            const pickupInfo = document.getElementById('pickup_info');
            const notesLabel = document.getElementById('notes_label');
            const sectionTitle = document.getElementById('section-title');
            
            currentOrderType = deliveryType;
            
            if (deliveryType === 'delivery') {
                deliveryFields.style.display = 'block';
                pickupInfo.style.display = 'none';
                notesLabel.textContent = '{{ __("Delivery Instructions (optional)") }}';
                sectionTitle.textContent = '{{ __("Delivery Details") }}';
                
                // Make address fields required
                document.getElementById('address').required = true;
                document.getElementById('city').required = true;
                document.getElementById('state').required = true;
                document.getElementById('zip').required = true;
            } else {
                deliveryFields.style.display = 'none';
                pickupInfo.style.display = 'block';
                notesLabel.textContent = '{{ __("Pickup Instructions (optional)") }}';
                sectionTitle.textContent = '{{ __("Pickup Details") }}';
                
                // Remove required from address fields
                document.getElementById('address').required = false;
                document.getElementById('city').required = false;
                document.getElementById('state').required = false;
                document.getElementById('zip').required = false;
            }
            
            // Recalculate fees
            calculateFees();
        }

        // Fee calculation
        function calculateFees() {
            fetch('{{ route("checkout.calculate-fees") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                    subtotal: subtotal,
                    order_type: currentOrderType,
                    restaurant_id: restaurantId,
                    tip_amount: currentTip
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentFees = data.fees;
                    updateFeeDisplay();
                }
            })
            .catch(error => {
                console.error('Error calculating fees:', error);
            });
        }

        // Update fee display
        function updateFeeDisplay() {
            let salesTaxPlatformFee = 0;
            let merchantFee = 0;
            let deliveryFee = 0;
            
            // Extract fees from response
            if (currentFees.fees) {
                currentFees.fees.forEach(fee => {
                    switch (fee.key) {
                        case 'sales_tax_rate':
                        case 'platform_fee_delivery':
                        case 'platform_fee_pickup':
                            salesTaxPlatformFee += fee.amount;
                            break;
                        case 'merchant_fee_rate':
                            merchantFee = fee.amount;
                            break;
                        case 'delivery_fee':
                            deliveryFee = fee.amount;
                            break;
                    }
                });
            }
            
            // Update display
            document.getElementById('sales-tax-platform-fee-amount').textContent = '$' + salesTaxPlatformFee.toFixed(2);
            document.getElementById('merchant-fee-amount').textContent = '$' + merchantFee.toFixed(2);
            document.getElementById('delivery-fee-amount').textContent = '$' + deliveryFee.toFixed(2);
            document.getElementById('tip-amount').textContent = '$' + currentTip.toFixed(2);
            document.getElementById('total-amount').textContent = '$' + (currentFees.total || 0).toFixed(2);
            
            // Update delivery fee display in options
            document.getElementById('delivery-fee-display').textContent = deliveryFee.toFixed(2);
            
            // Show/hide delivery fee row
            const deliveryFeeRow = document.getElementById('delivery-fee');
            deliveryFeeRow.style.display = deliveryFee > 0 ? 'flex' : 'none';
        }

        // Tip handling
        function updateTip(amount) {
            currentTip = amount;
            document.getElementById('custom-tip').value = amount.toFixed(2);
            
            // Update button states
            document.querySelectorAll('.tip-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            });
            
            calculateFees();
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Tip percentage buttons
            document.querySelectorAll('.tip-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const percentage = parseInt(this.dataset.percentage);
                    const tipAmount = (subtotal * percentage) / 100;
                    
                    // Highlight selected button
                    document.querySelectorAll('.tip-btn').forEach(btn => {
                        btn.classList.remove('bg-indigo-600', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    this.classList.remove('bg-gray-100', 'text-gray-700');
                    this.classList.add('bg-indigo-600', 'text-white');
                    
                    updateTip(tipAmount);
                });
            });
            
            // Custom tip input
            const customTipInput = document.getElementById('custom-tip');
            if (customTipInput) {
                customTipInput.addEventListener('input', function() {
                    const tipAmount = parseFloat(this.value) || 0;
                    currentTip = tipAmount;
                    
                    // Clear button selection
                    document.querySelectorAll('.tip-btn').forEach(btn => {
                        btn.classList.remove('bg-indigo-600', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    
                    calculateFees();
                });
            }
            
            // Initialize
            toggleDeliveryFields();
            calculateFees();
            
            // Stripe functionality
            const stripePublishableKey = document.querySelector('meta[name="stripe-publishable-key"]').getAttribute('content');
            
            if (!stripePublishableKey) {
                console.error('Stripe publishable key not found');
                return;
            }
                
            const stripe = Stripe(stripePublishableKey);
            let elements;
            let paymentElement;

            // Inicializar Stripe Elements
            initializeStripeElements();

            function initializeStripeElements() {
                elements = stripe.elements({
                    mode: 'payment',
                    currency: 'usd',
                    amount: Math.round({{ $subtotal }} * 100), // Convertir a centavos
                    locale: 'en', // Forzar idioma inglés
                    paymentMethodCreation: 'manual' // ✅ NECESARIO para usar createPaymentMethod
                });

                paymentElement = elements.create('payment', {
                    layout: 'tabs',
                    defaultValues: {
                        billingDetails: {
                            country: 'US'
                        }
                    }
                });
                paymentElement.mount('#payment-element');
            }

            // Manejar el envío del formulario
            const checkoutSubmitBtn = document.getElementById('checkout-submit-btn');
            if (checkoutSubmitBtn) {
                checkoutSubmitBtn.addEventListener('click', async function(e) {
                    e.preventDefault();
                    
                    // Validar formulario
                    const form = document.getElementById('checkout-form');
                    if (!form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }
                    
                    // ✅ VALIDAR QUE LOS DATOS DE PAGO ESTÉN COMPLETOS
                    const paymentMethod = document.querySelector('input[name="payment_method"]:checked') || 
                                        document.querySelector('input[name="payment_method"]');
                    
                    if (!paymentMethod || paymentMethod.value !== 'card') {
                        alert('Please select a payment method');
                        return;
                    }
                    
                    // Verificar que Stripe Elements esté completo
                    const {error: elementsError} = await elements.submit();
                    if (elementsError) {
                        const messageContainer = document.getElementById('payment-message');
                        messageContainer.textContent = elementsError.message;
                        messageContainer.classList.remove('hidden');
                        return;
                    }
                    
                    // Deshabilitar botón
                    this.disabled = true;
                    this.textContent = '{{ __("Processing...") }}';

                    try {
                        // ✅ CREAR PAYMENT_METHOD CON STRIPE ELEMENTS
                        const {error: paymentMethodError, paymentMethod} = await stripe.createPaymentMethod({
                            elements: elements,
                            params: {
                                billing_details: {
                                    name: document.getElementById('name').value,
                                    email: document.getElementById('email').value,
                                    phone: document.getElementById('phone').value,
                                }
                            }
                        });

                        if (paymentMethodError) {
                            throw new Error('Error creating payment method: ' + paymentMethodError.message);
                        }

                        console.log('Payment method creado:', paymentMethod);

                        // Crear orden pendiente CON payment_method_id
                        const formData = new FormData(form);
                        formData.append('tip_amount', currentTip);
                        formData.append('stripe_payment_method_id', paymentMethod.id); // ✅ ENVIAR PAYMENT METHOD
                        
                        const response = await fetch('{{ route("checkout.create-pending-order") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });

                        const data = await response.json();
                        
                        if (!data.success) {
                            throw new Error(data.error || 'Error creating order');
                        }

                        // ✅ PRE-AUTORIZACIÓN EXITOSA - NO CONFIRMAR PAGO AÚN
                        // El pago se confirmará cuando el restaurante apruebe la orden
                        window.location.href = `${window.location.origin}/orders/confirmation/${data.order_id}`;
                    } catch (error) {
                        console.error('Error:', error);
                        
                        // Mostrar error al usuario
                        const messageContainer = document.getElementById('payment-message');
                        messageContainer.textContent = error.message || '{{ __("An error occurred while processing your order") }}';
                        messageContainer.classList.remove('hidden');
                        
                        // Rehabilitar botón
                        this.disabled = false;
                        this.textContent = '{{ __("Continue to Payment") }}';
                    }
                });
            }
            
            // Email validation and login modal functionality
            let emailCheckTimeout;
            
            // Check email when user types (only if user is not already logged in)
            const emailInput = document.getElementById('email');
            if (emailInput && !@json(auth()->check())) {
                emailInput.addEventListener('input', function() {
                    clearTimeout(emailCheckTimeout);
                    const email = this.value;
                    
                    if (email && email.includes('@')) {
                        emailCheckTimeout = setTimeout(() => {
                            checkEmailExists(email);
                        }, 500);
                    }
                });
            }
            
            async function checkEmailExists(email) {
                try {
                    const response = await fetch('{{ route("checkout.check-email") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ email: email })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success && data.exists) {
                        showLoginModal(email);
                    }
                } catch (error) {
                    console.error('Error checking email:', error);
                }
            }
            
            function showLoginModal(email) {
                const loginEmail = document.getElementById('loginEmail');
                const loginModal = document.getElementById('loginModal');
                if (loginEmail && loginModal) {
                    loginEmail.value = email;
                    loginModal.classList.remove('hidden');
                }
            }
            
            function closeLoginModal() {
                const loginModal = document.getElementById('loginModal');
                const loginError = document.getElementById('loginError');
                const loginPassword = document.getElementById('loginPassword');
                if (loginModal) loginModal.classList.add('hidden');
                if (loginError) loginError.classList.add('hidden');
                if (loginPassword) loginPassword.value = '';
            }
            
            function useDifferentEmail() {
                closeLoginModal();
                const emailInput = document.getElementById('email');
                if (emailInput) emailInput.focus();
            }
            
            // Handle login form submission
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const loginEmail = document.getElementById('loginEmail');
                    const loginPassword = document.getElementById('loginPassword');
                    const errorDiv = document.getElementById('loginError');
                    
                    if (!loginEmail || !loginPassword || !errorDiv) return;
                    
                    const email = loginEmail.value;
                    const password = loginPassword.value;
                    
                    try {
                        const response = await fetch('{{ route("checkout.login") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ email: email, password: password })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            closeLoginModal();
                            // Reload page to update user state
                            window.location.reload();
                        } else {
                            errorDiv.textContent = data.error || 'Login failed';
                            errorDiv.classList.remove('hidden');
                        }
                    } catch (error) {
                        errorDiv.textContent = 'An error occurred during login';
                        errorDiv.classList.remove('hidden');
                    }
                });
            }
            
            // Make functions globally available
            window.showLoginModal = showLoginModal;
            window.closeLoginModal = closeLoginModal;
            window.useDifferentEmail = useDifferentEmail;
        });
    </script>
    
    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Welcome Back!</h3>
                    <button onclick="closeLoginModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        An account with this email already exists. Please login to continue with your order.
                    </p>
                </div>
                
                <form id="loginForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="loginEmail" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-50">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="loginPassword" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div id="loginError" class="hidden text-red-600 text-sm"></div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-md transition duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login & Continue
                        </button>
                        <button type="button" onclick="useDifferentEmail()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-md transition duration-200">
                            <i class="fas fa-edit mr-2"></i>Use Different Email
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout> 