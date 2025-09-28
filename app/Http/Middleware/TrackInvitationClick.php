<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SellerInvitationLink;
use App\Models\InvitationLinkClick;
use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Agent;

class TrackInvitationClick
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Solo rastrear si hay código de invitación
        if ($invitationCode = $request->get('ref')) {
            $this->trackClick($request, $invitationCode);
        }

        return $next($request);
    }

    /**
     * Track the invitation link click
     */
    private function trackClick(Request $request, string $invitationCode)
    {
        try {
            // Buscar el enlace de invitación
            $invitationLink = SellerInvitationLink::where('invitation_code', $invitationCode)
                ->where('is_active', true)
                ->first();

            if (!$invitationLink) {
                return;
            }

            // Verificar si el enlace ha expirado
            if ($invitationLink->expires_at && $invitationLink->expires_at->isPast()) {
                return;
            }

            // Verificar límite de usos
            if ($invitationLink->max_uses && $invitationLink->total_clicks >= $invitationLink->max_uses) {
                return;
            }

            // Preparar datos de dispositivo y ubicación
            $agent = new Agent();
            $userAgent = $request->userAgent();
            $ip = $request->ip();
            
            // Detectar información del dispositivo
            $deviceInfo = $this->getDeviceInfo($agent);
            
            // Obtener información de ubicación (simplificado)
            $locationInfo = $this->getLocationInfo($ip);

            // Crear registro de click
            $clickData = [
                'invitation_link_id' => $invitationLink->id,
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'referrer' => $request->header('referer'),
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'os' => $deviceInfo['os'],
                'country' => $locationInfo['country'],
                'city' => $locationInfo['city'],
                'utm_source' => $request->get('utm_source'),
                'utm_medium' => $request->get('utm_medium'),
                'utm_campaign' => $request->get('utm_campaign'),
                'utm_content' => $request->get('utm_content'),
                'utm_term' => $request->get('utm_term'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Verificar si es un click único (misma IP en las últimas 24 horas)
            $isUniqueClick = !InvitationLinkClick::where('invitation_link_id', $invitationLink->id)
                ->where('ip_address', $ip)
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            $clickData['is_unique'] = $isUniqueClick;

            // Guardar el click en la base de datos
            InvitationLinkClick::create($clickData);

            // Actualizar contadores del enlace de invitación
            DB::transaction(function () use ($invitationLink, $isUniqueClick) {
                $invitationLink->increment('total_clicks');
                
                if ($isUniqueClick) {
                    $invitationLink->increment('unique_clicks');
                }
                
                // Actualizar fecha del último click
                $invitationLink->update(['last_clicked_at' => now()]);
            });

            // Almacenar en sesión para tracking de conversión
            session(['invitation_link_id' => $invitationLink->id]);
            session(['invitation_code' => $invitationCode]);
            session(['click_tracked_at' => now()]);

        } catch (\Exception $e) {
            // Log del error pero no interrumpir la aplicación
            \Log::error('Error tracking invitation click: ' . $e->getMessage(), [
                'invitation_code' => $invitationCode,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }
    }

    /**
     * Get device information from user agent
     */
    private function getDeviceInfo(Agent $agent): array
    {
        $deviceType = 'unknown';
        
        if ($agent->isDesktop()) {
            $deviceType = 'desktop';
        } elseif ($agent->isTablet()) {
            $deviceType = 'tablet';
        } elseif ($agent->isMobile()) {
            $deviceType = 'mobile';
        } elseif ($agent->isRobot()) {
            $deviceType = 'bot';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $agent->browser(),
            'os' => $agent->platform(),
        ];
    }

    /**
     * Get location information from IP
     * Nota: En producción podrías usar servicios como GeoIP2, ipapi.co, etc.
     */
    private function getLocationInfo(string $ip): array
    {
        // Implementación simplificada - en producción usar servicio real
        if ($ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0) {
            return [
                'country' => 'Local',
                'city' => 'Local'
            ];
        }

        try {
            // Ejemplo con un servicio gratuito (rate limited)
            // En producción usar un servicio más robusto
            $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city");
            
            if ($response) {
                $data = json_decode($response, true);
                return [
                    'country' => $data['country'] ?? null,
                    'city' => $data['city'] ?? null
                ];
            }
        } catch (\Exception $e) {
            // Silenciar errores de geolocalización
        }

        return [
            'country' => null,
            'city' => null
        ];
    }
} 