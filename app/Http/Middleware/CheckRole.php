<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }
        
        $user = Auth::user();
        
        // Si es admin tiene acceso a todo
        if ($user->role === 'admin') {
            return $next($request);
        }
        
        // Verificar si el usuario tiene el rol requerido
        if ($user->role !== $role) {
            return redirect('/')->with('error', 'You do not have permission to access this section.');
        }
        
        return $next($request);
    }
}
