<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SellerInvitationLink;
use App\Models\InvitationLinkClick;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Agent;

class InvitationTrackingController extends Controller
{
    /**
     * Handle invitation link redirection and tracking
     */
    public function redirect(Request $request, string $invitationCode)
    {
        // Buscar el enlace de invitación usando unique_code
        $invitationLink = SellerInvitationLink::where('unique_code', $invitationCode)
            ->where('is_active', true)
            ->first();

        if (!$invitationLink) {
            // Redirigir a página de error o home si el enlace no existe
            return redirect()->route('home')->with('error', 'Invalid invitation link');
        }

        // Verificar si el enlace ha expirado
        if ($invitationLink->expires_at && $invitationLink->expires_at->isPast()) {
            return redirect()->route('home')->with('error', 'This invitation link has expired');
        }

        // Verificar límite de usos
        if ($invitationLink->max_uses && $invitationLink->total_clicks >= $invitationLink->max_uses) {
            return redirect()->route('home')->with('error', 'This invitation link has reached its usage limit');
        }

        // Registrar el click
        $this->registerClick($request, $invitationLink);

        // Construir URL de destino
        $destinationUrl = $this->buildDestinationUrl($invitationLink, $request);

        // Guardar información de tracking en sesión
        session([
            'invitation_link_id' => $invitationLink->id,
            'invitation_code' => $invitationCode,
            'click_tracked_at' => now()
        ]);

        // Redirigir al destino con parámetros de tracking
        return redirect($destinationUrl);
    }

    /**
     * Track conversion when a restaurant registers
     */
    public function trackConversion(Request $request)
    {
        try {
            $invitationLinkId = session('invitation_link_id');
            $invitationCode = session('invitation_code');

            if (!$invitationLinkId || !$invitationCode) {
                return response()->json(['success' => false, 'message' => 'No tracking session found']);
            }

            // Obtener el último click de esta sesión
            $recentClick = InvitationLinkClick::where('invitation_link_id', $invitationLinkId)
                ->where('ip_address', $request->ip())
                ->where('created_at', '>=', now()->subHours(24)) // Ventana de 24 horas para conversión
                ->latest()
                ->first();

            if (!$recentClick) {
                return response()->json(['success' => false, 'message' => 'No recent click found']);
            }

            // Verificar si ya fue marcado como convertido
            if ($recentClick->converted_at) {
                return response()->json(['success' => true, 'message' => 'Already converted']);
            }

            // Marcar como convertido
            DB::transaction(function () use ($recentClick, $invitationLinkId, $request) {
                // Marcar el click como convertido
                $recentClick->update([
                    'converted_at' => now(),
                    'converted' => true,
                    'conversion_value' => $request->get('conversion_value', 0),
                    'restaurant_id' => $request->get('restaurant_id')
                ]);

                // Incrementar contador de conversiones del enlace
                SellerInvitationLink::where('id', $invitationLinkId)
                    ->increment('conversions');

                // Recalcular tasa de conversión
                $this->updateConversionRate($invitationLinkId);

                // Limpiar sesión de tracking
                session()->forget(['invitation_link_id', 'invitation_code', 'click_tracked_at']);
            });

            return response()->json(['success' => true, 'message' => 'Conversion tracked successfully']);

        } catch (\Exception $e) {
            \Log::error('Error tracking conversion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error tracking conversion']);
        }
    }

    /**
     * API endpoint to get invitation link stats
     */
    public function getLinkStats(Request $request, string $invitationCode)
    {
        $invitationLink = SellerInvitationLink::where('unique_code', $invitationCode)
            ->with(['clicks' => function ($query) {
                $query->latest()->limit(100);
            }])
            ->first();

        if (!$invitationLink) {
            return response()->json(['error' => 'Link not found'], 404);
        }

        // Verificar que el usuario tiene acceso a este enlace
        if ($invitationLink->seller_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Estadísticas por día (últimos 30 días)
        $dailyStats = $invitationLink->clicks()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as clicks')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Estadísticas por fuente
        $sourceStats = $invitationLink->clicks()
            ->selectRaw('referer_url as source, COUNT(*) as clicks')
            ->whereNotNull('referer_url')
            ->groupBy('referer_url')
            ->orderByDesc('clicks')
            ->limit(10)
            ->get();

        // Estadísticas por dispositivo
        $deviceStats = $invitationLink->clicks()
            ->selectRaw('device_type, COUNT(*) as clicks')
            ->whereNotNull('device_type')
            ->groupBy('device_type')
            ->orderByDesc('clicks')
            ->get();

        // Estadísticas de conversiones por día
        $conversionStats = $invitationLink->clicks()
            ->selectRaw('DATE(converted_at) as date, COUNT(*) as conversions')
            ->whereNotNull('converted_at')
            ->where('converted_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'link' => $invitationLink,
            'daily_stats' => $dailyStats,
            'source_stats' => $sourceStats,
            'device_stats' => $deviceStats,
            'conversion_stats' => $conversionStats,
            'conversion_rate' => $invitationLink->conversion_rate,
            'total_clicks' => $invitationLink->total_clicks,
            'unique_clicks' => $invitationLink->unique_clicks,
            'conversions' => $invitationLink->conversions
        ]);
    }

    /**
     * Webhook for external conversion tracking
     */
    public function webhookConversion(Request $request)
    {
        $request->validate([
            'invitation_code' => 'required|string',
            'conversion_type' => 'required|string',
            'conversion_value' => 'nullable|numeric',
            'external_id' => 'nullable|string',
            'restaurant_id' => 'nullable|integer'
        ]);

        try {
            $invitationLink = SellerInvitationLink::where('unique_code', $request->invitation_code)
                ->first();

            if (!$invitationLink) {
                return response()->json(['error' => 'Invalid invitation code'], 404);
            }

            // Buscar click reciente que no haya sido convertido
            $recentClick = InvitationLinkClick::where('invitation_link_id', $invitationLink->id)
                ->whereNull('converted_at')
                ->where('created_at', '>=', now()->subDays(7)) // Ventana de 7 días
                ->latest()
                ->first();

            if ($recentClick) {
                DB::transaction(function () use ($recentClick, $invitationLink, $request) {
                    $recentClick->update([
                        'converted_at' => now(),
                        'converted' => true,
                        'conversion_value' => $request->conversion_value ?? 0,
                        'conversion_type' => $request->conversion_type,
                        'external_conversion_id' => $request->external_id,
                        'restaurant_id' => $request->restaurant_id
                    ]);

                    $invitationLink->increment('conversions');
                    $this->updateConversionRate($invitationLink->id);
                });

                return response()->json(['success' => true, 'message' => 'Conversion tracked']);
            }

            return response()->json(['success' => false, 'message' => 'No eligible click found']);

        } catch (\Exception $e) {
            \Log::error('Webhook conversion error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    /**
     * Register a click for tracking
     */
    private function registerClick(Request $request, SellerInvitationLink $invitationLink)
    {
        try {
            $agent = new Agent();
            
            // Preparar datos del click
            $clickData = [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer_url' => $request->header('referer'),
                'landing_page' => $request->fullUrl(),
                'device_type' => $this->getDeviceType($agent),
                'browser' => $agent->browser(),
                'operating_system' => $agent->platform(),
                'session_id' => session()->getId(),
                'fingerprint_hash' => $this->generateFingerprint($request, $agent),
            ];

            // Verificar si es visitante único (por IP en las últimas 24 horas)
            $isUniqueVisitor = !$invitationLink->clicks()
                ->where('ip_address', $clickData['ip_address'])
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            $clickData['is_unique_visitor'] = $isUniqueVisitor;

            // Registrar el click usando el método del modelo
            $invitationLink->registerClick($clickData);

        } catch (\Exception $e) {
            \Log::error('Error registering click: ' . $e->getMessage());
        }
    }

    /**
     * Get device type from agent
     */
    private function getDeviceType(Agent $agent): string
    {
        if ($agent->isMobile()) {
            return 'mobile';
        } elseif ($agent->isTablet()) {
            return 'tablet';
        } elseif ($agent->isDesktop()) {
            return 'desktop';
        }
        return 'unknown';
    }

    /**
     * Generate a fingerprint for tracking
     */
    private function generateFingerprint(Request $request, Agent $agent): string
    {
        $data = [
            $request->ip(),
            $request->userAgent(),
            $agent->browser(),
            $agent->platform(),
            $request->header('accept-language'),
            $request->header('accept-encoding'),
        ];

        return hash('sha256', implode('|', array_filter($data)));
    }

    /**
     * Update conversion rate for an invitation link
     */
    private function updateConversionRate(int $invitationLinkId)
    {
        $link = SellerInvitationLink::find($invitationLinkId);
        if ($link && $link->unique_clicks > 0) {
            $conversionRate = ($link->conversions / $link->unique_clicks) * 100;
            $link->update(['conversion_rate' => round($conversionRate, 2)]);
        }
    }

    /**
     * Build the destination URL with tracking parameters
     */
    private function buildDestinationUrl(SellerInvitationLink $invitationLink, Request $request): string
    {
        // Determinar URL base según el tipo de enlace
        switch ($invitationLink->link_type) {
            case 'registration':
                $baseUrl = route('restaurant.register');
                break;
            case 'landing':
                $baseUrl = route('landing.growth-partner', ['seller' => $invitationLink->seller_id]);
                break;
            case 'promotion':
                $baseUrl = route('promotions.special');
                break;
            default:
                $baseUrl = route('home');
        }

        // Parámetros de tracking
        $params = [
            'ref' => $invitationLink->unique_code,
            'seller_id' => $invitationLink->seller_id
        ];

        // Agregar parámetros UTM si están configurados en el modelo
        if (!empty($invitationLink->utm_parameters)) {
            $params = array_merge($params, $invitationLink->utm_parameters);
        }

        // Agregar parámetros adicionales de la URL original
        foreach (['utm_content', 'utm_term'] as $param) {
            if ($request->has($param) && !isset($params[$param])) {
                $params[$param] = $request->get($param);
            }
        }

        // Construir URL con parámetros
        return $baseUrl . '?' . http_build_query($params);
    }
} 