<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response 
    { 
        if (auth()->check()) { 
            if (auth()->user()->role == 2 || auth()->user()->role == '2') {
                return $next($request); 
            }
            // Jika admin mengakses rute customer
            return redirect()->route('backend.beranda');
        } 
 
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.'); 
    } 
}
