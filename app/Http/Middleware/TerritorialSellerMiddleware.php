<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TerritorialSellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Check if user is authenticated and has seller role
        if (!$user || $user->role !== 'seller') {
            return redirect('/login')->with('error', 'Access denied. Seller authentication required.');
        }
        
        // Get the seller
        $seller = $user->seller;
        if (!$seller || !$seller->is_active) {
            return redirect('/')->with('error', 'Seller account not found or inactive.');
        }
        
        // Check if seller is territorial
        if (!$seller->isTerritorial()) {
            return redirect()->route('seller.dashboard')
                ->with('error', 'This section is only available for territorial sellers.');
        }
        
        // Add seller to request for easy access in controllers
        $request->merge(['territorial_seller' => $seller]);
        
        return $next($request);
    }
}
