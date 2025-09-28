<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Providers\RouteServiceProvider;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        $redirect = $request->query('redirect');
        return view('auth.login', compact('redirect'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        
        // Actualizar la fecha y hora del último inicio de sesión
        $user = Auth::user();
        $user->last_login_at = now();
        $user->save();

        // Verificar si hay una URL de redirección después del login
        if ($request->has('redirect')) {
            return redirect($request->redirect);
        }
        
        // Verificar si hay una URL de redirección en la sesión
        if ($request->session()->has('redirect_after_login')) {
            $redirect = $request->session()->pull('redirect_after_login');
            return redirect($redirect);
        }
        
        $role = auth()->user()->role;
        
        // Redirigir según el rol del usuario
        switch ($role) {
            case 'admin':
                return redirect()->intended(route('admin.dashboard'));
            case 'seller':
                return redirect()->intended(route('seller.dashboard'));
            case 'restaurant':
                return redirect()->intended(route('restaurant.dashboard'));
            case 'customer':
                return redirect()->intended(route('customer.dashboard'));
            default:
                return redirect()->intended(RouteServiceProvider::HOME);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
