<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login di salah satu guard
        $user = null;
        $userRole = null;

        // Cek guard admin
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $userRole = $user->getRole();
        }
        // Cek guard petugas
        elseif (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
            $userRole = $user->getRole();
        }
        // Cek guard masyarakat
        elseif (Auth::guard('masyarakat')->check()) {
            $user = Auth::guard('masyarakat')->user();
            $userRole = 'masyarakat'; // Masyarakat tidak punya level table
        }

        // Jika tidak ada user yang login
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        // Cek apakah role user sesuai dengan yang diizinkan
        if (!in_array($userRole, $roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden - Insufficient privileges'], 403);
            }
            abort(403, 'Forbidden - Insufficient privileges');
        }

        return $next($request);
    }
}
