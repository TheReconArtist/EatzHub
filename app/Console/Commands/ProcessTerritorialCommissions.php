<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TerritorialCommissionService;

class ProcessTerritorialCommissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'commissions:process-territorial 
                            {--verify : Verificar integridad de comisiones}
                            {--stats : Mostrar estadísticas de comisiones}
                            {--days=30 : Número de días para estadísticas}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Procesar comisiones territoriales pendientes y verificar integridad del sistema';

    protected $commissionService;

    public function __construct(TerritorialCommissionService $commissionService)
    {
        parent::__construct();
        $this->commissionService = $commissionService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏪 Sistema de Comisiones Territoriales EatzHub');
        $this->info('==========================================');

        if ($this->option('verify')) {
            $this->verifyIntegrity();
            return;
        }

        if ($this->option('stats')) {
            $this->showStats();
            return;
        }

        // Procesar comisiones pendientes por defecto
        $this->processCommissions();
    }

    private function processCommissions()
    {
        $this->info('🔄 Procesando comisiones pendientes...');
        
        $result = $this->commissionService->processPendingCommissions();
        
        $this->newLine();
        $this->info("📊 Resultados del procesamiento:");
        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Órdenes procesadas', $result['processed']],
                ['Errores encontrados', $result['errors']],
                ['Total órdenes revisadas', $result['total_orders']],
                ['Tasa de éxito', $result['total_orders'] > 0 ? round(($result['processed'] / $result['total_orders']) * 100, 2) . '%' : '0%']
            ]
        );

        if ($result['processed'] > 0) {
            $this->info("✅ Se procesaron {$result['processed']} comisiones exitosamente");
        }

        if ($result['errors'] > 0) {
            $this->warn("⚠️  Se encontraron {$result['errors']} errores durante el procesamiento");
            $this->info("💡 Revisa los logs para más detalles");
        }

        if ($result['total_orders'] === 0) {
            $this->info("✨ No hay comisiones pendientes por procesar");
        }
    }

    private function verifyIntegrity()
    {
        $this->info('🔍 Verificando integridad del sistema de comisiones...');
        
        $integrity = $this->commissionService->verifyCommissionIntegrity();
        
        $this->newLine();
        if ($integrity['has_issues']) {
            $this->warn("⚠️  Se encontraron {$integrity['total_issues']} problemas:");
            foreach ($integrity['issues'] as $issue) {
                $this->line("   • {$issue}");
            }
            
            $this->newLine();
            $this->info("💡 Ejecuta 'php artisan commissions:process-territorial' para resolver algunos problemas automáticamente");
        } else {
            $this->info("✅ El sistema de comisiones está íntegro - no se encontraron problemas");
        }
    }

    private function showStats()
    {
        $days = $this->option('days');
        $this->info("📈 Estadísticas de comisiones (últimos {$days} días)");
        
        $stats = $this->commissionService->getCommissionStats(
            now()->subDays($days),
            now()
        );
        
        $this->newLine();
        $this->info("🏆 Resumen por tipo de seller:");
        $this->table(
            ['Tipo', 'Comisiones', 'Ganancias', 'Tasa Promedio', 'Valor Órdenes'],
            [
                [
                    'Territorial',
                    $stats['territorial']['commissions'],
                    '$' . number_format($stats['territorial']['earnings'], 2),
                    round($stats['territorial']['avg_rate'], 2) . '%',
                    '$' . number_format($stats['territorial']['orders_value'], 2)
                ],
                [
                    'Local',
                    $stats['local']['commissions'],
                    '$' . number_format($stats['local']['earnings'], 2),
                    round($stats['local']['avg_rate'], 2) . '%',
                    '$' . number_format($stats['local']['orders_value'], 2)
                ]
            ]
        );

        // Top sellers
        $topSellers = $this->commissionService->getTopSellersByEarnings(5, now()->subDays($days), now());
        
        if (count($topSellers) > 0) {
            $this->newLine();
            $this->info("🥇 Top sellers por ganancias:");
            
            $tableData = [];
            foreach ($topSellers as $index => $seller) {
                $tableData[] = [
                    $index + 1,
                    $seller['seller']->name ?? 'N/A',
                    ucfirst($seller['seller_type']),
                    $seller['total_orders'],
                    '$' . number_format($seller['total_earnings'], 2),
                    $seller['restaurants_count']
                ];
            }
            
            $this->table(
                ['#', 'Seller', 'Tipo', 'Órdenes', 'Ganancias', 'Restaurantes'],
                $tableData
            );
        }

        $this->newLine();
        $this->info("📅 Período: {$stats['period']['start']->format('d/m/Y')} - {$stats['period']['end']->format('d/m/Y')}");
    }
}
