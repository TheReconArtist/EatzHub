<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Events\OrderStatusChanged;

class RefundController extends Controller
{
    /**
     * Display refund form for a specific order
     */
    public function showRefundForm($orderId)
    {
        $order = Order::with(['items.product', 'restaurant', 'user'])
            ->findOrFail($orderId);
            
        // Check if user has permission to refund this order
        if (!$this->canRefundOrder($order)) {
            return redirect()->back()->with('error', 'You do not have permission to refund this order.');
        }
        
        // Check if order is eligible for refund
        if (!$order->canBeRefunded()) {
            return redirect()->back()->with('error', 'This order is not eligible for refund.');
        }
        
        return view('refunds.form', compact('order'));
    }
    
    /**
     * Process refund request
     */
    public function processRefund(Request $request, $orderId)
    {
        $order = Order::with(['items.product', 'restaurant'])
            ->findOrFail($orderId);
            
        // Check if user has permission to refund this order
        if (!$this->canRefundOrder($order)) {
            return redirect()->back()->with('error', 'You do not have permission to refund this order.');
        }
        
        // Check if order is eligible for refund
        if (!$order->canBeRefunded()) {
            return redirect()->back()->with('error', 'This order is not eligible for refund.');
        }
        
        // Validate refund data
        $request->validate([
            'refund_reason' => 'required|string|max:255',
            'refund_amount' => 'required|numeric|min:0.01|max:' . $order->total_amount,
            'refund_notes' => 'nullable|string|max:1000',
        ]);
        
        // Process refund in a transaction
        try {
            DB::beginTransaction();
            
            // Save previous status for the event
            $previousStatus = $order->status;
            
            // Update order with refund information
            $order->status = 'refunded';
            $order->refunded_at = now();
            $order->refund_reason = $request->refund_reason;
            $order->refund_amount = $request->refund_amount;
            $order->refund_notes = $request->refund_notes;
            $order->refunded_by = Auth::id();
            $order->save();
            
            // Record financial transaction for accounting
            $this->recordRefundTransaction($order);
            
            // Fire event for order status change
            event(new OrderStatusChanged($order, $previousStatus, 'refunded'));
            
            DB::commit();
            
            // Redirect based on user role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.orders.show', $order->id)
                    ->with('success', 'Order successfully refunded.');
            } else if (Auth::user()->role === 'restaurant') {
                return redirect()->route('restaurant.orders.show', $order->id)
                    ->with('success', 'Order successfully refunded.');
            } else {
                return redirect()->route('customer.orders')
                    ->with('success', 'Order successfully refunded.');
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Refund processing error: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'An error occurred while processing the refund: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * List refunded orders for the current user based on role
     */
    public function listRefunds(Request $request)
    {
        $query = Order::where('status', 'refunded')
            ->with(['restaurant', 'user', 'refundedBy']);
        
        // Filter based on user role
        if (Auth::user()->role === 'restaurant') {
            // Restaurant owners see only their refunds
            $restaurant = Restaurant::where('user_id', Auth::id())->first();
            if (!$restaurant) {
                return redirect()->route('home')->with('error', 'No restaurant associated with your account.');
            }
            
            // Include all branches if this is a main restaurant
            if (!$restaurant->is_branch) {
                $branchIds = $restaurant->branches->pluck('id')->toArray();
                $restaurantIds = array_merge([$restaurant->id], $branchIds);
                $query->whereIn('restaurant_id', $restaurantIds);
            } else {
                $query->where('restaurant_id', $restaurant->id);
            }
        } else if (Auth::user()->role === 'customer') {
            // Customers see only their own refunds
            $query->where('user_id', Auth::id());
        }
        // Admins see all refunds, so no additional filter needed
        
        // Apply date range filters if provided
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('refunded_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('refunded_at', '<=', $request->date_to);
        }
        
        // Paginate results
        $refunds = $query->orderBy('refunded_at', 'desc')->paginate(15);
        
        return view('refunds.index', compact('refunds'));
    }
    
    /**
     * Check if user has permission to refund the order
     */
    private function canRefundOrder(Order $order)
    {
        $user = Auth::user();
        
        // Admins can refund any order
        if ($user->role === 'admin') {
            return true;
        }
        
        // Restaurant owners can refund their own orders
        if ($user->role === 'restaurant') {
            $restaurant = Restaurant::where('user_id', $user->id)->first();
            
            if (!$restaurant) {
                return false;
            }
            
            // Check if order belongs to this restaurant or any of its branches
            if ($restaurant->is_branch) {
                return $order->restaurant_id === $restaurant->id;
            } else {
                $branchIds = $restaurant->branches->pluck('id')->toArray();
                $restaurantIds = array_merge([$restaurant->id], $branchIds);
                return in_array($order->restaurant_id, $restaurantIds);
            }
        }
        
        // Customers can initiate refund requests for their own orders
        if ($user->role === 'customer') {
            return $order->user_id === $user->id;
        }
        
        return false;
    }
    
    /**
     * Record financial transaction for accounting
     */
    private function recordRefundTransaction(Order $order)
    {
        // Calculate commission adjustment
        $commissionAdjustment = 0;
        if ($order->commission_amount > 0) {
            // Calculate prorated commission based on refund amount
            $refundRatio = $order->refund_amount / $order->total_amount;
            $commissionAdjustment = $order->commission_amount * $refundRatio;
        }
        
        // Here we would create accounting entries in a real system
        // For this example, we'll just log the transaction
        Log::info('Refund transaction recorded', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'restaurant_id' => $order->restaurant_id,
            'refund_amount' => $order->refund_amount,
            'commission_adjustment' => $commissionAdjustment,
            'processed_by' => Auth::id(),
            'processed_at' => now()->toDateTimeString(),
        ]);
        
        // In a real implementation, you would create entries in an accounting/transactions table
    }
}
