<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\CustomizationGroup;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Mostrar el contenido del carrito
     */
    public function index()
    {
        $cartItems = Session::get('cart', []);
        $subtotal = 0;
        $deliveryFee = 4.00; // Valor fijo para ejemplo, podría ser dinámico
        
        // Cargar información completa de productos
        foreach ($cartItems as $key => $item) {
            try {
                $product = Product::findOrFail($item['product_id']);
                $cartItems[$key]['product'] = $product;
                $subtotal += $product->price * $item['quantity'];
                
                // Sumar ajustes de precio por personalizaciones
                if (isset($item['customizations'])) {
                    foreach ($item['customizations'] as $customization) {
                        if (isset($customization['price_adjustment'])) {
                            $subtotal += $customization['price_adjustment'] * $item['quantity'];
                        }
                    }
                }
            } catch (\Exception $e) {
                // Si el producto ya no existe, eliminarlo del carrito
                unset($cartItems[$key]);
            }
        }
        
        $total = $subtotal + $deliveryFee;
        
        return view('pages.cart', compact('cartItems', 'subtotal', 'deliveryFee', 'total'));
    }
    
    /**
     * Añadir un producto al carrito
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        // Inicializar carrito si no existe
        $cart = Session::get('cart', []);

        // Enforce single-restaurant cart rule
        $clearAndSwitch = (bool) ($request->input('clear_and_switch') ?? false);
        $currentRestaurantId = null;
        $currentRestaurantName = null;
        if (!empty($cart)) {
            // Tomar el primer item para determinar el restaurante del carrito
            $firstItem = reset($cart);
            if (isset($firstItem['restaurant_id'])) {
                $currentRestaurantId = $firstItem['restaurant_id'];
            } elseif (isset($firstItem['product_id'])) {
                try {
                    $firstProduct = Product::with('restaurant')->find($firstItem['product_id']);
                    if ($firstProduct) {
                        $currentRestaurantId = $firstProduct->restaurant_id;
                        $currentRestaurantName = $firstProduct->restaurant ? $firstProduct->restaurant->name : null;
                    }
                } catch (\Exception $e) {
                    // Ignorar errores al resolver el restaurante
                }
            }
        }

        $newRestaurantId = $product->restaurant_id;
        $newRestaurantName = method_exists($product, 'restaurant') ? optional($product->restaurant)->name : null;

        if (!empty($cart) && $currentRestaurantId && $currentRestaurantId !== $newRestaurantId && !$clearAndSwitch) {
            // Rechazar y pedir confirmación para limpiar y cambiar
            $message = 'Your cart contains items from another restaurant. Do you want to clear the cart and add items from this restaurant instead?';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'code' => 'DIFFERENT_RESTAURANT',
                    'message' => $message,
                    'current_restaurant_name' => $currentRestaurantName,
                    'new_restaurant_name' => $newRestaurantName,
                ], 409);
            }
            return redirect()->back()->with('error', $message);
        }

        if (!empty($cart) && $currentRestaurantId && $currentRestaurantId !== $newRestaurantId && $clearAndSwitch) {
            // Limpiar carrito y continuar
            Session::forget('cart');
            $cart = [];
        }
        
        // Crear identificador único para este item (incluyendo personalizaciones)
        $cartItemId = uniqid();
        
        // Calcular precio base del producto
        $basePrice = $product->price;
        
        // Verificar si hay una oferta especial aplicable
        $specialOfferId = $request->input('special_offer_id');
        $appliedOffer = null;
        
        if ($specialOfferId) {
            try {
                $specialOffer = \App\Models\SpecialOffer::findOrFail($specialOfferId);
                
                // Verificar que la oferta está activa y dentro del período válido
                $now = now();
                $isValid = $specialOffer->is_active && 
                           (!$specialOffer->start_date || $specialOffer->start_date <= $now) &&
                           (!$specialOffer->end_date || $specialOffer->end_date >= $now);
                
                // Verificar que la oferta corresponde al restaurante y al producto (si es específica)
                $isApplicable = $specialOffer->restaurant_id == $product->restaurant_id &&
                               (!$specialOffer->product_id || $specialOffer->product_id == $product->id);
                
                if ($isValid && $isApplicable) {
                    // Aplicar descuento
                    if ($specialOffer->discount_amount) {
                        $basePrice = max(0, $basePrice - $specialOffer->discount_amount);
                    }
                    
                    if ($specialOffer->discount_percentage) {
                        $discountAmount = $basePrice * ($specialOffer->discount_percentage / 100);
                        $basePrice = max(0, $basePrice - $discountAmount);
                    }
                    
                    $appliedOffer = [
                        'id' => $specialOffer->id,
                        'title' => $specialOffer->title,
                        'code' => $specialOffer->code,
                        'discount_amount' => $specialOffer->discount_amount,
                        'discount_percentage' => $specialOffer->discount_percentage
                    ];
                }
            } catch (\Exception $e) {
                // Si la oferta no existe o hay algún error, ignorarla
            }
        }
        
        // Datos básicos del item
        $cartItem = [
            'id' => $cartItemId,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'name' => $product->name,
            'price' => $basePrice,
            'original_price' => $product->price, // Guardamos el precio original para referencia
            'image' => $product->image,
            'restaurant_id' => $product->restaurant_id,
            'customizations' => [],
            'special_offer' => $appliedOffer
        ];
        
        // Procesar personalizaciones si el producto es personalizable
        if ($product->is_customizable) {
            $customizations = [];
            $totalCustomizationPrice = 0;
            
            // Procesar opciones seleccionadas (como tamaños, tipos de masa, etc.)
            if ($request->has('options')) {
                foreach ($request->options as $optionId => $valueIds) {
                    $option = ProductOption::find($optionId);
                    if (!$option) continue;
                    
                    // Para opciones con selección múltiple o única
                    $selectedValues = is_array($valueIds) ? $valueIds : [$valueIds];
                    
                    foreach ($selectedValues as $valueId) {
                        $value = ProductOptionValue::find($valueId);
                        if (!$value) continue;
                        
                        $customizations[] = [
                            'type' => 'option',
                            'option_id' => $option->id,
                            'option_name' => $option->name,
                            'value_id' => $value->id,
                            'value_name' => $value->name,
                            'price_adjustment' => $value->price_adjustment
                        ];
                        
                        // Acumular ajuste de precio
                        $totalCustomizationPrice += $value->price_adjustment;
                    }
                }
            }
            
            // Procesar grupos de personalización (como ingredientes, salsas, etc.)
            if ($request->has('groups')) {
                foreach ($request->groups as $groupId => $ingredientIds) {
                    $group = CustomizationGroup::find($groupId);
                    if (!$group) continue;
                    
                    // Para grupos con selección múltiple o única
                    $selectedIngredients = is_array($ingredientIds) ? $ingredientIds : [$ingredientIds];
                    
                    foreach ($selectedIngredients as $ingredientId) {
                        $ingredient = Ingredient::find($ingredientId);
                        if (!$ingredient) continue;
                        
                        $customizations[] = [
                            'type' => 'ingredient',
                            'group_id' => $group->id,
                            'group_name' => $group->name,
                            'ingredient_id' => $ingredient->id,
                            'ingredient_name' => $ingredient->name,
                            'price_adjustment' => $ingredient->price_adjustment
                        ];
                        
                        // Acumular ajuste de precio
                        $totalCustomizationPrice += $ingredient->price_adjustment;
                    }
                }
            }
            
            // Agregar personalizaciones al item
            $cartItem['customizations'] = $customizations;
            // Guardar el precio total por unidad (base + ajustes)
            $cartItem['unit_price'] = $basePrice + $totalCustomizationPrice;
        }
        
        // Agregar item al carrito
        $cart[$cartItemId] = $cartItem;
        
        // Actualizar carrito en sesión
        Session::put('cart', $cart);
        
        // Si es una solicitud AJAX, devolver respuesta JSON
        if ($request->ajax() || $request->wantsJson()) {
            $cartCount = count($cart);
            $subtotal = $this->calculateCartSubtotal($cart);
            
            return response()->json([
                'success' => true, 
                'message' => 'Producto añadido al carrito',
                'cartCount' => $cartCount,
                'subtotal' => $subtotal,
                'item' => $cartItem
            ]);
        }
        
        // Si es una solicitud normal, redirigir
        return redirect()->back()->with('success', 'Product added to cart.');
    }
    
    /**
     * Actualizar cantidad de un item en el carrito
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$request->item_id])) {
            $cart[$request->item_id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
            
            $subtotal = $this->calculateCartSubtotal($cart);
            $cartCount = count($cart);
            
            return response()->json([
                'success' => true, 
                'message' => 'Cantidad actualizada',
                'subtotal' => $subtotal,
                'cartCount' => $cartCount
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Item no encontrado'], 404);
    }
    
    /**
     * Eliminar un item del carrito
     */
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|string',
        ]);
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$request->item_id])) {
            unset($cart[$request->item_id]);
            Session::put('cart', $cart);
            
            // Si es una solicitud AJAX, devolver respuesta JSON
            if ($request->ajax()) {
                $subtotal = $this->calculateCartSubtotal($cart);
                $cartCount = count($cart);
                
                return response()->json([
                    'success' => true, 
                    'message' => 'Producto eliminado del carrito',
                    'subtotal' => $subtotal,
                    'cartCount' => $cartCount
                ]);
            }
            
            return redirect()->back()->with('success', 'Producto eliminado del carrito.');
        }
        
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'No se pudo eliminar el producto'], 404);
        }
        
        return redirect()->back()->with('error', 'No se pudo eliminar el producto del carrito.');
    }
    
    /**
     * Vaciar todo el carrito
     */
    public function clearCart(Request $request)
    {
        Session::forget('cart');
        
        // Si es una solicitud AJAX, devolver respuesta JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => 'Carrito vaciado correctamente',
                'cartCount' => 0,
                'subtotal' => 0
            ]);
        }
        
        return redirect()->back()->with('success', 'Carrito vaciado correctamente.');
    }
    
    /**
     * Calcular el subtotal del carrito
     */
    private function calculateCartSubtotal($cart)
    {
        $subtotal = 0;
        
        foreach ($cart as $item) {
            try {
                $product = Product::findOrFail($item['product_id']);
                $itemSubtotal = $product->price * $item['quantity'];
                
                // Sumar ajustes de precio por personalizaciones
                if (isset($item['customizations'])) {
                    foreach ($item['customizations'] as $customization) {
                        if (isset($customization['price_adjustment'])) {
                            $itemSubtotal += $customization['price_adjustment'] * $item['quantity'];
                        }
                    }
                }
                
                $subtotal += $itemSubtotal;
            } catch (\Exception $e) {
                // Si el producto ya no existe, ignorarlo
                continue;
            }
        }
        
        return number_format($subtotal, 2);
    }
    
    /**
     * Obtener datos para mini-carrito (AJAX)
     */
    public function getMiniCart()
    {
        $cartItems = Session::get('cart', []);
        $cartCount = count($cartItems);
        $cartTotal = 0;
        
        // Calcular total del carrito
        foreach ($cartItems as $item) {
            $itemPrice = isset($item['unit_price']) ? $item['unit_price'] : $item['price'];
            $cartTotal += $itemPrice * $item['quantity'];
        }
        
        // Generar HTML para el mini-carrito
        $html = view('partials.mini-cart', compact('cartItems', 'cartTotal'))->render();
        
        return response()->json([
            'success' => true,
            'cartCount' => $cartCount,
            'cartTotal' => number_format($cartTotal, 2),
            'html' => $html
        ]);
    }
} 