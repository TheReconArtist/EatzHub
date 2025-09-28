<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }
        
        $user = Auth::user();
        
        // Si es admin legacy, permitir acceso
        if ($user->role === 'admin') {
            return $next($request);
        }
        
        // Verificar si el usuario tiene el permiso
        try {
            if (!$user->can($permission)) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'No tienes permiso para realizar esta acción.'], 403);
                }
                return redirect()->back()->with('error', 'You do not have permission to perform this action.');
            }
        } catch (\Exception $e) {
            // Si hay error en la verificación, denegar acceso
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Error verificando permisos.'], 403);
            }
            return redirect()->back()->with('error', 'Error verificando permisos.');
        }
        
        return $next($request);
    }
}
