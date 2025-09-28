<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShipdayEarning;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ShipdayPaymentController extends Controller
{
    /**
     * Constructor - middleware para admin
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Dashboard principal de pagos Shipday
     */
    public function index()
    {
        // Estadísticas generales
        $stats = ShipdayEarning::getWeeklyStats();
        
        // Pending earnings for this week
        $pendingThisWeek = ShipdayEarning::pending()
            ->currentWeek()
            ->with('order.restaurant')
            ->latest('earned_at')
            ->limit(10)
            ->get();
        
        // Últimos pagos realizados
        $recentPayments = ShipdayEarning::paid()
            ->with('order.restaurant')
            ->latest('paid_at')
            ->limit(5)
            ->get();
        
        // Earnings por día de esta semana
        $dailyEarnings = $this->getDailyEarningsThisWeek();
        
        return view('admin.shipday-payments.index', compact(
            'stats', 
            'pendingThisWeek', 
            'recentPayments', 
            'dailyEarnings'
        ));
    }

    /**
     * Complete list of pending earnings
     */
    public function pending(Request $request)
    {
        $query = ShipdayEarning::pending()->with('order.restaurant');
        
        // Filtros
        if ($request->has('date_from') && $request->date_from) {
            $query->where('earned_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->where('earned_at', '<=', $request->date_to . ' 23:59:59');
        }
        
        if ($request->has('restaurant_id') && $request->restaurant_id) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('restaurant_id', $request->restaurant_id);
            });
        }
        
        $earnings = $query->latest('earned_at')->paginate(50);
        $totalPending = $query->sum('total_amount');
        
        // Restaurantes para filtro
        $restaurants = \App\Models\Restaurant::orderBy('name')->get();
        
        return view('admin.shipday-payments.pending', compact(
            'earnings', 
            'totalPending', 
            'restaurants'
        ));
    }

    /**
     * Historial de pagos realizados
     */
    public function history(Request $request)
    {
        $query = ShipdayEarning::paid()->with('order.restaurant');
        
        // Filtros
        if ($request->has('date_from') && $request->date_from) {
            $query->where('paid_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->where('paid_at', '<=', $request->date_to . ' 23:59:59');
        }
        
        $payments = $query->latest('paid_at')->paginate(50);
        $totalPaid = $query->sum('total_amount');
        
        return view('admin.shipday-payments.history', compact('payments', 'totalPaid'));
    }

    /**
     * Procesar pago semanal
     */
    public function processWeeklyPayout(Request $request)
    {
        try {
            DB::beginTransaction();
            
            // Get pending earnings
            $pendingEarnings = ShipdayEarning::pending()->get();
            
            if ($pendingEarnings->isEmpty()) {
                return redirect()->back()->with('warning', 'No pending earnings to process');
            }
            
            $totalAmount = $pendingEarnings->sum('total_amount');
            
            // Validar monto mínimo
            if ($totalAmount < 10.00) {
                return redirect()->back()->with('warning', 'Minimum payment amount: $10.00');
            }
            
            // Generar referencia de pago
            $paymentReference = 'SHIPDAY_' . date('Ymd_His') . '_' . $pendingEarnings->count();
            
            // Marcar todos como pagados
            foreach ($pendingEarnings as $earning) {
                $earning->markAsPaid($paymentReference, [
                    'processed_by' => auth()->id(),
                    'processed_at' => now(),
                    'batch_total' => $totalAmount,
                    'earnings_count' => $pendingEarnings->count(),
                    'notes' => $request->notes ?? 'Pago semanal procesado'
                ]);
            }
            
            DB::commit();
            
            Log::info('Shipday weekly payout processed', [
                'admin_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'earnings_count' => $pendingEarnings->count(),
                'payment_reference' => $paymentReference
            ]);
            
            return redirect()->route('admin.shipday-payments.index')
                ->with('success', "Payment processed successfully: $" . number_format($totalAmount, 2) . 
                       " for {$pendingEarnings->count()} deliveries");
            
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error processing Shipday payout', [
                'admin_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->with('error', 'Error processing payment: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar confirmación de pago
     */
    public function confirmPayout()
    {
        $pendingEarnings = ShipdayEarning::pending()->with('order.restaurant')->get();
        $totalAmount = $pendingEarnings->sum('total_amount');
        
        if ($pendingEarnings->isEmpty()) {
            return redirect()->route('admin.shipday-payments.index')
                ->with('warning', 'No pending earnings to process');
        }
        
        return view('admin.shipday-payments.confirm', compact('pendingEarnings', 'totalAmount'));
    }

    /**
     * Cancelar earning específico
     */
    public function cancelEarning(ShipdayEarning $earning)
    {
        if ($earning->isPaid()) {
            return redirect()->back()->with('error', 'Cannot cancel an already paid earning');
        }
        
        $earning->update([
            'status' => ShipdayEarning::STATUS_CANCELLED,
            'notes' => 'Cancelled by admin: ' . auth()->user()->name
        ]);
        
        return redirect()->back()->with('success', 'Earning cancelled successfully');
    }

    /**
     * Ver detalles de earning específico
     */
    public function show(ShipdayEarning $earning)
    {
        $earning->load('order.restaurant', 'order.user', 'order.items.product');
        
        return view('admin.shipday-payments.show', compact('earning'));
    }

    /**
     * Export pending earnings to CSV
     */
    public function exportPending()
    {
        $earnings = ShipdayEarning::pending()
            ->with('order.restaurant')
            ->get();
        
        $filename = 'shipday_pending_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($earnings) {
            $file = fopen('php://output', 'w');
            
            // Headers CSV
            fputcsv($file, [
                'Order ID', 'Order Number', 'Restaurant', 'Delivery Fee', 
                'Tip Amount', 'Total Amount', 'Earned At'
            ]);
            
            foreach ($earnings as $earning) {
                fputcsv($file, [
                    $earning->order_id,
                    $earning->order_number,
                    $earning->order->restaurant->name ?? 'N/A',
                    number_format($earning->delivery_fee_fixed, 2),
                    number_format($earning->tip_amount, 2),
                    number_format($earning->total_amount, 2),
                    $earning->earned_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Obtener earnings diarios de esta semana
     */
    private function getDailyEarningsThisWeek()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        return ShipdayEarning::selectRaw('DATE(earned_at) as date, SUM(total_amount) as total')
            ->whereBetween('earned_at', [$startOfWeek, $endOfWeek])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
    }

    /**
     * API endpoint para estadísticas en tiempo real
     */
    public function apiStats()
    {
        $stats = ShipdayEarning::getWeeklyStats();
        
        return response()->json([
            'success' => true,
            'stats' => $stats,
            'last_updated' => now()->toISOString()
        ]);
    }
} 