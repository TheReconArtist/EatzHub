<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RestaurantAssociationController extends Controller
{
    /**
     * Show restaurant associations management page
     */
    public function index()
    {
        // Get all restaurants with their associations
        $restaurants = Restaurant::with(['user', 'seller'])
            ->orderBy('name')
            ->get();

        // Get all users with restaurant role
        $restaurantUsers = User::where('role', 'restaurant')
            ->orderBy('name')
            ->get();

        // Get all sellers
        $sellers = Seller::with('user')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.restaurants.associations', compact('restaurants', 'restaurantUsers', 'sellers'));
    }

    /**
     * Update restaurant-user association
     */
    public function updateAssociation(Request $request, $restaurantId)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'seller_id' => 'required|exists:sellers,id',
        ]);

        $restaurant = Restaurant::findOrFail($restaurantId);
        
        // Log the change for audit
        Log::info('Admin updating restaurant association', [
            'restaurant_id' => $restaurantId,
            'restaurant_name' => $restaurant->name,
            'old_user_id' => $restaurant->user_id,
            'new_user_id' => $request->user_id,
            'old_seller_id' => $restaurant->seller_id,
            'new_seller_id' => $request->seller_id,
            'admin_user_id' => auth()->id(),
        ]);

        // Update the association
        $restaurant->update([
            'user_id' => $request->user_id,
            'seller_id' => $request->seller_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Restaurant association updated successfully',
            'restaurant' => $restaurant->load(['user', 'seller'])
        ]);
    }

    /**
     * Get restaurant details for modal
     */
    public function getRestaurantDetails($restaurantId)
    {
        $restaurant = Restaurant::with(['user', 'seller'])->findOrFail($restaurantId);
        
        return response()->json([
            'restaurant' => $restaurant,
            'available_users' => User::where('role', 'restaurant')->get(),
            'available_sellers' => Seller::where('is_active', true)->with('user')->get(),
        ]);
    }

    /**
     * Check for association issues
     */
    public function checkIssues()
    {
        $issues = [];

        // Check restaurants without user association
        $restaurantsWithoutUser = Restaurant::whereNull('user_id')->get();
        foreach ($restaurantsWithoutUser as $restaurant) {
            $issues[] = [
                'type' => 'no_user',
                'restaurant_id' => $restaurant->id,
                'restaurant_name' => $restaurant->name,
                'message' => 'Restaurant has no user associated'
            ];
        }

        // Check restaurants without seller association
        $restaurantsWithoutSeller = Restaurant::whereNull('seller_id')->get();
        foreach ($restaurantsWithoutSeller as $restaurant) {
            $issues[] = [
                'type' => 'no_seller',
                'restaurant_id' => $restaurant->id,
                'restaurant_name' => $restaurant->name,
                'message' => 'Restaurant has no seller associated'
            ];
        }

        // Check users with restaurant role but no restaurant
        $usersWithoutRestaurant = User::where('role', 'restaurant')
            ->whereNotExists(function ($query) {
                $query->select(\DB::raw(1))
                      ->from('restaurants')
                      ->whereRaw('restaurants.user_id = users.id');
            })
            ->get();

        foreach ($usersWithoutRestaurant as $user) {
            $issues[] = [
                'type' => 'user_no_restaurant',
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'message' => 'User with restaurant role has no restaurant associated'
            ];
        }

        return response()->json(['issues' => $issues]);
    }
}
