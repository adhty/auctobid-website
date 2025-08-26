<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PrivilegeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $privilege): Response
    {
        // Dapatkan user dan role saat ini
        $user = null;
        $userRole = null;

        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $userRole = $user->getRole();
        } elseif (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
            $userRole = $user->getRole();
        } elseif (Auth::guard('masyarakat')->check()) {
            $user = Auth::guard('masyarakat')->user();
            $userRole = 'masyarakat';
        }

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        // Definisi privilege berdasarkan tabel yang diberikan
        $privileges = [
            'login' => ['administrator', 'petugas', 'masyarakat'],
            'logout' => ['administrator', 'petugas', 'masyarakat'],
            'registrasi' => ['administrator', 'masyarakat'],
            'pendataan_barang' => ['administrator', 'petugas'],
            'penawaran' => ['masyarakat'],
            'membuka_menutup_lelang' => ['petugas'],
            'generate_laporan' => ['administrator', 'petugas'],
        ];

        // Cek apakah privilege ada
        if (!isset($privileges[$privilege])) {
            abort(500, 'Privilege not defined');
        }

        // Cek apakah user memiliki privilege
        if (!in_array($userRole, $privileges[$privilege])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden - Insufficient privileges'], 403);
            }
            abort(403, 'Anda tidak memiliki akses untuk fitur ini');
        }

        return $next($request);
    }
}
