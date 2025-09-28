<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FeeSetting;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Events\NewOrder;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page
     */
    public function index()
    {
        $cartItems = Session::get('cart', []);
        
        // If cart is empty, redirect to cart
        if (count($cartItems) === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        // Load complete product information
        foreach ($cartItems as $key => $item) {
            try {
                $product = Product::findOrFail($item['product_id']);
                $cartItems[$key]['product'] = $product;
            } catch (\Exception $e) {
                // If product no longer exists, remove it from cart
                unset($cartItems[$key]);
            }
        }
        
        // Calculate subtotal
        $subtotal = $this->calculateSubtotal($cartItems);
        
        // Get restaurant to check for custom fees
        $firstItem = reset($cartItems);
        $product = Product::findOrFail($firstItem['product_id']);
        $restaurant = Restaurant::findOrFail($product->restaurant_id);
        
        // Calculate fees for both delivery and pickup to show in UI
        $deliveryFees = $this->calculateOrderFees($restaurant, $subtotal, 'delivery');
        $pickupFees = $this->calculateOrderFees($restaurant, $subtotal, 'pickup');
        
        return view('pages.checkout', compact('cartItems', 'subtotal', 'deliveryFees', 'pickupFees', 'restaurant'));
    }
    
    /**
     * Calculate order fees for a specific delivery type
     */
    private function calculateOrderFees($restaurant, $subtotal, $orderType)
    {
        // Use restaurant-specific fees if available, otherwise use global fees
        if ($restaurant->feeSettings()->exists()) {
            return $restaurant->calculateOrderFees($subtotal, $orderType);
        } else {
            return FeeSetting::calculateOrderFees($subtotal, $orderType);
        }
    }
    
    /**
     * API endpoint to calculate fees dynamically
     */
    public function calculateFees(Request $request)
    {
        try {
            $request->validate([
                'subtotal' => 'required|numeric|min:0',
                'order_type' => 'required|in:delivery,pickup',
                'restaurant_id' => 'required|exists:restaurants,id',
                'tip_amount' => 'nullable|numeric|min:0'
            ]);
            
            $restaurant = Restaurant::findOrFail($request->restaurant_id);
            $subtotal = $request->subtotal;
            $orderType = $request->order_type;
            $tipAmount = $request->tip_amount ?? 0;
            
            $feeCalculation = $this->calculateOrderFees($restaurant, $subtotal, $orderType);
            
            // Add tip to the calculation
            $feeCalculation['tip_amount'] = $tipAmount;
            $feeCalculation['total'] = $feeCalculation['total'] + $tipAmount;
            
            return response()->json([
                'success' => true,
                'fees' => $feeCalculation
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Process the order
     */
    public function processOrder(Request $request)
    {
        try {
            // Validate form data
            $rules = [
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'delivery_type' => 'required|in:delivery,pickup',
                'notes' => 'nullable|string|max:1000',
                'payment_method' => 'required|string',
                'tip_amount' => 'nullable|numeric|min:0',
            ];
            
            // Add address validation only for delivery
            if ($request->delivery_type === 'delivery') {
                $rules = array_merge($rules, [
                    'address' => 'required|string|max:255',
                    'city' => 'required|string|max:100',
                    'state' => 'required|string|max:100',
                    'zip' => 'required|string|max:20',
                ]);
            }
            
            $request->validate($rules);

            $cartItems = Session::get('cart', []);
            
            if (count($cartItems) === 0) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty');
            }

            // Calculate totals using centralized fee system
            $subtotal = $this->calculateSubtotal($cartItems);
            
            // Get restaurant to check for custom fees
            $firstItem = reset($cartItems);
            $product = Product::findOrFail($firstItem['product_id']);
            $restaurant = Restaurant::findOrFail($product->restaurant_id);
            
            // Calculate fees
            $feeCalculation = $this->calculateOrderFees($restaurant, $subtotal, $request->delivery_type);
            
            // Extract fee amounts from calculation
            $taxAmount = 0;
            $platformFee = 0;
            $deliveryFee = 0;
            $merchantFee = 0;
            
            foreach ($feeCalculation['fees'] as $fee) {
                switch ($fee['key']) {
                    case 'sales_tax_rate':
                        $taxAmount = $fee['amount'];
                        break;
                    case 'platform_fee_delivery':
                    case 'platform_fee_pickup':
                        $platformFee = $fee['amount'];
                        break;
                    case 'delivery_fee':
                        $deliveryFee = $fee['amount'];
                        break;
                    case 'merchant_fee_rate':
                        $merchantFee = $fee['amount'];
                        break;
                }
            }
            
            $tipAmount = $request->tip_amount ?? 0;
            $totalAmount = $feeCalculation['total'] + $tipAmount;
            $restaurantId = $restaurant->id;
            
            // Generate order number
            $orderNumber = 'ORD-' . strtoupper(substr(uniqid(), -8));
            
            DB::beginTransaction();
            
            // Create the order
            $order = new Order();
            $order->order_number = $orderNumber;
            $order->restaurant_id = $restaurantId;
            
            // Asegurarnos que siempre hay un usuario asignado al pedido
            if (Auth::check()) {
                $order->user_id = Auth::id();
            } else {
                // Crear cuenta automáticamente para el cliente
                $user = $this->createCustomerAccount($request);
                if ($user) {
                    Auth::login($user);
                    $order->user_id = $user->id;
                } else {
                    return back()->with('error', 'Unable to create customer account. Please try again.');
                }
            }
            
            $order->status = 'awaiting_approval';
            $order->delivery_type = $request->delivery_type;
            
            // Set delivery address only for delivery orders
            if ($request->delivery_type === 'delivery') {
                $order->delivery_address = $request->address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->zip;
            } else {
                $order->delivery_address = null; // Pickup orders don't need delivery address
            }
            
            $order->subtotal = $subtotal;
            $order->tax_amount = $taxAmount;
            $order->commission_amount = 0; // Will be calculated later
            $order->discount_amount = 0;
            $order->tip_amount = $tipAmount;
            $order->platform_fee = $platformFee;
            $order->delivery_fee = $deliveryFee;
            $order->merchant_fee = $merchantFee;
            $order->total_amount = $totalAmount;
            $order->commission_rate = 0; // Will be calculated later
            $order->payment_method = $request->payment_method;
            $order->payment_status = 'pending';
            $order->payment_authorized = false;
            $order->notes = $request->notes;
            $order->save();
            
            // Create order items
            foreach ($cartItems as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['product_id'];
                $orderItem->quantity = $item['quantity'];
                $orderItem->unit_price = $item['price'];
                $orderItem->total_price = $item['price'] * $item['quantity'];
                $orderItem->special_instructions = isset($item['special_instructions']) ? $item['special_instructions'] : null;
                $orderItem->customizations = isset($item['customizations']) ? $item['customizations'] : null;
                $orderItem->options = null; // This field is not being used
                $orderItem->save();
            }
            
            // Clear the cart
            Session::forget('cart');
            
            DB::commit();
            
            // Disparar el evento de nuevo pedido directamente después de crear el pedido
            try {
                event(new NewOrder($order));
                Log::info('Evento NewOrder disparado manualmente desde CheckoutController', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number
                ]);
            } catch (\Exception $e) {
                Log::error('Error al disparar evento NewOrder desde CheckoutController', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            
            // Redirect to confirmation page
            return redirect()->route('orders.confirmation', ['order' => $order->id])
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            \Illuminate\Support\Facades\Log::error('Error al procesar pedido: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'An error occurred while processing your order: ' . $e->getMessage());
        }
    }
    
    /**
     * Display order confirmation page
     */
    public function confirmation($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        
        return view('pages.order-confirmation', compact('order'));
    }
    
    /**
     * Create a pending order for Stripe payment processing
     */
    public function createPendingOrder(Request $request)
    {
        try {
            // Validate form data
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'delivery_type' => 'required|in:delivery,pickup',
                'notes' => 'nullable|string|max:1000',
                'tip_amount' => 'nullable|numeric|min:0',
                'payment_method' => 'required|in:card,cash',
            ];
            
            // Add address validation only for delivery
            if ($request->delivery_type === 'delivery') {
                $rules = array_merge($rules, [
                    'address' => 'required|string|max:255',
                    'city' => 'required|string|max:100',
                    'state' => 'required|string|max:100',
                    'zip' => 'required|string|max:20',
                ]);
            }
            
            $request->validate($rules);
            
            $cartItems = Session::get('cart', []);
            
            if (count($cartItems) === 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cart is empty'
                ], 400);
            }
            
            // Calculate totals using centralized fee system
            $subtotal = $this->calculateSubtotal($cartItems);
            
            // Get restaurant
            $firstItem = reset($cartItems);
            $product = Product::findOrFail($firstItem['product_id']);
            $restaurant = Restaurant::findOrFail($product->restaurant_id);
            
            // Calculate fees
            $feeCalculation = $this->calculateOrderFees($restaurant, $subtotal, $request->delivery_type);
            
            // Extract fee amounts from calculation
            $taxAmount = 0;
            $platformFee = 0;
            $deliveryFee = 0;
            $merchantFee = 0;
            
            foreach ($feeCalculation['fees'] as $fee) {
                switch ($fee['key']) {
                    case 'sales_tax_rate':
                        $taxAmount = $fee['amount'];
                        break;
                    case 'platform_fee_delivery':
                    case 'platform_fee_pickup':
                        $platformFee = $fee['amount'];
                        break;
                    case 'delivery_fee':
                        $deliveryFee = $fee['amount'];
                        break;
                    case 'merchant_fee_rate':
                        $merchantFee = $fee['amount'];
                        break;
                }
            }
            
            $tipAmount = $request->tip_amount ?? 0;
            $totalAmount = $feeCalculation['total'] + $tipAmount;
            $restaurantId = $restaurant->id;
            
            // Generate order number
            $orderNumber = 'ORD-' . strtoupper(substr(uniqid(), -8));
            
            DB::beginTransaction();
            
            // Create pending order
            $order = new Order();
            $order->order_number = $orderNumber;
            $order->restaurant_id = $restaurantId;
            
            // Asegurar que hay usuario para el pedido
            if (Auth::check()) {
                $order->user_id = Auth::id();
            } else {
                // Crear cuenta automáticamente para el cliente
                $user = $this->createCustomerAccount($request);
                if ($user) {
                    Auth::login($user);
                    $order->user_id = $user->id;
                } else {
                    return response()->json(['success' => false, 'error' => 'Unable to create customer account'], 400);
                }
            }
            $order->status = 'awaiting_approval';
            $order->delivery_type = $request->delivery_type;
            
            // Set delivery address only for delivery orders
            if ($request->delivery_type === 'delivery') {
                $order->delivery_address = $request->address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->zip;
            } else {
                $order->delivery_address = null;
            }
            
            $order->subtotal = $subtotal;
            $order->tax_amount = $taxAmount;
            $order->commission_amount = 0;
            $order->discount_amount = 0;
            $order->tip_amount = $tipAmount;
            $order->platform_fee = $platformFee;
            $order->delivery_fee = $deliveryFee;
            $order->merchant_fee = $merchantFee;
            $order->total_amount = $totalAmount;
            $order->commission_rate = 0;
            $order->payment_method = 'card';
            $order->payment_status = 'pending';
            $order->notes = $request->notes;
            $order->save();
            
            // Create order items
            foreach ($cartItems as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['product_id'];
                $orderItem->quantity = $item['quantity'];
                $orderItem->unit_price = $item['price'];
                $orderItem->total_price = $item['price'] * $item['quantity'];
                $orderItem->special_instructions = $item['special_instructions'] ?? null;
                $orderItem->customizations = $item['customizations'] ?? null;
                $orderItem->save();
            }
            
            // ✅ CREAR PRE-AUTORIZACIÓN PARA VALIDAR LA TARJETA
            try {
                $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
                
                if (!$stripeSecretKey) {
                    $stripeSecretKey = config('services.stripe.secret');
                }
                
                if (!$stripeSecretKey) {
                    throw new \Exception('Stripe secret key not configured');
                }
                
                $stripe = new \Stripe\StripeClient($stripeSecretKey);
                
                                 // ✅ CREAR PAYMENTINTENT CON LA TARJETA REAL DEL CLIENTE
                 $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
                 if (!$stripeSecretKey) {
                     $stripeSecretKey = config('services.stripe.secret');
                 }
                 $stripe = new \Stripe\StripeClient($stripeSecretKey);
                 
                 // ✅ DEBUG: Ver qué datos llegan del frontend
                 \Log::info("Datos recibidos en createPendingOrder", [
                     'stripe_payment_method_id' => $request->stripe_payment_method_id,
                     'payment_method' => $request->payment_method,
                     'all_request_data' => $request->all()
                 ]);
                 
                 // Verificar que tenemos el payment_method del cliente
                 $paymentMethodId = $request->stripe_payment_method_id;
                 if (!$paymentMethodId) {
                     \Log::error("FALTA payment_method_id", [
                         'request_keys' => array_keys($request->all())
                     ]);
                     throw new \Exception('Payment method is required - no stripe_payment_method_id received');
                 }
                 
                 \Log::info("Creando PaymentIntent con tarjeta real del cliente", [
                     'order_id' => $order->id,
                     'payment_method_id' => $paymentMethodId,
                     'amount' => $totalAmount
                 ]);
                 
                 // Crear PaymentIntent con la tarjeta real del cliente
                 $paymentIntent = $stripe->paymentIntents->create([
                     'amount' => (int)($totalAmount * 100),
                     'currency' => 'usd',
                     'payment_method' => $paymentMethodId, // ✅ TARJETA REAL DEL CLIENTE
                     'capture_method' => 'manual', // No cobrar hasta que restaurante apruebe
                     'confirmation_method' => 'manual',
                     'metadata' => [
                         'order_id' => $order->id,
                         'order_number' => $order->order_number,
                         'restaurant_id' => $restaurantId
                     ]
                 ]);
                 
                 // Actualizar la orden con el PaymentIntent real
                 $order->stripe_payment_intent_id = $paymentIntent->id;
                 $order->payment_status = 'pending';
                 $order->save();
                
                DB::commit();
                
                // Disparar evento de nuevo pedido
                try {
                    event(new NewOrder($order));
                    Log::info('Evento NewOrder disparado desde createPendingOrder', [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'payment_intent_id' => $order->stripe_payment_intent_id
                    ]);
                } catch (\Exception $e) {
                    Log::error('Error al disparar evento NewOrder desde createPendingOrder', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
                
                return response()->json([
                    'success' => true,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'total_amount' => $totalAmount,
                    'payment_intent_id' => $order->stripe_payment_intent_id,
                    'message' => 'Order created successfully. Waiting for restaurant approval.'
                ]);
                
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Error creating pre-authorization: ' . $e->getMessage());
                
                return response()->json([
                    'success' => false,
                    'error' => 'Payment validation failed: ' . $e->getMessage()
                ], 400);
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating pending order: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Error creating order'
            ], 500);
        }
    }
    
    /**
     * Calculate cart subtotal
     */
    private function calculateSubtotal($cartItems)
    {
        $subtotal = 0;
        
        foreach ($cartItems as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            
            // Add price adjustments from customizations
            if (isset($item['customizations'])) {
                foreach ($item['customizations'] as $customization) {
                    if (isset($customization['price_adjustment'])) {
                        $itemTotal += $customization['price_adjustment'] * $item['quantity'];
                    }
                }
            }
            
            $subtotal += $itemTotal;
        }
        
        return $subtotal;
    }
    
    /**
     * Check if email exists
     */
    public function checkEmail(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email'
            ]);
            
            $email = $request->email;
            $user = User::where('email', $email)->first();
            
            return response()->json([
                'success' => true,
                'exists' => $user ? true : false,
                'message' => $user ? 'Email already registered. Please login to continue.' : 'Email available for new account.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error checking email'
            ], 500);
        }
    }
    
    /**
     * Login user during checkout
     */
    public function loginDuringCheckout(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);
            
            $credentials = $request->only('email', 'password');
            
            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                
                // Verificar que es un customer
                if ($user->role !== 'customer') {
                    Auth::logout();
                    return response()->json([
                        'success' => false,
                        'error' => 'Invalid account type for checkout'
                    ], 400);
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid credentials'
                ], 400);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error during login'
            ], 500);
        }
    }
    
    /**
     * Create a customer account automatically during checkout
     */
    private function createCustomerAccount(Request $request)
    {
        try {
            // Use email from form
            $email = $request->email;
            
            if (!$email) {
                Log::error('No email provided for customer account creation');
                return null;
            }
            
            // Check if user already exists with this email
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                Log::info('User already exists, returning existing user', [
                    'user_id' => $existingUser->id,
                    'email' => $existingUser->email
                ]);
                return $existingUser;
            }
            
            // Generate a secure password
            $password = $this->generateSecurePassword();
            
            // Create new customer account
            $user = User::create([
                'name' => $request->name,
                'email' => $email,
                'phone' => $request->phone,
                'password' => Hash::make($password),
                'role' => 'customer',
                'email_verified_at' => now(), // Auto-verify for seamless checkout
            ]);
            
            Log::info('Customer account created automatically during checkout', [
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name
            ]);
            
            // TODO: Send welcome email with password (optional)
            // $this->sendWelcomeEmail($user, $password);
            
            return $user;
            
        } catch (\Exception $e) {
            Log::error('Error creating customer account: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Generate a secure password for new customers
     */
    private function generateSecurePassword()
    {
        // Generate a random 8-character password
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        
        for ($i = 0; $i < 8; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
} 