<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\Commission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TerritorialCommissionService
{
    /**
     * Calcular y procesar comisiones para una orden completada
     */
    public function processOrderCommission(Order $order): array
    {
        $result = [
            'success' => false,
            'commission_created' => false,
            'seller_earnings' => 0,
            'platform_earnings' => 0,
            'commission_rate' => 0,
            'seller' => null,
            'message' => ''
        ];

        try {
            // Obtener el restaurante y verificar si tiene seller asignado
            $restaurant = $order->restaurant;
            if (!$restaurant || !$restaurant->affiliated_by_seller_id) {
                $result['message'] = 'Restaurante no tiene seller asignado';
                return $result;
            }

            $seller = $restaurant->affiliatedBySeller;
            if (!$seller || !$seller->is_active) {
                $result['message'] = 'Seller no encontrado o inactivo';
                return $result;
            }

            // Verificar si ya existe comisión para esta orden
            $existingCommission = Commission::where('order_id', $order->id)->first();
            if ($existingCommission) {
                $result['message'] = 'Comisión ya procesada para esta orden';
                return $result;
            }

            // Calcular comisión según el tipo de seller
            $commissionData = $this->calculateCommission($order, $seller);
            
            // Crear registro de comisión
            $commission = Commission::create([
                'order_id' => $order->id,
                'restaurant_id' => $restaurant->id,
                'seller_id' => $seller->id,
                'seller_type' => $seller->seller_type,
                'order_amount' => $order->total,
                'seller_commission_amount' => $commissionData['seller_earnings'],
                'platform_commission_amount' => $commissionData['platform_earnings'],
                'seller_commission_rate' => $commissionData['commission_rate'],
                'platform_commission_rate' => 100 - $commissionData['commission_rate'],
                'status' => 'pending',
                'notes' => "Comisión {$seller->seller_type} - {$commissionData['commission_rate']}%"
            ]);

            // Actualizar earnings del seller
            $seller->increment('total_earnings', $commissionData['seller_earnings']);
            $seller->increment('available_balance', $commissionData['seller_earnings']);

            $result = array_merge($result, [
                'success' => true,
                'commission_created' => true,
                'commission_id' => $commission->id,
                'seller' => $seller,
                'message' => 'Comisión procesada exitosamente'
            ], $commissionData);

            Log::info("Comisión territorial procesada", [
                'order_id' => $order->id,
                'seller_id' => $seller->id,
                'seller_type' => $seller->seller_type,
                'commission_amount' => $commissionData['seller_earnings'],
                'commission_rate' => $commissionData['commission_rate']
            ]);

        } catch (\Exception $e) {
            Log::error("Error procesando comisión territorial", [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $result['message'] = 'Error procesando comisión: ' . $e->getMessage();
        }

        return $result;
    }

    /**
     * Calcular comisión según el tipo de seller
     */
    private function calculateCommission(Order $order, Seller $seller): array
    {
        $orderTotal = $order->total;
        $commissionRate = 0;
        $sellerEarnings = 0;
        $platformEarnings = $orderTotal;

        if ($seller->seller_type === Seller::TYPE_TERRITORIAL) {
            // Seller territorial: gana porcentaje de la venta
            $commissionRate = $seller->territorial_commission_rate ?? 0;
            $sellerEarnings = $orderTotal * ($commissionRate / 100);
            $platformEarnings = $orderTotal - $sellerEarnings;
            
        } elseif ($seller->seller_type === Seller::TYPE_LOCAL) {
            // Seller local: comisión fija por afiliación (no por venta)
            $commissionRate = $seller->commission_percentage ?? 0;
            $sellerEarnings = 0; // Los sellers locales no ganan por venta
            $platformEarnings = $orderTotal;
        }

        return [
            'commission_rate' => $commissionRate,
            'seller_earnings' => round($sellerEarnings, 2),
            'platform_earnings' => round($platformEarnings, 2),
            'order_total' => $orderTotal
        ];
    }

    /**
     * Obtener estadísticas de comisiones por período
     */
    public function getCommissionStats($startDate = null, $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(30);
        $endDate = $endDate ?? now();

        $stats = Commission::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('
                seller_type,
                COUNT(*) as total_commissions,
                SUM(seller_commission_amount) as total_amount,
                AVG(seller_commission_rate) as avg_commission_rate,
                SUM(order_amount) as total_orders_value
            ')
            ->groupBy('seller_type')
            ->get()
            ->keyBy('seller_type');

        return [
            'territorial' => [
                'commissions' => $stats->get('territorial')->total_commissions ?? 0,
                'earnings' => $stats->get('territorial')->total_amount ?? 0,
                'avg_rate' => $stats->get('territorial')->avg_commission_rate ?? 0,
                'orders_value' => $stats->get('territorial')->total_orders_value ?? 0,
            ],
            'local' => [
                'commissions' => $stats->get('local')->total_commissions ?? 0,
                'earnings' => $stats->get('local')->total_amount ?? 0,
                'avg_rate' => $stats->get('local')->avg_commission_rate ?? 0,
                'orders_value' => $stats->get('local')->total_orders_value ?? 0,
            ],
            'period' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];
    }

    /**
     * Obtener top sellers por earnings en un período
     */
    public function getTopSellersByEarnings($limit = 10, $startDate = null, $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(30);
        $endDate = $endDate ?? now();

        return Commission::with(['seller.user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('
                seller_id,
                seller_type,
                COUNT(*) as total_orders,
                SUM(seller_commission_amount) as total_earnings,
                AVG(seller_commission_rate) as avg_commission_rate,
                SUM(order_amount) as total_orders_value
            ')
            ->groupBy('seller_id', 'seller_type')
            ->orderByDesc('total_earnings')
            ->limit($limit)
            ->get()
            ->map(function ($commission) {
                return [
                    'seller' => $commission->seller,
                    'seller_type' => $commission->seller_type,
                    'total_orders' => $commission->total_orders,
                    'total_earnings' => $commission->total_earnings,
                    'avg_commission_rate' => round($commission->avg_commission_rate, 2),
                    'total_orders_value' => $commission->total_orders_value,
                    'restaurants_count' => $commission->seller->affiliatedRestaurants->count(),
                ];
            })
            ->toArray();
    }

    /**
     * Procesar comisiones pendientes en lote
     */
    public function processPendingCommissions(): array
    {
        $processed = 0;
        $errors = 0;

        // Obtener órdenes completadas sin comisión procesada
        $ordersWithoutCommission = Order::where('status', 'completed')
            ->whereDoesntHave('commissions')
            ->with(['restaurant.affiliatedBySeller'])
            ->whereHas('restaurant', function ($query) {
                $query->whereNotNull('affiliated_by_seller_id');
            })
            ->get();

        foreach ($ordersWithoutCommission as $order) {
            $result = $this->processOrderCommission($order);
            
            if ($result['success']) {
                $processed++;
            } else {
                $errors++;
                Log::warning("Error procesando comisión pendiente", [
                    'order_id' => $order->id,
                    'message' => $result['message']
                ]);
            }
        }

        return [
            'processed' => $processed,
            'errors' => $errors,
            'total_orders' => $ordersWithoutCommission->count()
        ];
    }

    /**
     * Verificar integridad de comisiones
     */
    public function verifyCommissionIntegrity(): array
    {
        $issues = [];

        // Verificar órdenes completadas sin comisión
        $ordersWithoutCommission = Order::where('status', 'completed')
            ->whereDoesntHave('commissions')
            ->whereHas('restaurant', function ($query) {
                $query->whereNotNull('affiliated_by_seller_id');
            })
            ->count();

        if ($ordersWithoutCommission > 0) {
            $issues[] = "Hay {$ordersWithoutCommission} órdenes completadas sin comisión procesada";
        }

        // Verificar comisiones con sellers inactivos
        $commissionsInactiveSellers = Commission::whereHas('seller', function ($query) {
            $query->where('is_active', false);
        })->count();

        if ($commissionsInactiveSellers > 0) {
            $issues[] = "Hay {$commissionsInactiveSellers} comisiones asociadas a sellers inactivos";
        }

        // Verificar comisiones con rates incorrectos
        $incorrectRates = Commission::whereHas('seller', function ($query) {
            $query->where('seller_type', 'territorial');
        })
        ->whereColumn('seller_commission_rate', '!=', DB::raw('(SELECT territorial_commission_rate FROM sellers WHERE sellers.id = commissions.seller_id)'))
        ->count();

        if ($incorrectRates > 0) {
            $issues[] = "Hay {$incorrectRates} comisiones con rates incorrectos";
        }

        return [
            'has_issues' => count($issues) > 0,
            'issues' => $issues,
            'total_issues' => count($issues)
        ];
    }
} 