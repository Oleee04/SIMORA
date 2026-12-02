<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Pemetaan nama role ke kode role di database.
     */
    private const ROLE_MAP = [
        'admin' => '0',
        'superadmin' => '0', // Super Admin disatukan ke Admin (0)
        'kasir' => '3',
        'customer' => '2',
        'penjual' => '4',
        'showroom' => '4',
        'mitra' => '4',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Silakan login terlebih dahulu.'], 401);
            }

            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        // Tolak dan logout otomatis jika akun sudah diblokir/dinonaktifkan
        if ((int) $user->status === 0) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun Anda sedang nonaktif atau diblokir.'], 403);
            }

            return redirect()->route('login')->with('error', 'Akun Anda sedang nonaktif atau diblokir.');
        }

        $userRole = (string) $user->role;

        $allowedRoles = array_map(function (string $role) {
            $key = strtolower(trim($role));

            return self::ROLE_MAP[$key] ?? $key;
        }, $roles);

        if (!in_array($userRole, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki hak akses ke halaman ini.'], 403);
            }

            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
