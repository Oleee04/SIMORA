<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerifiedPenjual
{
    /**
     * Memastikan user adalah Penjual (Role 4) yang sudah diverifikasi oleh Admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        if ((int) $user->status === 0) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Akun Anda sedang diblokir atau nonaktif.');
        }

        if (!$user->isPenjual()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Hanya akun Penjual (Showroom) yang dapat mengakses fitur ini.'], 403);
            }
            abort(403, 'Hanya akun Penjual (Showroom) yang dapat mengakses fitur ini.');
        }

        if (!$user->is_verified) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun showroom Anda belum diverifikasi oleh Admin.'], 403);
            }
            return redirect()->route('beranda')
                ->with('error', 'Akun showroom Anda masih menunggu verifikasi Admin sebelum dapat memasang atau mengelola iklan motor.');
        }

        return $next($request);
    }
}
