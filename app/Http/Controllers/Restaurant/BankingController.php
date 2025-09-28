<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\RestaurantBankingInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BankingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    /**
     * Show banking information form
     */
    public function index()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->back()->with('error', 'Restaurant not found');
        }

        $bankingInfo = $restaurant->bankingInfo;

        return view('restaurant.settings.banking', compact('bankingInfo'));
    }

    /**
     * Update banking information
     */
    public function update(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->back()->with('error', 'Restaurant not found');
        }

        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_holder_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'routing_number' => 'required|string|max:20',
            'account_type' => ['required', Rule::in(array_keys(RestaurantBankingInfo::getAccountTypes()))],
            'tax_id_type' => ['required', Rule::in(array_keys(RestaurantBankingInfo::getTaxIdTypes()))],
            'tax_id' => 'required|string|max:50',
            'swift_code' => 'nullable|string|max:20',
            'bank_country' => 'required|string|size:2',
        ]);

        try {
            $bankingInfo = RestaurantBankingInfo::updateOrCreate(
                ['restaurant_id' => $restaurant->id],
                [
                    'bank_name' => $request->bank_name,
                    'account_holder_name' => $request->account_holder_name,
                    'account_number' => $request->account_number,
                    'routing_number' => $request->routing_number,
                    'account_type' => $request->account_type,
                    'tax_id_type' => $request->tax_id_type,
                    'tax_id' => $request->tax_id,
                    'swift_code' => $request->swift_code,
                    'bank_country' => $request->bank_country,
                    'is_active' => true,
                ]
            );

            return redirect()->back()->with('success', 'Banking information updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating banking information: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Verify banking information (Admin only)
     */
    public function verify(Request $request, RestaurantBankingInfo $bankingInfo)
    {
        // This would typically be an admin-only function
        $request->validate([
            'verification_notes' => 'nullable|string|max:1000',
        ]);

        $bankingInfo->markAsVerified($request->verification_notes);

        return response()->json([
            'success' => true,
            'message' => 'Banking information verified successfully'
        ]);
    }

    /**
     * Mark as unverified (Admin only)
     */
    public function unverify(Request $request, RestaurantBankingInfo $bankingInfo)
    {
        $request->validate([
            'verification_notes' => 'required|string|max:1000',
        ]);

        $bankingInfo->markAsUnverified($request->verification_notes);

        return response()->json([
            'success' => true,
            'message' => 'Banking information marked as unverified'
        ]);
    }

    /**
     * Get banking status for API
     */
    public function status()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'error' => 'Restaurant not found'
            ], 404);
        }

        $bankingInfo = $restaurant->bankingInfo;

        if (!$bankingInfo) {
            return response()->json([
                'success' => true,
                'status' => 'not_configured',
                'message' => 'Banking information not configured'
            ]);
        }

        $status = 'incomplete';
        if ($bankingInfo->isComplete()) {
            $status = $bankingInfo->isVerified() ? 'verified' : 'pending_verification';
        }

        return response()->json([
            'success' => true,
            'status' => $status,
            'is_complete' => $bankingInfo->isComplete(),
            'is_verified' => $bankingInfo->isVerified(),
            'verified_at' => $bankingInfo->verified_at?->toISOString(),
            'verification_notes' => $bankingInfo->verification_notes,
        ]);
    }

    /**
     * Delete banking information
     */
    public function destroy()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || !$restaurant->bankingInfo) {
            return response()->json([
                'success' => false,
                'error' => 'Banking information not found'
            ], 404);
        }

        try {
            $restaurant->bankingInfo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Banking information deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error deleting banking information: ' . $e->getMessage()
            ], 500);
        }
    }
}
