<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transfer;
use App\Models\Order;
use App\Services\StripePaymentService;
use Illuminate\Support\Facades\Log;

class ProcessStripeTransfers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:process-transfers 
                            {--retry-failed : Retry failed transfers}
                            {--days=1 : Number of days to look back}
                            {--dry-run : Show what would be processed without actually doing it}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process pending Stripe transfers and retry failed ones';

    protected $stripeService;

    /**
     * Create a new command instance.
     */
    public function __construct(StripePaymentService $stripeService)
    {
        parent::__construct();
        $this->stripeService = $stripeService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Stripe transfers processing...');
        
        $retryFailed = $this->option('retry-failed');
        $days = $this->option('days');
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No actual transfers will be processed');
        }
        
        $processed = 0;
        $failed = 0;
        
        // Procesar transferencias pendientes
        $pendingTransfers = Transfer::pending()
            ->where('created_at', '>=', now()->subDays($days))
            ->with(['order', 'restaurant'])
            ->get();
            
        $this->info("Found {$pendingTransfers->count()} pending transfers");
        
        foreach ($pendingTransfers as $transfer) {
            try {
                if (!$dryRun) {
                    // Verificar estado en Stripe
                    $stripeTransfer = \Stripe\Transfer::retrieve($transfer->stripe_transfer_id);
                    
                    if ($stripeTransfer->status === 'paid') {
                        $transfer->markAsProcessed();
                        $this->info("✓ Transfer {$transfer->stripe_transfer_id} marked as paid");
                        $processed++;
                    } elseif ($stripeTransfer->status === 'failed') {
                        $transfer->markAsFailed($stripeTransfer->failure_reason ?? 'Transfer failed');
                        $this->error("✗ Transfer {$transfer->stripe_transfer_id} failed");
                        $failed++;
                    } else {
                        $this->line("- Transfer {$transfer->stripe_transfer_id} still pending");
                    }
                } else {
                    $this->line("- Would process transfer {$transfer->stripe_transfer_id} for \${$transfer->amount}");
                }
                
            } catch (\Exception $e) {
                $this->error("Error processing transfer {$transfer->stripe_transfer_id}: " . $e->getMessage());
                $failed++;
            }
        }
        
        // Reintentar transferencias fallidas si se solicita
        if ($retryFailed) {
            $this->info('Processing failed transfers...');
            
            $failedTransfers = Transfer::failed()
                ->where('created_at', '>=', now()->subDays($days))
                ->with(['order', 'restaurant'])
                ->get();
                
            $this->info("Found {$failedTransfers->count()} failed transfers to retry");
            
            foreach ($failedTransfers as $transfer) {
                try {
                    if (!$dryRun) {
                        // Recrear la transferencia
                        $result = $this->stripeService->transferToRestaurant(
                            $transfer->payment_intent_id,
                            $transfer->restaurant_id
                        );
                        
                        if ($result['success']) {
                            $this->info("✓ Retried transfer for order #{$transfer->order->order_number}");
                            $processed++;
                        } else {
                            $this->error("✗ Failed to retry transfer: " . $result['error']);
                            $failed++;
                        }
                    } else {
                        $this->line("- Would retry transfer for order #{$transfer->order->order_number}");
                    }
                    
                } catch (\Exception $e) {
                    $this->error("Error retrying transfer: " . $e->getMessage());
                    $failed++;
                }
            }
        }
        
        $this->info("Processing complete!");
        $this->info("Processed: {$processed}");
        $this->info("Failed: {$failed}");
        
        return 0;
    }
}
