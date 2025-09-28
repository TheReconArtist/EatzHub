<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\FeeSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Obtener carrito del usuario
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            
            $cart = Cart::with(['restaurant', 'items.product'])
                ->where('user_id', $user->id)
                ->first();

            if (!$cart) {
                return response()->json([
                    'success' => true,
                    'cart' => null,
                    'summary' => [
                        'items_count' => 0,
                        'subtotal' => 0,
                        'total_amount' => 0,
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'cart' => $this->transformCart($cart),
                'summary' => $this->calculateCartSummary($cart)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener carrito: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Agregar producto al carrito
     */
    public function addItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'special_instructions' => 'nullable|string|max:500',
            'customizations' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = $request->user();
            $product = Product::with('restaurant')->findOrFail($request->product_id);

            // Verificar que el producto esté activo
            if (!$product->is_active || !$product->restaurant->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no disponible'
                ], 400);
            }

            // Obtener o crear carrito
            $cart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                ['restaurant_id' => $product->restaurant_id]
            );

            // Verificar que el producto sea del mismo restaurante
            if ($cart->restaurant_id !== $product->restaurant_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes agregar productos de diferentes restaurantes. ¿Deseas limpiar el carrito y agregar este producto?',
                    'different_restaurant' => true,
                    'current_restaurant' => [
                        'id' => $cart->restaurant_id,
                        'name' => $cart->restaurant->name ?? 'Restaurante actual'
                    ],
                    'new_restaurant' => [
                        'id' => $product->restaurant_id,
                        'name' => $product->restaurant->name
                    ]
                ], 400);
            }

            // Buscar si el item ya existe en el carrito
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)
                ->where('special_instructions', $request->special_instructions)
                ->where('customizations', json_encode($request->customizations ?? []))
                ->first();

            if ($existingItem) {
                // Actualizar cantidad del item existente
                $existingItem->quantity += $request->quantity;
                $existingItem->total_price = $existingItem->quantity * $product->price;
                $existingItem->save();
                $cartItem = $existingItem;
            } else {
                // Crear nuevo item
                $cartItem = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                    'unit_price' => $product->price,
                    'total_price' => $product->price * $request->quantity,
                    'special_instructions' => $request->special_instructions,
                    'customizations' => json_encode($request->customizations ?? []),
                ]);
            }

            DB::commit();

            // Recargar carrito con relaciones
            $cart->load(['restaurant', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'Producto agregado al carrito',
                'cart' => $this->transformCart($cart),
                'summary' => $this->calculateCartSummary($cart)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar producto: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar cantidad de un item del carrito
     */
    public function updateItem(Request $request, $itemId)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();
            
            $cartItem = CartItem::whereHas('cart', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->findOrFail($itemId);

            $cartItem->quantity = $request->quantity;
            $cartItem->total_price = $cartItem->quantity * $cartItem->unit_price;
            $cartItem->save();

            // Recargar carrito
            $cart = $cartItem->cart->load(['restaurant', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'Cantidad actualizada',
                'cart' => $this->transformCart($cart),
                'summary' => $this->calculateCartSummary($cart)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar item del carrito
     */
    public function removeItem(Request $request, $itemId)
    {
        try {
            $user = $request->user();
            
            $cartItem = CartItem::whereHas('cart', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->findOrFail($itemId);

            $cart = $cartItem->cart;
            $cartItem->delete();

            // Si no quedan items, eliminar el carrito
            if ($cart->items()->count() === 0) {
                $cart->delete();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Item eliminado del carrito',
                    'cart' => null,
                    'summary' => [
                        'items_count' => 0,
                        'subtotal' => 0,
                        'total_amount' => 0,
                    ]
                ]);
            }

            // Recargar carrito
            $cart->load(['restaurant', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'Item eliminado del carrito',
                'cart' => $this->transformCart($cart),
                'summary' => $this->calculateCartSummary($cart)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Limpiar carrito completo
     */
    public function clear(Request $request)
    {
        try {
            $user = $request->user();
            
            $cart = Cart::where('user_id', $user->id)->first();
            
            if ($cart) {
                $cart->items()->delete();
                $cart->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Carrito limpiado',
                'cart' => null,
                'summary' => [
                    'items_count' => 0,
                    'subtotal' => 0,
                    'total_amount' => 0,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al limpiar carrito: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar restaurante (limpiar carrito y agregar nuevo producto)
     */
    public function changeRestaurant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'special_instructions' => 'nullable|string|max:500',
            'customizations' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = $request->user();
            $product = Product::with('restaurant')->findOrFail($request->product_id);

            // Limpiar carrito actual
            $existingCart = Cart::where('user_id', $user->id)->first();
            if ($existingCart) {
                $existingCart->items()->delete();
                $existingCart->delete();
            }

            // Crear nuevo carrito con el producto
            $cart = Cart::create([
                'user_id' => $user->id,
                'restaurant_id' => $product->restaurant_id,
            ]);

            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
                'total_price' => $product->price * $request->quantity,
                'special_instructions' => $request->special_instructions,
                'customizations' => json_encode($request->customizations ?? []),
            ]);

            DB::commit();

            // Recargar carrito
            $cart->load(['restaurant', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'Carrito actualizado con nuevo restaurante',
                'cart' => $this->transformCart($cart),
                'summary' => $this->calculateCartSummary($cart)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar restaurante: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Transformar carrito para respuesta API
     */
    private function transformCart($cart)
    {
        return [
            'id' => $cart->id,
            'restaurant' => [
                'id' => $cart->restaurant->id,
                'name' => $cart->restaurant->name,
                'logo' => $cart->restaurant->logo ? asset('storage/' . $cart->restaurant->logo) : null,
                'is_open' => $cart->restaurant->isOpen(),
                'delivery_radius' => (float) $cart->restaurant->delivery_radius,
            ],
            'items' => $cart->items->map(function($item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'total_price' => (float) $item->total_price,
                    'special_instructions' => $item->special_instructions,
                    'customizations' => $item->customizations ? json_decode($item->customizations, true) : null,
                    'product' => [
                        'id' => $item->product->id,
                        'name' => $item->product->name,
                        'description' => $item->product->description,
                        'image' => $item->product->image ? asset('storage/' . $item->product->image) : null,
                        'price' => (float) $item->product->price,
                    ]
                ];
            }),
            'created_at' => $cart->created_at,
            'updated_at' => $cart->updated_at,
        ];
    }

    /**
     * Calcular resumen del carrito
     */
    private function calculateCartSummary($cart)
    {
        $itemsCount = $cart->items->sum('quantity');
        $subtotal = $cart->items->sum('total_price');
        
        // Calcular tarifas (asumiendo delivery por defecto)
        $feeCalculation = FeeSetting::calculateOrderFees($subtotal, 'delivery', 0);

        return [
            'items_count' => $itemsCount,
            'subtotal' => (float) $subtotal,
            'tax_amount' => (float) $feeCalculation['tax_amount'],
            'platform_fee' => (float) $feeCalculation['platform_fee'],
            'delivery_fee' => (float) $feeCalculation['delivery_fee'],
            'total_amount' => (float) $feeCalculation['total_amount'],
        ];
    }
} 