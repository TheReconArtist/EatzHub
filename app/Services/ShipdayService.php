<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShipdayService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.shipday.com';
    protected $enabled;
    protected $autoDispatch;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        // Normalizar API Key (quitar espacios/nuevas líneas)
        $rawKey = (string) Setting::getValue('shipday_api_key', '');
        $this->apiKey = preg_replace('/\s+/', '', trim($rawKey));
        $this->enabled = Setting::getValue('shipday_enabled', '0') === '1';
        $this->autoDispatch = Setting::getValue('shipday_auto_dispatch', '0') === '1';
    }

    /**
     * Enmascarar API key para logs
     */
    private function maskKey(string $key): string
    {
        if (strlen($key) <= 6) {
            return '***';
        }
        return substr($key, 0, 3) . '***' . substr($key, -3);
    }
    
    /**
     * Check if Shipday integration is enabled
     *
     * @return bool
     */
    public function isEnabled()
    {
        return $this->enabled && !empty($this->apiKey);
    }
    
    /**
     * Create a delivery in Shipday
     *
     * @param Order $order
     * @return array|null
     */
    public function createDelivery(Order $order)
    {
        if (!$this->isEnabled()) {
            Log::info('Shipday integration is disabled');
            return null;
        }
        
        try {
            $restaurant = $order->restaurant;
            $customer = $order->user;
            
            $payload = [
                'orderNumber' => $order->order_number,
                'customerName' => $customer->name,
                'customerPhone' => $customer->phone,
                'customerEmail' => $customer->email,
                'customerAddress' => $order->delivery_address,
                'customerLatitude' => $order->latitude,
                'customerLongitude' => $order->longitude,
                'restaurantName' => $restaurant->name,
                'restaurantAddress' => $restaurant->address,
                'restaurantLatitude' => $restaurant->latitude,
                'restaurantLongitude' => $restaurant->longitude,
                'restaurantPhone' => $restaurant->phone,
                'deliveryFee' => (float)$order->delivery_fee,
                'tipAmount' => (float)$order->tip_amount,
                'orderAmount' => (float)$order->total_amount,
                'pickupTime' => $order->accepted_at ? $order->accepted_at->format('Y-m-d\TH:i:s') : null,
                'deliveryInstruction' => $order->notes ?? '',
                'orderSourceId' => 'EatzHub',
                'paymentMethod' => strtoupper($order->payment_method),
                'orderDetails' => $this->formatOrderItems($order)
            ];
            
            // Intentar primero con el formato indicado por la doc: Basic <API_KEY> (no base64)
            $paths = ['/api/v1/orders', '/orders'];
            $headersVariants = [
                ['Authorization' => 'Basic ' . $this->apiKey],
                ['Authorization' => 'Basic ' . base64_encode($this->apiKey . ':')],
                ['X-API-KEY' => $this->apiKey],
                ['x-api-key' => $this->apiKey],
                ['Authorization' => 'Bearer ' . $this->apiKey],
            ];

            $response = null;
            foreach ($paths as $path) {
                foreach ($headersVariants as $headers) {
                    // Log intento
                    Log::info('Shipday createDelivery attempt', [
                        'order_id' => $order->id,
                        'path' => $path,
                        'auth_header' => implode(',', array_keys($headers)),
                        'api_key_masked' => $this->maskKey($this->apiKey),
                    ]);
                    $response = Http::withHeaders(array_merge($headers, [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ]))->post($this->baseUrl . $path, $payload);
                    Log::info('Shipday createDelivery response', [
                        'order_id' => $order->id,
                        'status' => $response->status(),
                        'path' => $path,
                        'auth_header' => implode(',', array_keys($headers)),
                        'body_snippet' => substr((string) $response->body(), 0, 500),
                    ]);
                    if ($response->successful()) {
                        break 2;
                    }
                    if (!in_array($response->status(), [401,403,404])) {
                        break 2; // otro error, salir para loguear
                    }
                }
            }
            
            if ($response && $response->successful()) {
                $data = $response->json();
                
                // Actualizar el pedido con la información de Shipday
                $order->update([
                    'shipday_order_id' => $data['orderId'] ?? null,
                    'shipday_reference' => $data['orderNumber'] ?? $order->order_number,
                    'shipday_tracking_url' => $data['trackingLink'] ?? null,
                    'shipday_status' => $data['status'] ?? 'CREATED'
                ]);
                
                Log::info('Order dispatched to Shipday', ['order_id' => $order->id, 'shipday_id' => $data['orderId'] ?? null]);
                
                return $data;
            } else if ($response) {
                // Intento de compatibilidad: algunos tenants usan cabecera X-API-KEY en vez de Basic
                Log::error('Failed to dispatch order to Shipday', [
                    'order_id' => $order->id,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Exception when dispatching to Shipday', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }

    /**
     * Create delivery but return detailed response for admin test tool
     *
     * @return array{success:bool,status?:int,body?:string,data?:array}
     */
    public function createDeliveryDebug(Order $order): array
    {
        if (!$this->isEnabled()) {
            return ['success' => false, 'body' => 'Shipday disabled or API key missing'];
        }

        // Reusar el mismo payload
        $restaurant = $order->restaurant;
        $customer = $order->user;

        $payload = [
            'orderNumber' => $order->order_number,
            'customerName' => $customer->name,
            'customerPhone' => $customer->phone,
            'customerEmail' => $customer->email,
            'customerAddress' => $order->delivery_address,
            'customerLatitude' => $order->latitude,
            'customerLongitude' => $order->longitude,
            'restaurantName' => $restaurant->name,
            'restaurantAddress' => $restaurant->address,
            'restaurantLatitude' => $restaurant->latitude,
            'restaurantLongitude' => $restaurant->longitude,
            'restaurantPhone' => $restaurant->phone,
            'deliveryFee' => (float)$order->delivery_fee,
            'tipAmount' => (float)$order->tip_amount,
            'orderAmount' => (float)$order->total_amount,
            'pickupTime' => $order->accepted_at ? $order->accepted_at->format('Y-m-d\TH:i:s') : null,
            'deliveryInstruction' => $order->notes ?? '',
            'orderSourceId' => 'EatzHub',
            'paymentMethod' => strtoupper($order->payment_method ?? 'card'),
            'orderDetails' => $this->formatOrderItems($order)
        ];

        // Validación básica de campos críticos
        foreach (['customerName','customerPhone','customerAddress','restaurantName','restaurantAddress'] as $field) {
            if (empty($payload[$field])) {
                return ['success' => false, 'body' => "Missing required field: {$field}"];
            }
        }

        $attempts = [
            ['Authorization' => 'Basic ' . base64_encode($this->apiKey . ':'), 'label' => 'basic'],
            ['X-API-KEY' => $this->apiKey, 'label' => 'X-API-KEY'],
            ['x-api-key' => $this->apiKey, 'label' => 'x-api-key'],
            ['Authorization' => 'Bearer ' . $this->apiKey, 'label' => 'bearer'],
        ];

        foreach ($attempts as $headers) {
            try {
                $response = Http::withHeaders(array_merge($headers, [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ]))->post($this->baseUrl . '/api/v1/orders', $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    return ['success' => true, 'status' => $response->status(), 'data' => $data];
                }

                // Si es 401/403 seguimos con el siguiente intento
                if (in_array($response->status(), [401, 403])) {
                    continue;
                }

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 400),
                ];
            } catch (\Exception $e) {
                return ['success' => false, 'body' => 'Exception: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'status' => 403, 'body' => 'Authentication failed with all methods'];
    }
    
    /**
     * Format order items for Shipday API
     *
     * @param Order $order
     * @return string
     */
    protected function formatOrderItems(Order $order)
    {
        $items = $order->items;
        $details = '';
        
        foreach ($items as $item) {
            $details .= $item->quantity . 'x ' . $item->name;
            
            if (!empty($item->options)) {
                $details .= ' (' . $item->options . ')';
            }
            
            $details .= ' - $' . number_format($item->total_price, 2) . "\n";
        }
        
        return $details;
    }
    
    /**
     * Update order status in Shipday
     *
     * @param Order $order
     * @param string $status
     * @return bool
     */
    public function updateStatus(Order $order, string $status)
    {
        if (!$this->isEnabled() || empty($order->shipday_order_id)) {
            return false;
        }
        
        try {
            $shipdayStatus = $this->mapStatusToShipday($status);
            
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':'),
                'Content-Type' => 'application/json'
            ])->put($this->baseUrl . '/api/v1/orders/' . $order->shipday_order_id . '/status', [
                'status' => $shipdayStatus
            ]);
            
            if ($response->successful()) {
                $order->update(['shipday_status' => $shipdayStatus]);
                Log::info('Updated order status in Shipday', [
                    'order_id' => $order->id,
                    'shipday_id' => $order->shipday_order_id,
                    'status' => $shipdayStatus
                ]);
                
                return true;
            } else {
                Log::error('Failed to update status in Shipday', [
                    'order_id' => $order->id,
                    'shipday_id' => $order->shipday_order_id,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Exception when updating status in Shipday', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }
    
    /**
     * Map application status to Shipday status
     *
     * @param string $status
     * @return string
     */
    protected function mapStatusToShipday(string $status)
    {
        $statusMap = [
            'pending' => 'READY_FOR_PICKUP',
            'processing' => 'READY_FOR_PICKUP',
            'preparing' => 'READY_FOR_PICKUP',
            'ready_for_pickup' => 'READY_FOR_PICKUP',
            'out_for_delivery' => 'PICKED_UP',
            'delivered' => 'DELIVERED',
            'cancelled' => 'CANCELLED'
        ];
        
        return $statusMap[$status] ?? 'ASSIGNED';
    }
    
    /**
     * Process a webhook from Shipday
     *
     * @param array $data
     * @return bool
     */
    public function processWebhook(array $data)
    {
        if (!$this->isEnabled()) {
            return false;
        }
        
        try {
            $shipdayOrderId = $data['orderId'] ?? null;
            
            if (!$shipdayOrderId) {
                Log::error('Invalid webhook data from Shipday', ['data' => $data]);
                return false;
            }
            
            $order = Order::where('shipday_order_id', $shipdayOrderId)->first();
            
            if (!$order) {
                Log::error('Order not found for Shipday webhook', ['shipday_id' => $shipdayOrderId]);
                return false;
            }
            
            // Actualizar estado del pedido según el evento
            $eventType = $data['eventType'] ?? '';
            $shipdayStatus = $data['status'] ?? '';
            
            if ($eventType === 'ORDER_ACCEPTED' || $eventType === 'DRIVER_ASSIGNED') {
                $order->update([
                    'shipday_carrier_id' => $data['carrierId'] ?? null,
                    'shipday_carrier_name' => $data['carrierName'] ?? null,
                    'shipday_status' => $shipdayStatus
                ]);
            } elseif ($eventType === 'ORDER_PICKUP_STARTED') {
                $order->update([
                    'status' => 'out_for_delivery',
                    'shipday_status' => $shipdayStatus,
                    'shipday_pickup_time' => now()
                ]);
            } elseif ($eventType === 'ORDER_DELIVERED') {
                $order->update([
                    'status' => 'delivered',
                    'delivered_at' => now(),
                    'shipday_status' => $shipdayStatus,
                    'shipday_delivery_time' => now(),
                    'shipday_details' => json_encode($data)
                ]);
            }
            
            Log::info('Processed Shipday webhook', [
                'order_id' => $order->id,
                'event_type' => $eventType,
                'status' => $shipdayStatus
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Exception when processing Shipday webhook', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            
            return false;
        }
    }
    
    /**
     * Get delivery tracking information
     *
     * @param Order $order
     * @return array|null
     */
    public function getTrackingInfo(Order $order)
    {
        if (!$this->isEnabled() || empty($order->shipday_order_id)) {
            return null;
        }
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':'),
                'Content-Type' => 'application/json'
            ])->get($this->baseUrl . '/api/v1/orders/' . $order->shipday_order_id);
            
            if ($response->successful()) {
                $data = $response->json();
                
                // Actualizar la información de seguimiento
                $order->update([
                    'shipday_status' => $data['status'] ?? $order->shipday_status,
                    'shipday_carrier_id' => $data['carrierId'] ?? $order->shipday_carrier_id,
                    'shipday_carrier_name' => $data['carrierName'] ?? $order->shipday_carrier_name,
                    'shipday_details' => json_encode($data)
                ]);
                
                return $data;
            } else {
                Log::error('Failed to get tracking info from Shipday', [
                    'order_id' => $order->id,
                    'shipday_id' => $order->shipday_order_id,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Exception when getting tracking info from Shipday', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }

    /**
     * Test API connectivity and credentials
     *
     * @return array{success:bool,status?:int,message?:string}
     */
    public function testConnection(): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'Shipday integration is disabled or API key missing'
            ];
        }

        try {
            // Intentar una llamada simple que no modifique estado
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':'),
                'Content-Type' => 'application/json'
            ])->get($this->baseUrl . '/api/v1/orders', [
                'page' => 1,
                'limit' => 1,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $response->status(),
                    'message' => 'Connection successful (Basic Auth)'
                ];
            }

            // Fallback X-API-KEY
            if (in_array($response->status(), [401, 403])) {
                $fallback = Http::withHeaders([
                    'X-API-KEY' => $this->apiKey,
                    'Content-Type' => 'application/json'
                ])->get($this->baseUrl . '/api/v1/orders', [
                    'page' => 1,
                    'limit' => 1,
                ]);

                if ($fallback->successful()) {
                    return [
                        'success' => true,
                        'status' => $fallback->status(),
                        'message' => 'Connection successful (X-API-KEY)'
                    ];
                }

                return [
                    'success' => false,
                    'status' => $fallback->status(),
                    'message' => 'Connection failed (fallback): ' . substr($fallback->body(), 0, 200)
                ];
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => 'Connection failed: ' . substr($response->body(), 0, 200)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }
} 