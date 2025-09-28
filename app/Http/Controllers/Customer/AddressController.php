<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AddressController extends Controller
{
    /**
     * Display the customer's saved addresses.
     */
    public function index(): View
    {
        $addresses = auth()->user()->addresses ?? collect();
        
        return view('customer.addresses.index', compact('addresses'));
    }

    /**
     * Store a new address.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'is_default' => 'boolean',
        ]);

        // For now, we'll store addresses in user preferences
        // In a real app, you'd have a separate addresses table
        $addresses = auth()->user()->addresses ?? collect();
        
        $newAddress = [
            'id' => uniqid(),
            'name' => $request->name,
            'street' => $request->street,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'is_default' => $request->boolean('is_default'),
        ];

        if ($request->boolean('is_default')) {
            $addresses = $addresses->map(function ($address) {
                $address['is_default'] = false;
                return $address;
            });
        }

        $addresses->push($newAddress);
        
        auth()->user()->update(['addresses' => $addresses]);

        return redirect()->route('customer.addresses')->with('success', 'Address saved successfully.');
    }

    /**
     * Update an existing address.
     */
    public function update(Request $request, $addressId): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'is_default' => 'boolean',
        ]);

        $addresses = auth()->user()->addresses ?? collect();
        
        $addresses = $addresses->map(function ($address) use ($request, $addressId) {
            if ($address['id'] === $addressId) {
                $address['name'] = $request->name;
                $address['street'] = $request->street;
                $address['city'] = $request->city;
                $address['state'] = $request->state;
                $address['zip_code'] = $request->zip_code;
                $address['is_default'] = $request->boolean('is_default');
            } else if ($request->boolean('is_default')) {
                $address['is_default'] = false;
            }
            return $address;
        });

        auth()->user()->update(['addresses' => $addresses]);

        return redirect()->route('customer.addresses')->with('success', 'Address updated successfully.');
    }

    /**
     * Delete an address.
     */
    public function destroy($addressId): RedirectResponse
    {
        $addresses = auth()->user()->addresses ?? collect();
        
        $addresses = $addresses->filter(function ($address) use ($addressId) {
            return $address['id'] !== $addressId;
        });

        auth()->user()->update(['addresses' => $addresses]);

        return redirect()->route('customer.addresses')->with('success', 'Address deleted successfully.');
    }
} 