<?php

namespace App\Providers;

use App\Http\Controllers\DisplayModeController;
use App\Models\Produk;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $req = request();
            $storedMode = $req->session()->get(DisplayModeController::COOKIE_NAME)
                ?? $req->cookie(DisplayModeController::COOKIE_NAME);

            $hasChosenUiMode = in_array($storedMode, DisplayModeController::VALID_MODES, true);
            $uiMode = $hasChosenUiMode ? $storedMode : 'modern';

            $view->with([
                'uiMode' => $uiMode,
                'isSimpleMode' => $uiMode === 'simple',
                'hasChosenUiMode' => $hasChosenUiMode,
            ]);
        });

        // Ringkasan keranjang (jumlah & total) untuk satu tombol keranjang di header.
        // Hanya dihitung untuk partial header agar tidak menambah query di setiap view.
        View::composer('v_layouts.partials.header', function ($view) {
            $cartIds = array_keys(session('cart', []));
            $cartProduk = empty($cartIds)
                ? collect()
                : Produk::whereIn('id_produk', $cartIds)->get(['id_produk', 'harga']);

            $view->with([
                'headerCartCount' => $cartProduk->count(),
                'headerCartTotal' => (float) $cartProduk->sum('harga'),
            ]);
        });
    }
}
