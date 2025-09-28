<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerInvitationLink;
use App\Models\InvitationLinkClick;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvitationLinkController extends Controller
{
    /**
     * Display a listing of all invitation links
     */
    public function index(Request $request)
    {
        $query = SellerInvitationLink::with(['seller.user']);

        // Filtros
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        if ($request->filled('link_type')) {
            $query->where('link_type', $request->link_type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'expired') {
                $query->where('expires_at', '<', now());
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('unique_code', 'like', "%{$search}%");
            });
        }

        $invitationLinks = $query->orderBy('created_at', 'desc')->paginate(20);

        // Estadísticas generales
        $stats = [
            'total_links' => SellerInvitationLink::count(),
            'active_links' => SellerInvitationLink::where('is_active', true)->count(),
            'total_clicks' => SellerInvitationLink::sum('total_clicks'),
            'total_conversions' => SellerInvitationLink::sum('conversions'),
            'avg_conversion_rate' => SellerInvitationLink::where('unique_clicks', '>', 0)->avg('conversion_rate'),
        ];

        // Sellers para filtro
        $sellers = Seller::with('user')->orderBy('id', 'desc')->get();

        return view('admin.invitation-links.index', compact('invitationLinks', 'stats', 'sellers'));
    }

    /**
     * Show detailed analytics for all links
     */
    public function analytics(Request $request)
    {
        // Datos por día de los últimos 30 días
        $dailyStats = InvitationLinkClick::selectRaw('DATE(created_at) as date, COUNT(*) as clicks, COUNT(CASE WHEN converted = 1 THEN 1 END) as conversions')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top sellers por conversiones
        $topSellers = SellerInvitationLink::select('seller_id', DB::raw('SUM(conversions) as total_conversions'), DB::raw('SUM(total_clicks) as total_clicks'))
            ->with(['seller.user'])
            ->groupBy('seller_id')
            ->orderByDesc('total_conversions')
            ->limit(10)
            ->get();

        // Enlaces más efectivos
        $topLinks = SellerInvitationLink::with(['seller.user'])
            ->where('unique_clicks', '>', 0)
            ->orderByDesc('conversion_rate')
            ->limit(10)
            ->get();

        // Estadísticas por tipo de enlace
        $linkTypeStats = SellerInvitationLink::selectRaw('link_type, COUNT(*) as count, SUM(total_clicks) as clicks, SUM(conversions) as conversions')
            ->groupBy('link_type')
            ->get();

        // Clicks por dispositivo (últimos 30 días)
        $deviceStats = InvitationLinkClick::selectRaw('device_type, COUNT(*) as clicks')
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('device_type')
            ->groupBy('device_type')
            ->get();

        return view('admin.invitation-links.analytics', compact(
            'dailyStats', 'topSellers', 'topLinks', 'linkTypeStats', 'deviceStats'
        ));
    }

    /**
     * Show detailed view of a specific invitation link
     */
    public function show(SellerInvitationLink $invitationLink)
    {
        $invitationLink->load(['seller.user', 'clicks' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(50);
        }]);

        // Estadísticas del enlace por día (últimos 30 días)
        $dailyClicks = $invitationLink->clicks()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as clicks, COUNT(CASE WHEN converted = 1 THEN 1 END) as conversions')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top referrers
        $topReferrers = $invitationLink->clicks()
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
            ->get();

        return view('admin.invitation-links.show', compact(
            'invitationLink', 'dailyClicks', 'topReferrers', 'deviceStats'
        ));
    }

    /**
     * Toggle the active status of an invitation link
     */
    public function toggleStatus(SellerInvitationLink $invitationLink)
    {
        $invitationLink->update([
            'is_active' => !$invitationLink->is_active
        ]);

        $status = $invitationLink->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()->with('success', "Invitation link {$status} successfully.");
    }

    /**
     * Delete an invitation link
     */
    public function destroy(SellerInvitationLink $invitationLink)
    {
        $invitationLink->delete();
        
        return redirect()->back()->with('success', 'Invitation link deleted successfully.');
    }

    /**
     * Show recent activity across all invitation links
     */
    public function activity(Request $request)
    {
        $query = InvitationLinkClick::with(['invitationLink.seller.user']);

        // Filtros
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        if ($request->filled('converted')) {
            if ($request->converted === 'yes') {
                $query->whereNotNull('converted_at');
            } else {
                $query->whereNull('converted_at');
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $clicks = $query->orderBy('created_at', 'desc')->paginate(50);

        // Sellers para filtro
        $sellers = Seller::with('user')->orderBy('id', 'desc')->get();

        return view('admin.invitation-links.activity', compact('clicks', 'sellers'));
    }

    /**
     * Export invitation links data
     */
    public function export(Request $request)
    {
        $query = SellerInvitationLink::with(['seller.user']);

        // Aplicar filtros si existen
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        if ($request->filled('link_type')) {
            $query->where('link_type', $request->link_type);
        }

        $links = $query->get();

        $filename = 'invitation_links_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($links) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'Seller', 'Name', 'Type', 'Unique Code', 'Total Clicks', 
                'Unique Clicks', 'Conversions', 'Conversion Rate (%)', 'Status', 
                'Created At', 'Expires At'
            ]);

            // Data
            foreach ($links as $link) {
                fputcsv($file, [
                    $link->id,
                    $link->seller->user->name ?? 'N/A',
                    $link->name,
                    $link->link_type,
                    $link->unique_code,
                    $link->total_clicks,
                    $link->unique_clicks,
                    $link->conversions,
                    $link->conversion_rate,
                    $link->is_active ? 'Active' : 'Inactive',
                    $link->created_at->format('Y-m-d H:i:s'),
                    $link->expires_at ? $link->expires_at->format('Y-m-d H:i:s') : 'Never',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
