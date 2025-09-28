<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    /**
     * Display the notification preferences page.
     */
    public function index(): View
    {
        $notifications = auth()->user()->notification_preferences ?? [
            'order_updates' => true,
            'promotional_offers' => false,
            'new_restaurants' => true,
            'delivery_updates' => true,
            'special_deals' => false,
        ];
        
        return view('customer.notifications.index', compact('notifications'));
    }

    /**
     * Update notification preferences.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'order_updates' => 'boolean',
            'promotional_offers' => 'boolean',
            'new_restaurants' => 'boolean',
            'delivery_updates' => 'boolean',
            'special_deals' => 'boolean',
        ]);

        $notifications = [
            'order_updates' => $request->boolean('order_updates'),
            'promotional_offers' => $request->boolean('promotional_offers'),
            'new_restaurants' => $request->boolean('new_restaurants'),
            'delivery_updates' => $request->boolean('delivery_updates'),
            'special_deals' => $request->boolean('special_deals'),
        ];

        auth()->user()->update(['notification_preferences' => $notifications]);

        return redirect()->route('customer.notifications')->with('success', 'Notification preferences updated successfully.');
    }
} 