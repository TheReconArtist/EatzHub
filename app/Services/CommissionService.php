<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\Commission;
use App\Models\CommissionSetting;
use Carbon\Carbon;

class CommissionService
{
    /**
     * Calcular comisión para un pedido
     *
     * @param Order $order
     * @return array
     */
    public function calculateCommission(Order $order): array
    {
        $restaurant = $order->restaurant;
        $commissionRate = $this->getCommissionRate($restaurant, $order);
        
        // Calcular comisión de la plataforma
        $platformCommissionAmount = $order->subtotal * ($commissionRate / 100);
        
        // Calcular comisión del vendedor (si existe)
        $sellerCommissionAmount = 0;
        $sellerCommissionRate = 0;
        
        if ($restaurant->seller_id) {
            $seller = Seller::find($restaurant->seller_id);
            if ($seller) {
                $sellerCommissionRate = $seller->commission_percentage;
                $sellerCommissionAmount = $platformCommissionAmount * ($sellerCommissionRate / 100);
            }
        }
        
        return [
            'commission_rate' => $commissionRate,
            'platform_commission_amount' => $platformCommissionAmount,
            'seller_commission_rate' => $sellerCommissionRate,
            'seller_commission_amount' => $sellerCommissionAmount
        ];
    }
    
    /**
     * Obtener tasa de comisión según reglas
     *
     * @param Restaurant $restaurant
     * @param Order|null $order
     * @return float
     */
    public function getCommissionRate(Restaurant $restaurant, ?Order $order = null): float
    {
        // 1. Buscar configuración de override global activa
        $globalOverride = CommissionSetting::where('type', 'global')
            ->where('is_active', true)
            ->whereNull('restaurant_id')
            ->where(function ($query) {
                $now = Carbon::now();
                $query->where(function ($q) use ($now) {
                    $q->whereNull('start_time')
                      ->whereNull('end_time');
                })->orWhere(function ($q) use ($now) {
                    $q->where('start_time', '<=', $now)
                      ->where('end_time', '>=', $now);
                });
            })
            ->orderBy('priority', 'desc')
            ->first();
            
        if ($globalOverride) {
            return $globalOverride->rate;
        }
        
        // 2. Buscar configuraciones especiales (por evento, clima, demanda, etc.)
        $specialSettings = CommissionSetting::where('is_active', true)
            ->where(function ($query) use ($restaurant) {
                $query->whereNull('restaurant_id')
                      ->orWhere('restaurant_id', $restaurant->id);
            })
            ->where(function ($query) {
                $query->where('type', 'special_event')
                      ->orWhere('type', 'weather_based')
                      ->orWhere('type', 'demand_based');
            })
            ->orderBy('priority', 'desc')
            ->first();
            
        if ($specialSettings) {
            return $specialSettings->rate;
        }
        
        // 3. Buscar configuración por tiempo (madrugada, etc.)
        $now = Carbon::now();
        $timeBasedSetting = CommissionSetting::where('type', 'time_based')
            ->where('is_active', true)
            ->where(function ($query) use ($restaurant) {
                $query->whereNull('restaurant_id')
                      ->orWhere('restaurant_id', $restaurant->id);
            })
            ->where(function ($query) use ($now) {
                // Para reglas con horario específico
                $currentTime = $now->format('H:i:s');
                $query->whereRaw("TIME(start_time) <= ? AND TIME(end_time) >= ?", [$currentTime, $currentTime]);
            })
            ->orderBy('priority', 'desc')
            ->first();
            
        if ($timeBasedSetting) {
            return $timeBasedSetting->rate;
        }
        
        // 4. Buscar configuración específica del restaurante
        $restaurantSetting = CommissionSetting::where('type', 'restaurant')
            ->where('restaurant_id', $restaurant->id)
            ->where('is_active', true)
            ->first();
            
        if ($restaurantSetting) {
            return $restaurantSetting->rate;
        }
        
        // 5. Si no hay configuraciones especiales, usar la tasa base del restaurante
        return $restaurant->base_commission_rate;
    }
    
    /**
     * Registrar comisión en el sistema
     *
     * @param Order $order
     * @param array $commissionData
     * @return Commission
     */
    public function registerCommission(Order $order, array $commissionData): Commission
    {
        return Commission::create([
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'seller_id' => $order->restaurant->seller_id,
            'order_amount' => $order->total_amount,
            'platform_commission_amount' => $commissionData['platform_commission_amount'],
            'seller_commission_amount' => $commissionData['seller_commission_amount'],
            'platform_commission_rate' => $commissionData['commission_rate'],
            'seller_commission_rate' => $commissionData['seller_commission_rate'],
            'status' => 'pending'
        ]);
    }
    
    /**
     * Calcular desglose de una orden con el nuevo modelo de service fee
     *
     * @param float $subtotal
     * @param string $deliveryType
     * @param float $distance
     * @param float $commissionRate (DEPRECATED - mantenido para compatibilidad)
     * @param float $discountAmount
     * @param float $tipAmount
     * @return array
     */
    public function calculateOrderBreakdown(
        float $subtotal, 
        string $deliveryType = 'delivery', 
        float $distance = 0, 
        float $commissionRate = 10.0,
        float $discountAmount = 0,
        float $tipAmount = 0
    ): array {
        // NUEVO MODELO: Service Fee Rate desde configuraciones globales
        $serviceFeeRate = \App\Models\Setting::getValue('service_fee_rate', 15.0);
        $serviceFeeAmount = $subtotal * ($serviceFeeRate / 100);
        
        // Impuestos (7%)
        $taxAmount = $subtotal * 0.07;
        
        // Cargo de plataforma (mantenido como está)
        $platformFee = $deliveryType === 'pickup' ? $subtotal * 0.03 : 2.50;
        
        // Cargo de delivery (si aplica)
        $deliveryFee = $deliveryType === 'delivery' ? 5.90 : 0;
        
        // NUEVO MODELO: Restaurante recibe 100% del subtotal (sin comisiones)
        $restaurantReceives = $subtotal - $discountAmount;
        
        // NUEVO MODELO: Plataforma gana service fee + platform fee + delivery fee
        $platformEarnings = $serviceFeeAmount + $platformFee + $deliveryFee;
        
        // Total que paga el cliente
        $totalAmount = $subtotal + $serviceFeeAmount + $taxAmount + $platformFee + $deliveryFee + $tipAmount - $discountAmount;
        
        return [
            'subtotal' => $subtotal,
            'service_fee_rate' => $serviceFeeRate,
            'service_fee_amount' => $serviceFeeAmount,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'tip_amount' => $tipAmount,
            'platform_fee' => $platformFee,
            'delivery_fee' => $deliveryFee,
            'total_amount' => $totalAmount,
            'restaurant_receives' => $restaurantReceives,
            'platform_earnings' => $platformEarnings,
            // Campos legacy mantenidos para compatibilidad
            'commission_amount' => 0, // Ya no se cobra comisión al restaurante
            'commission_rate' => 0
        ];
    }
} 