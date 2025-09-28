<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ShipdaySettingsController extends Controller
{
    /**
     * Display Shipday settings page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Si no existe un token para el webhook, creamos uno automáticamente
        $webhookToken = Setting::getValue('shipday_webhook_token', '');
        if (empty($webhookToken)) {
            $webhookToken = Str::random(32);
            Setting::setValue('shipday_webhook_token', $webhookToken, 'shipday');
            Cache::forget('setting_shipday_webhook_token');
        }
        // Cargar últimas órdenes elegibles de delivery para autocompletar (las más recientes)
        $allowedStatuses = config('shipday.allowed_statuses', ['processing','ready_for_pickup']);
        $allowedPayments = config('shipday.allowed_payment_statuses', ['paid','authorized']);

        $recentOrders = \App\Models\Order::with(['restaurant','user'])
            ->where('delivery_type', 'delivery')
            ->whereIn('status', $allowedStatuses)
            ->where(function($q) use ($allowedPayments) {
                $q->whereNull('payment_status')
                  ->orWhereIn('payment_status', $allowedPayments);
            })
            ->latest('created_at')
            ->limit(30)
            ->get();
        
        return view('admin.settings.shipday', compact('recentOrders'));
    }
    
    /**
     * Update Shipday settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'shipday_api_key' => 'nullable|string|max:255',
            'shipday_enabled' => 'nullable|boolean',
            'shipday_auto_dispatch' => 'nullable|boolean',
            'shipday_webhook_token' => 'nullable|string|max:32',
        ]);
        
        // Actualizar la configuración
        Setting::setValue('shipday_api_key', $request->input('shipday_api_key', ''));
        Setting::setValue('shipday_enabled', $request->has('shipday_enabled') ? '1' : '0', 'shipday');
        Setting::setValue('shipday_auto_dispatch', $request->has('shipday_auto_dispatch') ? '1' : '0', 'shipday');
        
        // Actualizar el token de webhook si se proporcionó
        if ($request->filled('shipday_webhook_token')) {
            Setting::setValue('shipday_webhook_token', $request->input('shipday_webhook_token'), 'shipday');
        }
        
        // Limpiar la caché para asegurar que los cambios se apliquen inmediatamente
        Cache::forget('setting_shipday_api_key');
        Cache::forget('setting_shipday_enabled');
        Cache::forget('setting_shipday_auto_dispatch');
        Cache::forget('setting_shipday_webhook_token');
        
        return redirect()->route('admin.admin.settings.shipday.index')->with('success', 'Shipday settings updated successfully.');
    }

    /**
     * Test Shipday API connection.
     */
    public function testConnection()
    {
        $service = app(\App\Services\ShipdayService::class);
        $result = $service->testConnection();

        if ($result['success']) {
            return back()->with('success', 'Shipday connection OK. Status ' . ($result['status'] ?? 200));
        }
        return back()->with('error', 'Shipday connection failed: ' . ($result['message'] ?? 'Unknown error'));
    }

    /**
     * Dispatch an existing order to Shipday (manual test).
     */
    public function dispatchTest(Request $request)
    {
        $request->validate([
            'order_ref' => 'required|string',
        ]);

        $forceEligible = (bool)$request->input('force_eligible', false);

        $ref = trim($request->input('order_ref'));
        // Buscar por ID numérico o por número de orden
        if (ctype_digit($ref)) {
            $order = \App\Models\Order::with(['user','restaurant','items'])->findOrFail((int)$ref);
        } else {
            $order = \App\Models\Order::with(['user','restaurant','items'])
                ->where('order_number', $ref)
                ->latest('id')
                ->first();
            if (!$order) {
                return back()->with('error', 'Order not found by Order Number: ' . $ref);
            }
        }

        if ($order->delivery_type !== 'delivery') {
            return back()->with('error', 'The selected order is not a delivery order.');
        }

        // Regla C: solo despachar si estado y pago cumplen (con opción de forzar en testing)
        $allowedStatuses = config('shipday.allowed_statuses', ['processing','ready_for_pickup']);
        $allowedPayments = config('shipday.allowed_payment_statuses', ['paid','authorized']);

        // Opción de testing: preparar la orden para ser elegible
        if ($forceEligible) {
            $originalStatus = $order->status;
            $originalPayment = $order->payment_status;

            $changes = [];
            if (!in_array($order->status, $allowedStatuses)) {
                $order->status = $allowedStatuses[0] ?? 'processing';
                if (empty($order->accepted_at)) {
                    $order->accepted_at = now();
                }
                $changes[] = 'status: ' . ($originalStatus ?? 'null') . ' → ' . $order->status;
            }
            if (!empty($order->payment_status) && !in_array($order->payment_status, $allowedPayments)) {
                $order->payment_status = $allowedPayments[0] ?? 'paid';
                $changes[] = 'payment_status: ' . ($originalPayment ?? 'null') . ' → ' . $order->payment_status;
            }
            if (empty($order->payment_status)) {
                $order->payment_status = $allowedPayments[0] ?? 'paid';
                $changes[] = 'payment_status: null → ' . $order->payment_status;
            }
            if (!empty($changes)) {
                $order->save();
                session()->flash('success', 'Order prepared for testing (' . implode(', ', $changes) . ').');
            }
        }

        if (!in_array($order->status, $allowedStatuses)) {
            return back()->with('error', 'Order cannot be dispatched. Status must be one of: ' . implode(', ', $allowedStatuses) . '. Current: ' . ($order->status ?? 'N/A'));
        }
        if (!empty($order->payment_status) && !in_array($order->payment_status, $allowedPayments)) {
            return back()->with('error', 'Order cannot be dispatched. Payment status must be one of: ' . implode(', ', $allowedPayments) . '. Current: ' . ($order->payment_status ?? 'N/A'));
        }

        // Regla B: validar y normalizar campos requeridos
        $customerName = trim((string)($order->user->name ?? ''));
        $customerPhone = (string)($order->user->phone ?? $order->phone ?? $order->contact_phone ?? '');
        $customerPhone = preg_replace('/[^\d\+]/', '', $customerPhone);
        $customerAddress = trim((string)($order->delivery_address ?? $order->formatted_address ?? ''));

        $restaurant = $order->restaurant;
        $restaurantName = trim((string)($restaurant->name ?? ''));
        $restaurantPhone = preg_replace('/[^\d\+]/', '', (string)($restaurant->phone ?? ''));
        $restaurantAddress = trim((string)($restaurant->address ?? ''));

        $missing = [];
        if ($customerName === '') { $missing[] = 'customerName'; }
        if ($customerPhone === '' || strlen(preg_replace('/\D/','',$customerPhone)) < 8) { $missing[] = 'customerPhone'; }
        if ($customerAddress === '') { $missing[] = 'customerAddress'; }
        if ($restaurantName === '') { $missing[] = 'restaurantName'; }
        if ($restaurantPhone === '' || strlen(preg_replace('/\D/','',$restaurantPhone)) < 8) { $missing[] = 'restaurantPhone'; }
        if ($restaurantAddress === '') { $missing[] = 'restaurantAddress'; }
        $amount = (float)($order->total_amount ?? 0);
        if ($amount <= 0) { $missing[] = 'orderAmount (> 0)'; }

        if (!empty($missing)) {
            return back()->with('error', 'Cannot dispatch. Missing/invalid fields: ' . implode(', ', $missing));
        }

        // Construir payload mínimo (probado con cURL)
        $payload = [
            'orderNumber' => $order->order_number ?? ('ORD-' . $order->id),
            'customerName' => $customerName,
            'customerPhone' => $customerPhone,
            'customerAddress' => $customerAddress,
            'restaurantName' => $restaurantName,
            'restaurantPhone' => $restaurantPhone,
            'restaurantAddress' => $restaurantAddress,
            'orderDetails' => $this->formatOrderItemsMinimal($order),
            'orderAmount' => round($amount, 2),
        ];

        // Enviar directo con el esquema que funcionó en cURL
        $apiKey = preg_replace('/\s+/', '', trim((string) \App\Models\Setting::getValue('shipday_api_key', '')));
        if ($apiKey === '') {
            return back()->with('error', 'Shipday API key is empty');
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Basic ' . $apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post('https://api.shipday.com/orders', $payload);

            if ($response->successful()) {
                $data = $response->json();
                // Actualizar orden con info básica
                $order->update([
                    'shipday_order_id' => $data['orderId'] ?? null,
                    'shipday_reference' => $payload['orderNumber'],
                    'shipday_status' => 'CREATED',
                ]);
                return back()->with('success', 'Order dispatched to Shipday. Shipday ID: ' . ($data['orderId'] ?? 'N/A'));
            }

            $status = $response->status();
            $body = substr((string) $response->body(), 0, 300);
            return back()->with('error', 'Failed to dispatch order to Shipday. Status ' . $status . ' ' . $body);
        } catch (\Exception $e) {
            return back()->with('error', 'Exception dispatching to Shipday: ' . $e->getMessage());
        }
    }

    private function formatOrderItemsMinimal($order): string
    {
        $items = $order->items ?? collect();
        if (method_exists($items, 'count') && $items->count() > 0) {
            $parts = [];
            foreach ($items as $item) {
                $qty = $item->quantity ?? 1;
                $name = $item->name ?? ($item->product->name ?? 'Item');
                $parts[] = $qty . 'x ' . $name;
            }
            return implode(', ', $parts);
        }
        return 'Order #' . ($order->order_number ?? $order->id);
    }
    
    /**
     * Regenerate the webhook token.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function regenerateToken()
    {
        $newToken = Str::random(32);
        Setting::setValue('shipday_webhook_token', $newToken, 'shipday');
        Cache::forget('setting_shipday_webhook_token');
        
        return redirect()->route('admin.admin.settings.shipday.index')->with('success', 'Webhook token regenerated successfully.');
    }
} 