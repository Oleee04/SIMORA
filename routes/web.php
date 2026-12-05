<?php 
 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http; 
use App\Http\Controllers\Marketplace\BerandaController; 
use App\Http\Controllers\Auth\ForgotPasswordOtpController;
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Marketplace\ProdukController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Admin\TopsisController;
use App\Http\Controllers\Customer\UlasanController;
use App\Http\Controllers\Customer\ChatController;
use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Http\Controllers\Customer\IklanSayaController;
use App\Http\Controllers\Customer\MarketplaceInteraksiController;
use App\Http\Controllers\Admin\MerkController;
use App\Http\Controllers\Admin\EscrowController;
use App\Http\Controllers\Customer\NotifikasiPencarianController;
use App\Http\Controllers\Penjual\PenjualController;
use App\Models\Order;

Route::get('/', function () { 
    return redirect()->route('beranda');
});

Route::get('/lokasi', function () {
    return view('pages.lokasi');
})->name('lokasi');

Route::get('/tentang-kami', function () {
    return view('pages.about');
})->name('about');

Route::get('/cara-beli', function () {
    return view('pages.cara-beli');
})->name('cara-beli');


// Route untuk callback Midtrans
Route::post('/midtrans/callback', [OrderController::class, 'callback']);


// Login/Logout Routes (Backend dialihkan ke Single Login SIMORA)
Route::get('backend/login', function () {
    return redirect()->route('login');
})->name('backend.login');

Route::post('backend/login', [LoginController::class, 'authenticate']);

Route::post('backend/logout', [LoginController::class, 'logout'])
    ->name('backend.logout')
    ->middleware('auth');

// Seluruh Rute Backend Wajib Login & Role Admin (0). Super Admin sudah disatukan ke Admin (0).
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('backend/showroom', [UserController::class, 'showrooms'])
        ->name('backend.showroom.index');

    Route::resource('backend/user', UserController::class, ['as' => 'backend']);

    Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])
        ->name('backend.laporan.formuser');

    Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])
        ->name('backend.laporan.cetakuser');

    Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])
        ->name('backend.beranda');

    Route::get('backend/statistik', [BerandaController::class, 'statistikBackend'])
        ->name('backend.statistik');

    // Profil Saya (Admin & Super Admin — role tidak bisa diubah lewat form)
    Route::get('backend/profil', [UserController::class, 'profile'])
        ->name('backend.profil');
    Route::put('backend/profil', [UserController::class, 'updateProfile'])
        ->name('backend.profil.update');

    // Verifikasi Penjual (Admin & Super Admin)
    Route::post('backend/user/{id}/verify', [UserController::class, 'toggleVerified'])
        ->name('backend.user.verify');

    // Route untuk Pesanan/Order Backend
    Route::get('backend/pesanan', [OrderController::class, 'index'])
        ->name('backend.pesanan.index');

    Route::get('backend/pesanan/proses', [OrderController::class, 'statusProses'])
        ->name('pesanan.proses');

    Route::get('backend/pesanan/selesai', [OrderController::class, 'statusSelesai'])
        ->name('pesanan.selesai');

    Route::get('backend/pesanan/detail/{id}', [OrderController::class, 'statusDetail'])
        ->name('pesanan.detail');

    Route::put('backend/pesanan/update/{id}', [OrderController::class, 'statusUpdate'])
        ->name('pesanan.update');

    Route::get('backend/pesanan/invoice/{id}', [OrderController::class, 'invoiceBackend'])
        ->name('pesanan.invoice');

    // Keuangan Admin: Pencairan Dana Showroom, Komisi Platform, Refund & Sengketa
    Route::get('backend/pencairan', [EscrowController::class, 'adminPencairanIndex'])
        ->name('backend.pencairan.index');
    Route::post('backend/pencairan/{id}/approve', [EscrowController::class, 'adminApprovePencairan'])
        ->name('backend.pencairan.approve');
    Route::post('backend/pencairan/{id}/reject', [EscrowController::class, 'adminRejectPencairan'])
        ->name('backend.pencairan.reject');
    Route::post('backend/komisi', [EscrowController::class, 'adminUpdateKomisi'])
        ->name('backend.komisi.update');

    Route::get('backend/refund', [EscrowController::class, 'adminRefundIndex'])
        ->name('backend.refund.index');
    Route::post('backend/refund/{idOrder}/proses', [EscrowController::class, 'adminProcessRefund'])
        ->name('backend.refund.proses');
    Route::post('backend/sengketa/{idOrder}/cairkan', [EscrowController::class, 'adminReleaseDisputeToSeller'])
        ->name('backend.sengketa.cairkan');

    // Route untuk laporan pesanan
    Route::get('backend/laporan/formorderproses', [OrderController::class, 'formOrderProses'])
        ->name('backend.laporan.formorderproses');

    Route::post('backend/laporan/cetakorderproses', [OrderController::class, 'cetakOrderProses'])
        ->name('backend.laporan.cetakorderproses');

    Route::get('backend/laporan/penjualan', [OrderController::class, 'laporanPenjualan'])
        ->name('backend.laporan.penjualan');

    Route::post('backend/laporan/penjualan/filter', [OrderController::class, 'filterLaporanPenjualan'])
        ->name('backend.laporan.penjualan.filter');

    Route::get('backend/laporan/penjualan/reset', [OrderController::class, 'resetLaporanPenjualan'])
        ->name('backend.laporan.penjualan.reset');

    Route::get('backend/laporan/penjualan/cetak', [OrderController::class, 'cetakLaporanPenjualan'])
        ->name('backend.laporan.penjualan.cetak');

    Route::post('backend/laporan/cetakorderselesai', [OrderController::class, 'cetakOrderSelesai'])
        ->name('backend.laporan.cetakorderselesai');

    // Route untuk Produk & Review Iklan
    Route::get('backend/review-iklan', [ProdukController::class, 'reviewIndex'])
        ->name('backend.review.index');

    Route::get('backend/produk/export/excel', [ProdukController::class, 'exportExcel'])
        ->name('backend.produk.export.excel');

    Route::post('backend/produk/{id}/approve', [ProdukController::class, 'approve'])
        ->name('backend.produk.approve');

    Route::post('backend/produk/{id}/reject', [ProdukController::class, 'reject'])
        ->name('backend.produk.reject');

    Route::post('backend/produk/{id}/unggulan', [ProdukController::class, 'toggleUnggulan'])
        ->name('backend.produk.unggulan');

    Route::get('backend/produk/{id}/dokumen', [ProdukController::class, 'downloadDokumen'])
        ->name('backend.produk.dokumen');

    Route::get('backend/produk/foto-showroom-tidak-tersedia', [ProdukController::class, 'missingShowroomPhotos'])
        ->name('backend.produk.missing_photos');

    Route::post('backend/produk/foto-showroom-tidak-tersedia', [ProdukController::class, 'destroyShowroomProductsWithoutPhotos'])
        ->name('backend.produk.delete_missing_photos');

    Route::post('backend/produk/bulk-delete', [ProdukController::class, 'bulkDestroy'])
        ->name('backend.produk.bulk_destroy');

    Route::resource('backend/produk', ProdukController::class, ['as' => 'backend']);

    // Route untuk Kelola Merk Motor (Admin)
    Route::get('backend/merk', [MerkController::class, 'index'])->name('backend.merk.index');
    Route::post('backend/merk', [MerkController::class, 'store'])->name('backend.merk.store');
    Route::put('backend/merk/{id}', [MerkController::class, 'update'])->name('backend.merk.update');
    Route::delete('backend/merk/{id}', [MerkController::class, 'destroy'])->name('backend.merk.destroy');

    // Moderasi Laporan Iklan & Penjual (Admin)
    Route::get('backend/laporan-pengguna', [MarketplaceInteraksiController::class, 'adminLaporanIndex'])
        ->name('backend.laporan_pengguna.index');
    Route::post('backend/laporan-pengguna/{id}/status', [MarketplaceInteraksiController::class, 'adminLaporanStatus'])
        ->name('backend.laporan_pengguna.status');
    Route::post('backend/laporan-pengguna/{id}/sembunyikan-iklan', [MarketplaceInteraksiController::class, 'adminLaporanHideAd'])
        ->name('backend.laporan_pengguna.hide_ad');
    Route::post('backend/laporan-pengguna/{id}/blokir-akun', [MarketplaceInteraksiController::class, 'adminLaporanBlockUser'])
        ->name('backend.laporan_pengguna.block_user');
    Route::get('backend/laporan-pengguna/{id}/chat/{percakapanId}', [MarketplaceInteraksiController::class, 'adminInspectChat'])
        ->name('backend.laporan_pengguna.inspect_chat');

    // Route untuk menambahkan & menghapus foto produk
    Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])
        ->name('backend.foto_produk.store');

    Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])
        ->name('backend.foto_produk.destroy');

    // Route untuk laporan produk
    Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])
        ->name('backend.laporan.formproduk');

    Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])
        ->name('backend.laporan.cetakproduk');

    // Route untuk Customer
    Route::resource('backend/customer', CustomerController::class, ['as' => 'backend']);

    // Route untuk TOPSIS
    Route::get('backend/topsis', [TopsisController::class, 'index'])->name('backend.topsis.index');
    Route::get('backend/topsis/kriteria', [TopsisController::class, 'kriteria'])->name('backend.topsis.kriteria');
    Route::put('backend/topsis/kriteria', [TopsisController::class, 'updateKriteria'])->name('backend.topsis.kriteria.update');
    Route::get('backend/topsis/template-excel', [TopsisController::class, 'downloadTemplate'])->name('backend.topsis.templateExcel');
    Route::get('backend/topsis/manual', [TopsisController::class, 'manual'])->name('backend.topsis.manual');
    Route::post('backend/topsis/manual', [TopsisController::class, 'prosesManual'])->name('backend.topsis.prosesManual');
    Route::post('backend/topsis/manual/reset', [TopsisController::class, 'resetManual'])->name('backend.topsis.resetManual');
    Route::get('backend/topsis/tentang', [TopsisController::class, 'tentang'])->name('backend.topsis.tentang');
    Route::post('backend/topsis/upload', [TopsisController::class, 'uploadExcel'])->name('backend.topsis.upload');
    Route::get('/topsis/download-excel', [TopsisController::class, 'downloadExcel'])->name('backend.topsis.downloadExcel');
    Route::get('backend/topsis/hasil', [TopsisController::class, 'hasil'])->name('backend.topsis.hasil');
    Route::get('backend/topsis/upload', function () {
        return redirect()->route('backend.topsis.index');
    });
});


// Frontend Routes
Route::get('/beranda', [BerandaController::class, 'index'])
    ->name('beranda');

// Preferensi Tampilan (Modern 3D vs Sederhana)
Route::post('/preferensi-tampilan', [DisplayModeController::class, 'update'])
    ->name('ui.mode.update');


// Produk Routes
Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])
    ->name('produk.detail');

Route::get('/produk/kategori/{id}', [ProdukController::class, 'produkKategori'])
    ->name('produk.kategori');

Route::get('/produk/all', [ProdukController::class, 'produkAll'])
    ->name('produk.all');

// Realtime Showroom Brands & Motors API (untuk Showroom 3D Tirai per Merk)
Route::get('/api/showroom-brands', [ProdukController::class, 'apiShowroomBrands'])
    ->name('api.showroom.brands');

Route::get('/api/showroom-motors', [ProdukController::class, 'apiShowroomMotors'])
    ->name('api.showroom.motors');

// =========================================================================
// PORTAL PENJUAL / SHOWROOM (Role 4 — Hanya Data Miliknya Sendiri)
// =========================================================================
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/', [PenjualController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [PenjualController::class, 'profil'])->name('showroom.profil');
    Route::put('/profil', [PenjualController::class, 'updateProfil'])->name('showroom.profil.update');
    Route::delete('/profil', [PenjualController::class, 'destroyAkun'])->name('showroom.akun.destroy');
    Route::get('/rekening', [PenjualController::class, 'rekening'])->name('rekening');
    Route::put('/rekening', [PenjualController::class, 'updateRekening'])->name('rekening.update');

    // Produk Saya (Daftar dapat dilihat, namun tambah/ubah/ajukan wajib showroom terverifikasi Admin)
    Route::get('/produk', [PenjualController::class, 'produkIndex'])->name('produk.index');
    Route::middleware('verified.penjual')->group(function () {
        Route::get('/produk/tambah', [PenjualController::class, 'produkCreate'])->name('produk.create');
        Route::post('/produk', [PenjualController::class, 'produkStore'])->name('produk.store');
        Route::get('/produk/{id}/edit', [PenjualController::class, 'produkEdit'])->name('produk.edit');
        Route::put('/produk/{id}', [PenjualController::class, 'produkUpdate'])->name('produk.update');
        Route::patch('/produk/{id}/km', [PenjualController::class, 'produkUpdateKm'])->name('produk.update_km');
        Route::delete('/produk/foto/{fotoId}', [PenjualController::class, 'produkDestroyFoto'])->name('produk.foto.destroy');
        Route::delete('/produk/{id}', [PenjualController::class, 'produkDestroy'])->name('produk.destroy');
        Route::post('/produk/{id}/submit-review', [PenjualController::class, 'produkSubmitReview'])->name('produk.submit_review');
    });

    Route::get('/pesanan', [PenjualController::class, 'pesananIndex'])->name('pesanan.index');
    Route::post('/pesanan/{idOrder}/konfirmasi-pembayaran', [EscrowController::class, 'penjualKonfirmasiPembayaran'])->name('pesanan.konfirmasi_pembayaran');
    Route::post('/pesanan/{idOrder}/serah-terima', [EscrowController::class, 'penjualSerahTerima'])->name('pesanan.serah_terima');
    Route::get('/chat', [PenjualController::class, 'chatIndex'])->name('chat.index');
    Route::get('/janji-cek', [PenjualController::class, 'janjiIndex'])->name('janji.index');
    Route::get('/saldo', [PenjualController::class, 'saldoIndex'])->name('saldo.index');
    Route::post('/saldo/ajukan', [EscrowController::class, 'penjualAjukanPencairan'])->name('saldo.ajukan');
    Route::get('/laporan', [PenjualController::class, 'laporanIndex'])->name('laporan.index');
    Route::get('/ulasan', [PenjualController::class, 'ulasanIndex'])->name('ulasan.index');
});

// Alias rute lama ke Portal Penjual
Route::middleware(['auth', 'role:penjual'])->group(function () {
    Route::get('/jual-motor', fn () => redirect()->route('penjual.produk.create'))->name('jual.motor');
    Route::get('/iklan-saya', fn () => redirect()->route('penjual.produk.index'))->name('iklan.saya.index');
});

// Dokumen surat rahasia (STNK/BPKB): hanya pemilik unit & Admin (dicek di server)
Route::get('/produk/{id}/dokumen', [ProdukController::class, 'downloadDokumen'])
    ->middleware('auth')
    ->name('produk.dokumen');

// Interaksi Marketplace (Wajib Login)
Route::middleware('auth')->group(function () {

    // Chat, Tawar Harga, & Janji Cek Motor
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/mulai/{id_produk}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}/pesan', [ChatController::class, 'send'])->middleware('throttle:30,1')->name('chat.send');
    Route::post('/chat/tawaran/{pesanId}/respon', [ChatController::class, 'respondOffer'])->name('chat.offer.respond');
    Route::post('/janji-cek/{id_produk}', [ChatController::class, 'storeJanjiCek'])->name('janji.store');
    Route::post('/janji-cek/{id}/status', [ChatController::class, 'updateJanjiStatus'])->name('janji.status');

    // Favorit, Ulasan Penjual, & Laporan
    Route::get('/favorit', [MarketplaceInteraksiController::class, 'favoritIndex'])->name('favorit.index');
    Route::post('/favorit/{id_produk}', [MarketplaceInteraksiController::class, 'favoritToggle'])->name('favorit.toggle');
    Route::post('/penjual/{id_user}/ulasan', [MarketplaceInteraksiController::class, 'storeUlasanPenjual'])->middleware('throttle:20,1')->name('penjual.ulasan.store');
    Route::post('/laporan', [MarketplaceInteraksiController::class, 'storeLaporan'])->middleware('throttle:20,1')->name('laporan.store');

    // Notifikasi & Simpan Pencarian
    Route::get('/notifikasi', [NotifikasiPencarianController::class, 'notifikasiIndex'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/baca', [NotifikasiPencarianController::class, 'markRead'])->name('notifikasi.read');
    Route::post('/notifikasi/baca-semua', [NotifikasiPencarianController::class, 'markAllRead'])->name('notifikasi.readAll');
    Route::get('/pencarian-tersimpan', [NotifikasiPencarianController::class, 'pencarianIndex'])->name('pencarian.simpan.index');
    Route::post('/pencarian-tersimpan', [NotifikasiPencarianController::class, 'pencarianStore'])->name('pencarian.simpan.store');
    Route::delete('/pencarian-tersimpan/{id}', [NotifikasiPencarianController::class, 'pencarianDestroy'])->name('pencarian.simpan.destroy');
});

// Bandingkan Motor, Rekomendasi SPK TOPSIS, & Profil Publik Penjual (dapat diakses tanpa login)
Route::get('/rekomendasi-spk', [TopsisController::class, 'rekomendasiPublik'])->name('spk.rekomendasi');
Route::get('/bandingkan', [MarketplaceInteraksiController::class, 'bandingkanIndex'])->name('bandingkan.index');
Route::post('/bandingkan/{id_produk}', [MarketplaceInteraksiController::class, 'bandingkanToggle'])->name('bandingkan.toggle');
Route::post('/bandingkan-reset', [MarketplaceInteraksiController::class, 'bandingkanReset'])->name('bandingkan.reset');
Route::get('/penjual/{id_user}', [MarketplaceInteraksiController::class, 'profilPenjual'])->name('penjual.profil');

// Unified Login Routes (Admin & Customer satu pintu)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:15,1')->name('login.post');

// Lupa Password via OTP Email
Route::get('/lupa-password', [ForgotPasswordOtpController::class, 'showRequestForm'])->name('password.request');
Route::post('/lupa-password/kirim-otp', [ForgotPasswordOtpController::class, 'sendOtp'])->middleware('throttle:5,1')->name('password.email');
Route::get('/lupa-password/verifikasi', [ForgotPasswordOtpController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/lupa-password/verifikasi', [ForgotPasswordOtpController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.reset.update');

// Kompatibilitas alias rute
Route::get('/customer-login', function () {
    return redirect()->route('login');
})->name('customer.login.form');

Route::post('/customer-login', [LoginController::class, 'authenticate'])->name('customer.login');

// API Google Auth Routes
Route::get('/auth/redirect', [CustomerController::class, 'redirect'])
    ->name('auth.redirect'); 

Route::get('/auth/google/callback', [CustomerController::class, 'callback'])
    ->name('auth.callback'); 

// Halaman register customer
Route::get('/register', function () {
    return view('auth.register');
})->name('customer.register.form');

Route::post('/register', [CustomerController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('customer.register');

// Logout 
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('customer.logout');


// Kompatibilitas alias /keranjang -> /cart
Route::get('/keranjang', function () {
    return redirect()->route('order.cart');
});

// Sinkronisasi unit motor dari 3D Showroom ke Keranjang Belanja
Route::match(['get', 'post'], '/cart/sync-showroom', [OrderController::class, 'syncShowroom'])
    ->name('order.syncShowroom');

// Group route untuk customer 
Route::middleware('is.customer')->group(function () { 

    Route::get('/customer/akun/{id_user}', [CustomerController::class, 'akun']) 
    ->name('customer.akun'); 

    Route::put('/customer/updateakun/{id_user}', [CustomerController::class, 'updateAkun']) 
        ->name('customer.updateakun');

    Route::delete('/customer/akun/{id_user}', [CustomerController::class, 'destroyOwnAccount'])
        ->name('customer.akun.destroy');
 
    // Route keranjang belanja 
    Route::post('add-to-cart/{id}', [OrderController::class, 'addToCart'])
        ->name('order.addToCart'); 

    Route::get('cart', [OrderController::class, 'viewCart'])
        ->name('order.cart'); 

    Route::post('cart/update/{id}', [OrderController::class, 'updateCart'])
        ->name('order.updateCart'); 

    Route::delete('/cart/remove/{id}', [OrderController::class, 'removeFromCart'])
        ->name('order.removeCart');


    // Route untuk proses checkout
    // POST dipakai saat klik checkout dari keranjang.
    Route::post('checkout', [OrderController::class, 'checkout'])
        ->name('order.checkout');

    // GET dipakai untuk menampilkan halaman checkout dan supaya refresh tidak error.
    Route::get('checkout', [OrderController::class, 'checkoutPage'])
        ->name('order.checkout.page');
    

    // Route untuk history order
    Route::get('/history', [OrderController::class, 'orderHistory'])
        ->name('order.history');

    Route::get('/history/{id}', [OrderController::class, 'statusDetail'])
        ->name('order.detail');

    Route::get('/history/{id}/invoice', [OrderController::class, 'invoiceFrontend'])
        ->name('order.invoice');

    Route::post('/history/{idOrder}/konfirmasi-selesai', [EscrowController::class, 'customerKonfirmasiSelesai'])
        ->name('order.konfirmasi_selesai');

    Route::post('/history/{idOrder}/sengketa', [EscrowController::class, 'customerBukaSengketa'])
        ->name('order.sengketa');


    // Route untuk pengiriman
    Route::get('/order/select-shipping', [OrderController::class, 'selectShipping'])
        ->name('order.selectshipping');

    Route::post('/order/set-shipping', [OrderController::class, 'setShipping'])
        ->name('order.setshipping');


    // Route untuk pembayaran
    Route::get('/order/selectpayment', [OrderController::class, 'selectPayment'])
        ->name('order.selectpayment');

    Route::get('/order/complete', [OrderController::class, 'complete'])
        ->name('order.complete');

    Route::post('/force-paid/{id}', [OrderController::class, 'forcePaid'])
        ->name('order.forcePaid');

    Route::post('/order/update-payment-method/{id}', [OrderController::class, 'updatePaymentMethod'])
        ->name('order.updatePaymentMethod');

        // Route untuk ulasan
    Route::get('/ulasan/{id_orderItem}/create', [UlasanController::class, 'create'])
        ->name('ulasan.create');

    Route::post('/ulasan/{id_orderItem}', [UlasanController::class, 'store'])
        ->name('ulasan.store');

    

});