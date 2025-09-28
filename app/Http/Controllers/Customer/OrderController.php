<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of customer orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['restaurant'])
            ->where('user_id', Auth::id())
            ->latest();
            
        // Apply status filter if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Apply date filters if provided
        if ($request->has('date') && $request->date) {
            switch ($request->date) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'this_week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
                case 'last_month':
                    $query->whereMonth('created_at', now()->subMonth()->month)
                          ->whereYear('created_at', now()->subMonth()->year);
                    break;
            }
        }
        
        $orders = $query->paginate(10);
        
        return view('customer.orders', compact('orders'));
    }
    
    /**
     * Display details of a specific order
     */
    public function show($id)
    {
        $order = Order::with(['items.product', 'restaurant', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('customer.orders.show', compact('order'));
    }
}
