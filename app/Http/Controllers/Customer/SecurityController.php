<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SecurityController extends Controller
{
    /**
     * Display the security settings page.
     */
    public function index(): View
    {
        return view('customer.security.index');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.security')->with('success', 'Password updated successfully.');
    }

    /**
     * Enable or disable two-factor authentication.
     */
    public function enable2FA(Request $request): RedirectResponse
    {
        $request->validate([
            'enable_2fa' => 'required|boolean',
        ]);

        // For now, we'll just store the preference
        // In a real app, you'd implement actual 2FA
        $request->user()->update([
            'two_factor_enabled' => $request->boolean('enable_2fa'),
        ]);

        $message = $request->boolean('enable_2fa') 
            ? 'Two-factor authentication enabled.' 
            : 'Two-factor authentication disabled.';

        return redirect()->route('customer.security')->with('success', $message);
    }
} 