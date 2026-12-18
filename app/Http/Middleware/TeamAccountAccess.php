<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeamAccountAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && method_exists($user, 'isTeamAccount') && $user->isTeamAccount()) {
            // Izinkan endpoint beranda hanya sebagai pintu pengalihan.
            // DashboardController akan langsung mengarahkan Tim Kerja ke halaman IKK.
            $teamLandingRedirect = $request->routeIs('dashboard') || $request->is('dashboard');

            $allowed = $teamLandingRedirect || $request->routeIs(
                'monev.ikk-tim-kerja', 'monev.ikk-verval.index',
                'monev.ikk-verval.upload', 'monev.ikk-verval.delete',
                'monev.ikk-verval.validate', 'logout', 'password.update'
            );
            abort_unless($allowed, 403, 'Akun Tim Kerja hanya dapat mengakses Pengukuran IKK Tim Kerja dan Verifikasi & Validasi.');
        }
        return $next($request);
    }
}
