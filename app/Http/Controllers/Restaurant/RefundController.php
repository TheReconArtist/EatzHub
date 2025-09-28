<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;

class RefundController extends Controller
{
    /**
     * Mostrar listado de solicitudes de devolución para el restaurante.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        if (!$restaurant) {
            abort(403, 'You do not have an associated restaurant');
        }
        
        $query = Order::with(['user', 'items.product'])
            ->where('restaurant_id', $restaurant->id)
            ->whereIn('status', ['refund_requested', 'refund_approved', 'refund_rejected', 'refund_partial', 'refunded'])
            ->whereHas('user'); // Solo órdenes con usuarios válidos
            
        // Filtros
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Ordenar
        $query->orderBy('created_at', 'desc');
        
        $refunds = $query->paginate(10);
        
        return view('restaurant.refunds.index', compact('refunds'));
    }
    
    /**
     * Mostrar detalles de una solicitud de devolución.
     */
    public function show($id)
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        if (!$restaurant) {
            abort(403, 'You do not have an associated restaurant');
        }
        
        $order = Order::with(['user', 'items.product', 'restaurant'])
            ->where('restaurant_id', $restaurant->id)
            ->findOrFail($id);
            
        // Verificar que la orden tenga una solicitud de devolución
        if (!in_array($order->status, ['refund_requested', 'refund_approved', 'refund_rejected', 'refund_partial', 'refunded'])) {
            abort(404, 'This order does not have a refund request');
        }
        
        return view('restaurant.refunds.show', compact('order'));
    }
    
    /**
     * Aprobar una solicitud de devolución.
     */
    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        if (!$restaurant) {
            abort(403, 'You do not have an associated restaurant');
        }
        
        $order = Order::where('restaurant_id', $restaurant->id)
            ->findOrFail($id);
            
        // Verificar que la orden tenga una solicitud de devolución pendiente
        if ($order->status !== 'refund_requested') {
            return back()->with('error', 'This request has already been processed or is not in request status');
        }
        
        // Validar los datos del formulario
        $validated = $request->validate([
            'refund_admin_notes' => 'nullable|string|max:1000',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Actualizar la orden
            $order->update([
                'status' => 'refund_approved',
                'refund_admin_notes' => $validated['refund_admin_notes'] ?? null,
                'approved_refund_amount' => $order->refund_amount, // Aprobamos el monto completo
                'refund_response_at' => now(),
                'refund_responded_by' => $user->id,
            ]);
            
            // Aquí podríamos implementar lógica para procesar el reembolso real
            // (con una pasarela de pago, etc.)
            
            // Notificar al cliente
            // TODO: Implementar sistema de notificaciones
            
            DB::commit();
            
            return redirect()->route('restaurant.refunds.index')
                ->with('success', 'The refund request has been approved');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing the request: ' . $e->getMessage());
        }
    }
    
    /**
     * Rechazar una solicitud de devolución.
     */
    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        if (!$restaurant) {
            abort(403, 'You do not have an associated restaurant');
        }
        
        $order = Order::where('restaurant_id', $restaurant->id)
            ->findOrFail($id);
            
        // Verificar que la orden tenga una solicitud de devolución pendiente
        if ($order->status !== 'refund_requested') {
            return back()->with('error', 'This request has already been processed or is not in request status');
        }
        
        // Validar los datos del formulario
        $validated = $request->validate([
            'refund_admin_notes' => 'required|string|max:1000', // Requerimos una razón para el rechazo
        ]);
        
        DB::beginTransaction();
        
        try {
            // Actualizar la orden
            $order->update([
                'status' => 'refund_rejected',
                'refund_admin_notes' => $validated['refund_admin_notes'],
                'approved_refund_amount' => 0, // No hay reembolso
                'refund_response_at' => now(),
                'refund_responded_by' => $user->id,
            ]);
            
            // Notificar al cliente
            // TODO: Implementar sistema de notificaciones
            
            DB::commit();
            
            return redirect()->route('restaurant.refunds.index')
                ->with('success', 'The refund request has been rejected');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing the request: ' . $e->getMessage());
        }
    }
    
    /**
     * Aprobar parcialmente una solicitud de devolución.
     */
    public function partialApprove(Request $request, $id)
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        if (!$restaurant) {
            abort(403, 'You do not have an associated restaurant');
        }
        
        $order = Order::where('restaurant_id', $restaurant->id)
            ->findOrFail($id);
            
        // Verificar que la orden tenga una solicitud de devolución pendiente
        if ($order->status !== 'refund_requested') {
            return back()->with('error', 'This request has already been processed or is not in request status');
        }
        
        // Validar los datos del formulario
        $validated = $request->validate([
            'refund_admin_notes' => 'nullable|string|max:1000',
            'approved_refund_amount' => 'required|numeric|min:0.01|max:' . $order->refund_amount,
        ]);
        
        DB::beginTransaction();
        
        try {
            // Actualizar la orden
            $order->update([
                'status' => 'refund_partial',
                'refund_admin_notes' => $validated['refund_admin_notes'] ?? null,
                'approved_refund_amount' => $validated['approved_refund_amount'],
                'refund_response_at' => now(),
                'refund_responded_by' => $user->id,
            ]);
            
            // Aquí podríamos implementar lógica para procesar el reembolso parcial
            // (con una pasarela de pago, etc.)
            
            // Notificar al cliente
            // TODO: Implementar sistema de notificaciones
            
            DB::commit();
            
            return redirect()->route('restaurant.refunds.index')
                ->with('success', 'The refund request has been partially approved');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing the request: ' . $e->getMessage());
        }
    }
}
