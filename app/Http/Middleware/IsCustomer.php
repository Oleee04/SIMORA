<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Rute pembeli/penjual: hanya Customer (2) dan Mitra Showroom (4).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        if ($user->isPembeliPenjual()) {
            return $next($request);
        }

        if ($user->isKasir()) {
            return redirect()->route('kasir.index');
        }

        // Admin / SuperAdmin
        return redirect()->route('backend.beranda');
    }
}
