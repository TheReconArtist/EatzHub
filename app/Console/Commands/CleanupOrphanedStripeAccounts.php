<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StripePaymentService;

class CleanupOrphanedStripeAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:cleanup-orphaned 
                            {--dry-run : Show what would be cleaned up without actually doing it}
                            {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up orphaned Stripe Connect accounts (payment settings without associated restaurants)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Scanning for orphaned Stripe Connect accounts...');
        
        $stripeService = app(StripePaymentService::class);
        $isDryRun = $this->option('dry-run');
        $isForced = $this->option('force');
        
        // Primero, hacer un scan para ver qué encontramos
        $orphanedSettings = \App\Models\RestaurantPaymentSetting::whereDoesntHave('restaurant')
            ->whereNotNull('stripe_account_id')
            ->get();

        if ($orphanedSettings->isEmpty()) {
            $this->info('✅ No orphaned Stripe accounts found. All clean!');
            return 0;
        }

        $this->warn("⚠️  Found {$orphanedSettings->count()} orphaned Stripe account(s):");
        
        $table = [];
        foreach ($orphanedSettings as $setting) {
            // Obtener detalles de la cuenta Stripe
            $accountDetails = $stripeService->getStripeAccountDetails($setting->stripe_account_id);
            
            $table[] = [
                'Payment Setting ID' => $setting->id,
                'Restaurant ID' => $setting->restaurant_id,
                'Stripe Account ID' => $setting->stripe_account_id,
                'Account Email' => $accountDetails['email'] ?? 'Unknown',
                'Has Balance' => ($accountDetails && isset($accountDetails['balance']['available'][0]['amount']) && $accountDetails['balance']['available'][0]['amount'] > 0) ? 'YES' : 'No',
                'Balance Amount' => $accountDetails['balance']['available'][0]['amount'] ?? 0,
                'Currency' => $accountDetails['balance']['available'][0]['currency'] ?? 'USD',
                'Created' => $setting->created_at->format('Y-m-d H:i:s')
            ];
        }
        
        $this->table([
            'Payment Setting ID', 'Restaurant ID', 'Stripe Account ID', 'Account Email', 
            'Has Balance', 'Balance Amount', 'Currency', 'Created'
        ], $table);

        if ($isDryRun) {
            $this->info('🧪 DRY RUN: No changes were made. Use --force to actually clean up.');
            return 0;
        }

        // Confirmar antes de proceder
        if (!$isForced) {
            if (!$this->confirm('Do you want to proceed with cleanup? This will remove orphaned payment settings from the database.')) {
                $this->info('❌ Cleanup cancelled.');
                return 0;
            }
        }

        // Ejecutar la limpieza
        $this->info('🧹 Starting cleanup...');
        
        $result = $stripeService->cleanupOrphanedStripeAccounts();
        
        if ($result['success']) {
            $this->info("✅ Cleanup completed successfully!");
            $this->info("📊 Total processed: {$result['total_processed']}");
            $this->info("🧹 Cleaned up: " . count($result['cleaned_up']));
            
            if (!empty($result['errors'])) {
                $this->warn("⚠️  Errors encountered: " . count($result['errors']));
                foreach ($result['errors'] as $error) {
                    $this->error("Error with payment setting {$error['payment_setting_id']}: {$error['error']}");
                }
            }
            
            // Mostrar cuentas con balance
            $accountsWithBalance = array_filter($result['cleaned_up'], function($account) {
                return $account['has_balance'];
            });
            
            if (!empty($accountsWithBalance)) {
                $this->warn("💰 ATTENTION: Found " . count($accountsWithBalance) . " accounts with pending balance:");
                foreach ($accountsWithBalance as $account) {
                    $this->warn("   - {$account['stripe_account_id']} ({$account['account_email']}): {$account['balance_amount']} {$account['currency']}");
                }
                $this->warn("💡 These accounts still have money in Stripe. Consider manual payouts if needed.");
            }
            
        } else {
            $this->error("❌ Cleanup failed: {$result['error']}");
            return 1;
        }
        
        return 0;
    }
}