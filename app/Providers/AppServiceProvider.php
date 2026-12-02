<?php

namespace App\Providers;

use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
        Paginator::useBootstrapFour();

        View::composer('*', function ($view) {
            $req = request();
            $storedMode = ($req->hasSession() ? $req->session()->get(DisplayModeController::COOKIE_NAME) : null)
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
        View::composer('layouts.partials.header', function ($view) {
            $cartIds = array_keys(session('cart', []));
            $cartProduk = empty($cartIds)
                ? collect()
                : Produk::whereIn('id_produk', $cartIds)->get(['id_produk', 'harga', 'stok']);
            $cartQuantities = session('cart', []);
            $negotiatedPrices = Auth::check() && !empty($cartIds)
                ? Percakapan::where('pembeli_id', Auth::user()->id_user)
                    ->whereIn('id_produk', $cartIds)
                    ->whereNotNull('harga_kesepakatan')
                    ->pluck('harga_kesepakatan', 'id_produk')
                    ->all()
                : [];
            $cartCount = $cartProduk->sum(function ($produk) use ($cartQuantities) {
                return min(max(1, (int) ($cartQuantities[$produk->id_produk] ?? 1)), max(1, (int) $produk->stok));
            });
            $cartTotal = $cartProduk->sum(function ($produk) use ($cartQuantities, $negotiatedPrices) {
                $quantity = min(max(1, (int) ($cartQuantities[$produk->id_produk] ?? 1)), max(1, (int) $produk->stok));
                $unitPrice = (float) ($negotiatedPrices[$produk->id_produk] ?? $produk->harga);
                return $unitPrice * $quantity;
            });

            $unreadNotif = Auth::check()
                ? Notifikasi::where('id_user', Auth::user()->id_user)->whereNull('dibaca_at')->count()
                : 0;

            $view->with([
                'headerCartCount' => $cartCount,
                'headerCartTotal' => (float) $cartTotal,
                'headerUnreadNotifCount' => $unreadNotif,
            ]);
        });

        // Badge antrean nyata untuk sidebar & notifikasi topbar backend (hanya di layout backend)
        View::composer('admin.layouts.app', function ($view) {
            $pendingReview = Produk::where('status_iklan', 'Menunggu Review')->count();
            $laporanMasuk = Laporan::whereIn('status', ['baru', 'diproses'])->count();
            $pendingShowroom = User::where('role', '4')
                ->where('status', 1)
                ->where('is_verified', false)
                ->count();

            $view->with([
                'backendPendingReviewCount' => $pendingReview,
                'backendLaporanMasukCount' => $laporanMasuk,
                'backendPendingShowroomCount' => $pendingShowroom,
                'backendTotalAlertCount' => $pendingReview + $laporanMasuk + $pendingShowroom,
            ]);
        });

        View::composer('penjual.layout', function ($view) {
            $unreadChats = 0;
            if (Auth::check()) {
                $uid = Auth::user()->id_user;
                $unreadChats = Pesan::whereHas('percakapan', fn ($query) => $query->where('penjual_id', $uid))
                    ->where('pengirim_id', '!=', $uid)
                    ->whereNull('dibaca_at')
                    ->count();
            }

            $view->with('sellerUnreadChatCount', $unreadChats);
        });
    }
}
