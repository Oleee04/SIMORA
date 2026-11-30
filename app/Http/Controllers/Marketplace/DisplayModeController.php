<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class DisplayModeController extends Controller
{
    public const COOKIE_NAME = 'simora_ui_mode';
    public const VALID_MODES = ['modern', 'simple'];

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:modern,simple',
            'redirect_to' => 'nullable|string|max:500',
        ]);

        $mode = $validated['mode'];

        $request->session()->put(self::COOKIE_NAME, $mode);

        // Simpan preferensi selama 1 tahun (525600 menit)
        $cookie = cookie(self::COOKIE_NAME, $mode, 60 * 24 * 365);

        $redirectTo = $validated['redirect_to'] ?? url()->previous();

        // Pastikan redirect tetap internal agar aman
        if (!is_string($redirectTo) || (!str_starts_with($redirectTo, url('/')) && !str_starts_with($redirectTo, '/'))) {
            $redirectTo = route('beranda');
        }

        // Jika berpindah ke mode sederhana dari URL beranda dengan ?menu=..., bersihkan query menu 3D
        if ($mode === 'simple' && str_contains($redirectTo, 'menu=')) {
            $parsed = parse_url($redirectTo);
            $path = $parsed['path'] ?? '/beranda';
            $redirectTo = $path;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'mode' => $mode,
                'redirect_to' => $redirectTo,
            ])->withCookie($cookie);
        }

        return redirect($redirectTo)->withCookie($cookie);
    }
}
