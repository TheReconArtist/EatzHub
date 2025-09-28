<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the user's notifications.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Obtener notificaciones para el usuario según su rol
        if ($user->role === 'admin') {
            // Administradores ven todas las notificaciones
            $notifications = Notification::latest()->paginate(15);
        } elseif ($user->role === 'restaurant') {
            // Restaurantes ven sus propias notificaciones
            $restaurant = $user->restaurant;
            
            if ($restaurant) {
                $notifications = Notification::where(function($query) use ($user, $restaurant) {
                    $query->where('user_id', $user->id)
                          ->orWhere('restaurant_id', $restaurant->id);
                })->latest()->paginate(15);
            } else {
                $notifications = Notification::where('user_id', $user->id)
                                             ->latest()
                                             ->paginate(15);
            }
        } else {
            // Clientes ven solo sus propias notificaciones
            $notifications = Notification::where('user_id', $user->id)
                                         ->latest()
                                         ->paginate(15);
        }
        
        return view('notifications.index', compact('notifications'));
    }
    
    /**
     * Get unread notifications for the current user.
     */
    public function getUnread()
    {
        $user = Auth::user();
        
        // Obtener notificaciones no leídas según el rol
        if ($user->role === 'admin') {
            // Administradores ven todas las notificaciones no leídas
            $unreadCount = Notification::whereNull('read_at')->count();
            $notifications = Notification::whereNull('read_at')
                                         ->latest()
                                         ->take(5)
                                         ->get();
        } elseif ($user->role === 'restaurant') {
            // Restaurantes ven sus propias notificaciones no leídas
            $restaurant = $user->restaurant;
            
            if ($restaurant) {
                $unreadCount = Notification::where(function($query) use ($user, $restaurant) {
                    $query->where('user_id', $user->id)
                          ->orWhere('restaurant_id', $restaurant->id);
                })->whereNull('read_at')->count();
                
                $notifications = Notification::where(function($query) use ($user, $restaurant) {
                    $query->where('user_id', $user->id)
                          ->orWhere('restaurant_id', $restaurant->id);
                })->whereNull('read_at')
                  ->latest()
                  ->take(5)
                  ->get();
            } else {
                $unreadCount = Notification::where('user_id', $user->id)
                                           ->whereNull('read_at')
                                           ->count();
                                           
                $notifications = Notification::where('user_id', $user->id)
                                             ->whereNull('read_at')
                                             ->latest()
                                             ->take(5)
                                             ->get();
            }
        } else {
            // Clientes ven solo sus propias notificaciones no leídas
            $unreadCount = Notification::where('user_id', $user->id)
                                       ->whereNull('read_at')
                                       ->count();
                                       
            $notifications = Notification::where('user_id', $user->id)
                                         ->whereNull('read_at')
                                         ->latest()
                                         ->take(5)
                                         ->get();
        }
        
        return response()->json([
            'unread_count' => $unreadCount,
            'notifications' => $notifications
        ]);
    }
    
    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Verificar que el usuario actual tiene permiso para marcar esta notificación
        $user = Auth::user();
        
        if ($user->role === 'admin' || 
            $notification->user_id === $user->id || 
            ($user->role === 'restaurant' && $user->restaurant && $notification->restaurant_id === $user->restaurant->id)) {
            
            $notification->markAsRead();
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false, 'message' => 'No tienes permiso para realizar esta acción'], 403);
    }
    
    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        // Marcar como leídas según el rol
        if ($user->role === 'admin') {
            // Administradores marcan todas como leídas
            Notification::whereNull('read_at')->update(['read_at' => now()]);
        } elseif ($user->role === 'restaurant') {
            // Restaurantes marcan sus propias notificaciones
            $restaurant = $user->restaurant;
            
            if ($restaurant) {
                Notification::where(function($query) use ($user, $restaurant) {
                    $query->where('user_id', $user->id)
                          ->orWhere('restaurant_id', $restaurant->id);
                })->whereNull('read_at')
                  ->update(['read_at' => now()]);
            } else {
                Notification::where('user_id', $user->id)
                           ->whereNull('read_at')
                           ->update(['read_at' => now()]);
            }
        } else {
            // Clientes marcan solo sus propias notificaciones
            Notification::where('user_id', $user->id)
                       ->whereNull('read_at')
                       ->update(['read_at' => now()]);
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Delete a notification.
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Verificar que el usuario actual tiene permiso para eliminar esta notificación
        $user = Auth::user();
        
        if ($user->role === 'admin' || 
            $notification->user_id === $user->id || 
            ($user->role === 'restaurant' && $user->restaurant && $notification->restaurant_id === $user->restaurant->id)) {
            
            $notification->delete();
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false, 'message' => 'No tienes permiso para realizar esta acción'], 403);
    }
} 