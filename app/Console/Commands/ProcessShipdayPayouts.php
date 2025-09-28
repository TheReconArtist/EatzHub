<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ShipdayEarning;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessShipdayPayouts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shipday:pay-weekly 
                            {--dry-run : Mostrar lo que se haría sin procesar}
                            {--min-amount=10 : Monto mínimo para procesar pago}
                            {--force : Forzar pago sin confirmación}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Procesar pagos semanales pendientes a Shipday';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚚 Procesando pagos semanales a Shipday...');
        $this->newLine();

        // Obtener earnings pendientes
        $pendingEarnings = ShipdayEarning::pending()->with('order.restaurant')->get();

        if ($pendingEarnings->isEmpty()) {
            $this->warn('❌ No hay earnings pendientes para procesar');
            return 0;
        }

        $totalAmount = $pendingEarnings->sum('total_amount');
        $minAmount = $this->option('min-amount');
        $isDryRun = $this->option('dry-run');
        $force = $this->option('force');

        // Mostrar resumen
        $this->showSummary($pendingEarnings, $totalAmount);

        // Validar monto mínimo
        if ($totalAmount < $minAmount) {
            $this->warn("❌ Monto total (${totalAmount}) es menor al mínimo requerido (${minAmount})");
            return 1;
        }

        // Dry run - solo mostrar lo que se haría
        if ($isDryRun) {
            $this->info('🔍 DRY RUN - No se procesarán pagos reales');
            $this->showPaymentDetails($pendingEarnings);
            return 0;
        }

        // Confirmar antes de procesar (a menos que sea --force)
        if (!$force && !$this->confirm("¿Procesar pago de $" . number_format($totalAmount, 2) . " a Shipday?")) {
            $this->warn('❌ Pago cancelado por el usuario');
            return 1;
        }

        // Procesar pagos
        return $this->processPayouts($pendingEarnings, $totalAmount);
    }

    /**
     * Mostrar resumen de earnings pendientes
     */
    private function showSummary($pendingEarnings, $totalAmount)
    {
        $this->info('📊 RESUMEN DE EARNINGS PENDIENTES:');
        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Total Deliveries', number_format($pendingEarnings->count())],
                ['Monto Total', '$' . number_format($totalAmount, 2)],
                ['Promedio por Delivery', '$' . number_format($pendingEarnings->avg('total_amount'), 2)],
                ['Fee Fijo Total', '$' . number_format($pendingEarnings->sum('delivery_fee_fixed'), 2)],
                ['Tips Total', '$' . number_format($pendingEarnings->sum('tip_amount'), 2)],
            ]
        );
        $this->newLine();

        // Resumen por restaurante
        $byRestaurant = $pendingEarnings->groupBy('order.restaurant.name');
        if ($byRestaurant->count() > 1) {
            $this->info('🏪 BREAKDOWN POR RESTAURANTE:');
            $restaurantData = [];
            foreach ($byRestaurant as $restaurantName => $earnings) {
                $restaurantData[] = [
                    $restaurantName ?: 'Sin restaurante',
                    $earnings->count(),
                    '$' . number_format($earnings->sum('total_amount'), 2)
                ];
            }
            $this->table(['Restaurante', 'Deliveries', 'Total'], $restaurantData);
            $this->newLine();
        }
    }

    /**
     * Mostrar detalles de pagos individuales
     */
    private function showPaymentDetails($pendingEarnings)
    {
        $this->info('📋 DETALLES DE EARNINGS:');
        $earningsData = [];
        
        foreach ($pendingEarnings->take(10) as $earning) {
            $earningsData[] = [
                $earning->order_number,
                $earning->order->restaurant->name ?? 'N/A',
                '$' . number_format($earning->delivery_fee_fixed, 2),
                '$' . number_format($earning->tip_amount, 2),
                '$' . number_format($earning->total_amount, 2),
                $earning->earned_at->format('m/d H:i')
            ];
        }

        $this->table(
            ['Orden', 'Restaurante', 'Fee', 'Tip', 'Total', 'Fecha'],
            $earningsData
        );

        if ($pendingEarnings->count() > 10) {
            $this->info("... y " . ($pendingEarnings->count() - 10) . " más");
        }
        $this->newLine();
    }

    /**
     * Procesar los pagos
     */
    private function processPayouts($pendingEarnings, $totalAmount)
    {
        try {
            DB::beginTransaction();

            $paymentReference = 'SHIPDAY_CMD_' . date('Ymd_His') . '_' . $pendingEarnings->count();

            $this->info('💰 Procesando pagos...');
            $progressBar = $this->output->createProgressBar($pendingEarnings->count());

            foreach ($pendingEarnings as $earning) {
                $earning->markAsPaid($paymentReference, [
                    'processed_by' => 'console_command',
                    'processed_at' => now(),
                    'batch_total' => $totalAmount,
                    'earnings_count' => $pendingEarnings->count(),
                    'notes' => 'Pago semanal procesado via comando artisan'
                ]);
                
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            DB::commit();

            // Log del proceso
            Log::info('Shipday weekly payout processed via command', [
                'total_amount' => $totalAmount,
                'earnings_count' => $pendingEarnings->count(),
                'payment_reference' => $paymentReference
            ]);

            // Mostrar confirmación
            $this->info('✅ PAGO PROCESADO EXITOSAMENTE');
            $this->table(
                ['Detalle', 'Valor'],
                [
                    ['Referencia de Pago', $paymentReference],
                    ['Total Procesado', '$' . number_format($totalAmount, 2)],
                    ['Deliveries Procesados', number_format($pendingEarnings->count())],
                    ['Fecha/Hora', now()->format('Y-m-d H:i:s')],
                ]
            );

            $this->newLine();
            $this->info('🎉 Todos los earnings han sido marcados como pagados');
            $this->info('📧 Notifica a Shipday sobre la transferencia: $' . number_format($totalAmount, 2));

            return 0;

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Error processing Shipday payout via command', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->error('❌ ERROR PROCESANDO PAGO:');
            $this->error($e->getMessage());

            return 1;
        }
    }

    /**
     * Mostrar estadísticas adicionales
     */
    private function showStats()
    {
        $stats = ShipdayEarning::getWeeklyStats();
        
        $this->info('📈 ESTADÍSTICAS GENERALES:');
        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Total Pendiente Global', '$' . number_format($stats['pending_total'], 2)],
                ['Pendiente Esta Semana', '$' . number_format($stats['pending_this_week'], 2)],
                ['Pagado Esta Semana', '$' . number_format($stats['paid_this_week'], 2)],
                ['Total Earnings Pendientes', number_format($stats['pending_count'])],
                ['Promedio por Delivery', '$' . number_format($stats['avg_per_delivery'], 2)],
            ]
        );
    }
} 