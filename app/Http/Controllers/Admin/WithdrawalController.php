<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    /**
     * Show withdrawals dashboard
     */
    public function index(Request $request)
    {
        $query = Withdrawal::with(['seller.user']);
        
        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->seller_id) {
            $query->where('seller_id', $request->seller_id);
        }
        
        $withdrawals = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Statistics
        $stats = [
            'pending_count' => Withdrawal::where('status', 'pending')->count(),
            'pending_amount' => Withdrawal::where('status', 'pending')->sum('amount'),
            'processing_count' => Withdrawal::where('status', 'processing')->count(),
            'processing_amount' => Withdrawal::where('status', 'processing')->sum('amount'),
            'completed_today' => Withdrawal::where('status', 'completed')
                ->whereDate('processed_at', today())->count(),
            'completed_amount_today' => Withdrawal::where('status', 'completed')
                ->whereDate('processed_at', today())->sum('amount'),
            'total_processed' => Withdrawal::where('status', 'completed')->sum('amount'),
        ];
        
        // Sellers list for filters
        $sellers = Seller::with('user')->get();
        
        return view('admin.withdrawals.index', compact('withdrawals', 'stats', 'sellers'));
    }
    
    /**
     * View withdrawal details
     */
    public function show(Withdrawal $withdrawal)
    {
        $withdrawal->load(['seller.user', 'processedBy']);
        
        return view('admin.withdrawals.show', compact('withdrawal'));
    }
    
    /**
     * Process a withdrawal (mark as completed)
     */
    public function process(Request $request, Withdrawal $withdrawal)
    {
        $request->validate([
            'transaction_id' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);
        
        DB::beginTransaction();
        try {
            $withdrawal->update([
                'status' => Withdrawal::STATUS_COMPLETED,
                'processed_at' => now(),
                'processed_by' => auth()->id(),
                'transaction_id' => $request->transaction_id,
                'notes' => $request->notes
            ]);
            
            DB::commit();
            
            return redirect()->back()->with('success', 'Withdrawal processed successfully. Amount: $' . number_format($withdrawal->amount, 2));
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error processing withdrawal: ' . $e->getMessage());
        }
    }
    
    /**
     * Reject a withdrawal
     */
    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        DB::beginTransaction();
        try {
            $withdrawal->markAsRejected(auth()->id(), $request->rejection_reason);
            
            DB::commit();
            
            return redirect()->back()->with('success', 'Withdrawal rejected. Amount has been returned to seller.');
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error rejecting withdrawal: ' . $e->getMessage());
        }
    }
    
    /**
     * Mark as processing
     */
    public function markAsProcessing(Withdrawal $withdrawal)
    {
        $withdrawal->update([
            'status' => Withdrawal::STATUS_PROCESSING,
            'processed_by' => auth()->id()
        ]);
        
        return redirect()->back()->with('success', 'Withdrawal marked as processing.');
    }
    
    /**
     * Sellers dashboard with earnings information
     */
    public function sellersDashboard()
    {
        $sellers = Seller::with(['user', 'restaurants', 'territories'])
            ->withSum('commissions', 'seller_commission_amount')
            ->withCount(['restaurants', 'territories'])
            ->get()
            ->map(function ($seller) {
                $seller->pending_withdrawals = Withdrawal::where('seller_id', $seller->id)
                    ->where('status', 'pending')->sum('amount');
                $seller->total_withdrawn = Withdrawal::where('seller_id', $seller->id)
                    ->where('status', 'completed')->sum('amount');
                return $seller;
            });
        
        // General statistics
        $generalStats = [
            'total_sellers' => $sellers->count(),
            'active_sellers' => $sellers->where('user.is_active', true)->count(),
            'local_sellers' => $sellers->where('seller_type', 'local')->count(),
            'territorial_sellers' => $sellers->where('seller_type', 'territorial')->count(),
            'total_commissions' => $sellers->sum('commissions_sum_seller_commission_amount'),
            'total_pending_withdrawals' => $sellers->sum('pending_withdrawals'),
            'total_withdrawn' => $sellers->sum('total_withdrawn'),
        ];
        
        return view('admin.sellers.dashboard', compact('sellers', 'generalStats'));
    }
    
    /**
     * View seller financial details
     */
    public function sellerDetails(Seller $seller)
    {
        $seller->load(['user', 'restaurants', 'commissions.restaurant', 'commissions.order']);
        
        // Seller statistics
        $stats = [
            'total_earnings' => $seller->total_earnings,
            'available_balance' => $seller->available_balance,
            'total_restaurants' => $seller->restaurants->count(),
            'active_restaurants' => $seller->restaurants->where('is_active', true)->count(),
            'pending_commissions' => $seller->commissions()->where('status', 'pending')->sum('seller_commission_amount'),
            'paid_commissions' => $seller->commissions()->where('status', 'paid')->sum('seller_commission_amount'),
        ];
        
        // Seller withdrawals
        $withdrawals = Withdrawal::where('seller_id', $seller->id)
            ->with('processedBy')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Recent commissions
        $recentCommissions = $seller->commissions()
            ->with(['restaurant', 'order'])
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();
        
        return view('admin.sellers.show', compact('seller', 'stats', 'withdrawals', 'recentCommissions'));
    }
    
    /**
     * Payment reports
     */
    public function reports(Request $request)
    {
        $period = $request->get('period', 'month'); // month, quarter, year
        
        $startDate = match($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth()
        };
        
        $endDate = now()->endOfDay();
        
        // Report data
        $reportData = [
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_withdrawals' => Withdrawal::whereBetween('created_at', [$startDate, $endDate])->count(),
            'total_amount' => Withdrawal::whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
            'completed_withdrawals' => Withdrawal::where('status', 'completed')
                ->whereBetween('processed_at', [$startDate, $endDate])->count(),
            'completed_amount' => Withdrawal::where('status', 'completed')
                ->whereBetween('processed_at', [$startDate, $endDate])->sum('amount'),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'pending_amount' => Withdrawal::where('status', 'pending')->sum('amount'),
        ];
        
        // Top sellers by withdrawals
        $topSellers = Seller::with('user')
            ->whereHas('withdrawals', function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('processed_at', [$startDate, $endDate]);
            })
            ->withSum(['withdrawals' => function($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                      ->whereBetween('processed_at', [$startDate, $endDate]);
            }], 'amount')
            ->orderByDesc('withdrawals_sum_amount')
            ->limit(10)
            ->get();
        
        return view('admin.withdrawals.reports', compact('reportData', 'topSellers'));
    }
}
