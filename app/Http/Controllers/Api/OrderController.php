<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\FeeSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Crear nueva orden
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'restaurant_id' => 'required|exists:restaurants,id',
            'delivery_type' => 'required|in:delivery,pickup',
            'delivery_address' => 'required_if:delivery_type,delivery|string|max:500',
            'delivery_latitude' => 'nullable|numeric',
            'delivery_longitude' => 'nullable|numeric',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.special_instructions' => 'nullable|string|max:500',
            'items.*.customizations' => 'nullable|array',
            'tip_amount' => 'nullable|numeric|min:0',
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
            $restaurant = Restaurant::findOrFail($request->restaurant_id);

            // Verificar que el restaurante esté activo y abierto
            if (!$restaurant->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'El restaurante no está disponible'
                ], 400);
            }

            if (!$restaurant->isOpen()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El restaurante está cerrado'
                ], 400);
            }

            // Calcular subtotal y validar productos
            $subtotal = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('restaurant_id', $request->restaurant_id)
                    ->where('is_active', true)
                    ->first();

                if (!$product) {
                    return response()->json([
                        'success' => false,
                        'message' => "Producto con ID {$item['product_id']} no disponible"
                    ], 400);
                }

                $itemTotal = $product->price * $item['quantity'];
                $subtotal += $itemTotal;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $itemTotal,
                    'special_instructions' => $item['special_instructions'] ?? null,
                    'customizations' => $item['customizations'] ?? null,
                ];
            }

            // Calcular tarifas
            $tipAmount = $request->tip_amount ?? 0;
            $feeCalculation = FeeSetting::calculateOrderFees($subtotal, $request->delivery_type, $tipAmount);

            // Crear la orden
            $order = Order::create([
                'user_id' => $user->id,
                'restaurant_id' => $request->restaurant_id,
                'order_number' => 'ORD-' . time() . '-' . rand(1000, 9999),
                'status' => 'pending',
                'delivery_type' => $request->delivery_type,
                'delivery_address' => $request->delivery_address,
                'delivery_latitude' => $request->delivery_latitude,
                'delivery_longitude' => $request->delivery_longitude,
                'notes' => $request->notes,
                'subtotal' => $subtotal,
                'tax_amount' => $feeCalculation['tax_amount'],
                'platform_fee' => $feeCalculation['platform_fee'],
                'delivery_fee' => $feeCalculation['delivery_fee'],
                'tip_amount' => $tipAmount,
                'total_amount' => $feeCalculation['total_amount'],
                'payment_status' => 'pending',
                'payment_authorized' => false,
            ]);

            // Crear items de la orden
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'special_instructions' => $item['special_instructions'],
                    'customizations' => $item['customizations'] ? json_encode($item['customizations']) : null,
                ]);
            }

            DB::commit();

            // Cargar la orden con sus relaciones
            $order->load(['restaurant', 'items.product', 'user']);

            return response()->json([
                'success' => true,
                'message' => 'Orden creada exitosamente',
                'order' => $this->transformOrder($order)
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la orden: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de órdenes del usuario
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            
            $query = Order::with(['restaurant', 'items.product'])
                ->where('user_id', $user->id);

            // Filtros
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('restaurant_id')) {
                $query->where('restaurant_id', $request->restaurant_id);
            }

            $perPage = $request->per_page ?? 15;
            $orders = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $transformedOrders = $orders->getCollection()->map(function($order) {
                return $this->transformOrder($order);
            });

            return response()->json([
                'success' => true,
                'orders' => $transformedOrders,
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'last_page' => $orders->lastPage(),
                    'has_more' => $orders->hasMorePages(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener órdenes: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener detalles de una orden específica
     */
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            $order = Order::with(['restaurant', 'items.product', 'user'])
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'order' => $this->transformOrder($order)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Orden no encontrada'
            ], 404);
        }
    }

    /**
     * Cancelar una orden
     */
    public function cancel(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            $order = Order::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Solo se pueden cancelar órdenes pendientes o confirmadas
            if (!in_array($order->status, ['pending', 'confirmed'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede cancelar esta orden en su estado actual'
                ], 400);
            }

            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason ?? 'Cancelado por el cliente'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Orden cancelada exitosamente',
                'order' => $this->transformOrder($order->fresh(['restaurant', 'items.product']))
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cancelar la orden: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tracking de una orden
     */
    public function track(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            $order = Order::with(['restaurant'])
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $trackingInfo = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'estimated_delivery_time' => $order->estimated_delivery_time,
                'delivery_type' => $order->delivery_type,
                'restaurant' => [
                    'name' => $order->restaurant->name,
                    'phone' => $order->restaurant->phone,
                    'address' => $order->restaurant->address,
                ],
                'timeline' => [
                    [
                        'status' => 'pending',
                        'title' => 'Orden recibida',
                        'description' => 'Tu orden ha sido recibida y está siendo procesada',
                        'completed' => true,
                        'timestamp' => $order->created_at,
                    ],
                    [
                        'status' => 'confirmed',
                        'title' => 'Orden confirmada',
                        'description' => 'El restaurante ha confirmado tu orden',
                        'completed' => in_array($order->status, ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered']),
                        'timestamp' => $order->confirmed_at,
                    ],
                    [
                        'status' => 'preparing',
                        'title' => 'Preparando',
                        'description' => 'Tu orden está siendo preparada',
                        'completed' => in_array($order->status, ['preparing', 'ready', 'out_for_delivery', 'delivered']),
                        'timestamp' => $order->preparing_at,
                    ],
                    [
                        'status' => 'ready',
                        'title' => $order->delivery_type === 'pickup' ? 'Lista para recoger' : 'Lista para entrega',
                        'description' => $order->delivery_type === 'pickup' ? 'Tu orden está lista para recoger' : 'Tu orden está lista para ser entregada',
                        'completed' => in_array($order->status, ['ready', 'out_for_delivery', 'delivered']),
                        'timestamp' => $order->ready_at,
                    ],
                ]
            ];

            // Agregar paso de entrega solo si es delivery
            if ($order->delivery_type === 'delivery') {
                $trackingInfo['timeline'][] = [
                    'status' => 'out_for_delivery',
                    'title' => 'En camino',
                    'description' => 'Tu orden está en camino',
                    'completed' => in_array($order->status, ['out_for_delivery', 'delivered']),
                    'timestamp' => $order->out_for_delivery_at,
                ];
            }

            $trackingInfo['timeline'][] = [
                'status' => 'delivered',
                'title' => $order->delivery_type === 'pickup' ? 'Recogida' : 'Entregada',
                'description' => $order->delivery_type === 'pickup' ? 'Orden recogida exitosamente' : 'Orden entregada exitosamente',
                'completed' => $order->status === 'delivered',
                'timestamp' => $order->delivered_at,
            ];

            return response()->json([
                'success' => true,
                'tracking' => $trackingInfo
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Orden no encontrada'
            ], 404);
        }
    }

    /**
     * Transformar orden para respuesta API
     */
    private function transformOrder($order)
    {
        $orderData = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'delivery_type' => $order->delivery_type,
            'delivery_address' => $order->delivery_address,
            'notes' => $order->notes,
            'subtotal' => (float) $order->subtotal,
            'tax_amount' => (float) $order->tax_amount,
            'platform_fee' => (float) $order->platform_fee,
            'delivery_fee' => (float) $order->delivery_fee,
            'tip_amount' => (float) $order->tip_amount,
            'total_amount' => (float) $order->total_amount,
            'payment_status' => $order->payment_status,
            'estimated_delivery_time' => $order->estimated_delivery_time,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
            'restaurant' => [
                'id' => $order->restaurant->id,
                'name' => $order->restaurant->name,
                'phone' => $order->restaurant->phone,
                'address' => $order->restaurant->address,
                'logo' => $order->restaurant->logo ? asset('storage/' . $order->restaurant->logo) : null,
            ],
            'items' => $order->items->map(function($item) {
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
                    ]
                ];
            })
        ];

        // Agregar información de Shipday si está disponible
        if ($order->delivery_type === 'delivery') {
            $orderData['shipday'] = [
                'order_id' => $order->shipday_order_id,
                'status' => $order->shipday_status,
                'tracking_url' => $order->shipday_tracking_url,
                'carrier_name' => $order->shipday_carrier_name,
                'carrier_id' => $order->shipday_carrier_id,
                'pickup_time' => $order->shipday_pickup_time,
                'delivery_time' => $order->shipday_delivery_time,
                'fee' => $order->shipday_fee ? (float) $order->shipday_fee : null,
                'is_dispatched' => !empty($order->shipday_order_id),
                'tracking_available' => !empty($order->shipday_tracking_url)
            ];
        }

        return $orderData;
    }
} 