<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RefundRequestController extends Controller
{
    /**
     * Display a form for requesting a refund
     */
    public function showRefundRequestForm($orderId)
    {
        $order = Order::with(['items.product', 'restaurant', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);
            
        // Check if order is eligible for refund
        if (!$order->canBeRefunded()) {
            return redirect()->route('customer.orders')->with('error', 'This order is not eligible for a refund');
        }
        
        return view('customer.orders.refund-request', compact('order'));
    }
    
    /**
     * Process a refund request
     */
    public function submitRefundRequest(Request $request, $orderId)
    {
        $order = Order::with(['items.product', 'restaurant', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);
            
        // Check if order is eligible for refund
        if (!$order->canBeRefunded()) {
            return redirect()->route('customer.orders')->with('error', 'This order is not eligible for a refund');
        }
        
        // Validate the request
        $validated = $request->validate([
            'refund_reason' => 'required|string|max:255',
            'refund_details' => 'required|string|max:1000',
            'refund_amount' => 'required|numeric|min:0.01|max:' . $order->total_amount,
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max per image
        ], [
            'photos.*.image' => __('orders.photo_error_format'),
            'photos.*.mimes' => __('orders.photo_error_format'),
            'photos.*.max' => __('orders.photo_error_size'),
        ]);
        
        // Handle photo uploads if any
        $photosPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('refund-photos', 'public');
                $photosPaths[] = $path;
            }
        }
        
        // Update order status to refund_requested
        $order->update([
            'status' => 'refund_requested',
            'refund_reason' => $validated['refund_reason'],
            'refund_notes' => $validated['refund_details'],
            'refund_amount' => $validated['refund_amount'],
            'refund_photos' => !empty($photosPaths) ? json_encode($photosPaths) : null,
        ]);
        
        // Get restaurant owner and admins to notify
        $restaurantOwner = $order->restaurant->user;
        $admins = User::where('role', 'admin')->get();
        
        // TODO: Send notifications to restaurant and admins about refund request
        // This would typically use Laravel's notification system
        
        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Your refund request has been submitted and is under review');
    }
    
    /**
     * View refund request details (for admins and restaurant owners)
     */
    public function viewRefundDetails($orderId)
    {
        $user = Auth::user();
        $order = Order::with(['items.product', 'restaurant', 'user'])
            ->findOrFail($orderId);
            
        // Ensure user has permission to view (admin, restaurant owner or customer who placed order)
        if (!$user->isAdmin() && 
            $order->restaurant->user_id !== $user->id &&
            $order->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }
        
        return view('refunds.details', compact('order'));
    }
}
