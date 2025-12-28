<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SiteVisit;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $today = now()->toDateString();

        // Cek apakah IP ini sudah berkunjung HARI INI?
        // Jika belum, catat. Jika sudah, abaikan (agar grafik akurat).
        $visit = SiteVisit::where('ip_address', $ip)
                          ->where('visit_date', $today)
                          ->first();

        if (!$visit) {
            SiteVisit::create([
                'ip_address' => $ip,
                'visit_date' => $today,
            ]);
        }

        return $next($request);
    }
}