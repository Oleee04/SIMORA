<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Rute pembeli: hanya Customer (Role 2) yang aktif.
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
            return redirect()->route('login')->with('error', 'Akun Anda sedang nonaktif atau diblokir.');
        }

        if ($user->isCustomer()) {
            return $next($request);
        }

        if ($user->isPenjual()) {
            return redirect()->route('penjual.dashboard')
                ->with('error', 'Fitur belanja/checkout hanya untuk akun Customer (Pembeli).');
        }

        // Admin
        return redirect()->route('backend.beranda');
    }
}
