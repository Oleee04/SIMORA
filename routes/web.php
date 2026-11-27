<?php 
 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http; 
use App\Http\Controllers\BerandaController; 
use App\Http\Controllers\LoginController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TopsisController;
use App\Http\Controllers\ElectreController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\DisplayModeController;
use App\Models\Order;

Route::get('/', function () { 
    return redirect()->route('beranda');
});

Route::get('/lokasi', function () {
    return view('lokasi');
})->name('lokasi');

Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

Route::get('/cara-beli', function () {
    return view('cara-beli');
})->name('cara-beli');


// Route untuk callback Midtrans
Route::post('/midtrans/callback', [OrderController::class, 'callback']);


// Backend Routes
Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])
    ->name('backend.beranda')
    ->middleware('auth'); 
 
// Login/Logout Routes (Backend dialihkan ke Single Login SIMORA)
Route::get('backend/login', function () {
    return redirect()->route('login');
})->name('backend.login'); 

Route::post('backend/login', [LoginController::class, 'authenticate']); 

Route::post('backend/logout', [LoginController::class, 'logout'])
    ->name('backend.logout'); 


// Route untuk User 
Route::resource('backend/user', UserController::class, ['as' => 'backend'])
    ->middleware('auth'); 

Route::put('backend/user/{user}', [UserController::class, 'update'])
    ->name('backend.user.update');


// Route untuk laporan user 
Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])
    ->name('backend.laporan.formuser')
    ->middleware('auth'); 

Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])
    ->name('backend.laporan.cetakuser')
    ->middleware('auth'); 
 

// Route untuk Pesanan/Order Backend
Route::get('backend/pesanan', [OrderController::class, 'index'])
    ->name('backend.pesanan.index')
    ->middleware('auth');

Route::get('backend/pesanan/proses', [OrderController::class, 'statusProses'])
    ->name('pesanan.proses')
    ->middleware('auth');

Route::get('backend/pesanan/selesai', [OrderController::class, 'statusSelesai'])
    ->name('pesanan.selesai')
    ->middleware('auth');

Route::get('backend/pesanan/detail/{id}', [OrderController::class, 'statusDetail'])
    ->name('pesanan.detail')
    ->middleware('auth');

Route::put('backend/pesanan/update/{id}', [OrderController::class, 'statusUpdate'])
    ->name('pesanan.update')
    ->middleware('auth');

Route::get('backend/pesanan/invoice/{id}', [OrderController::class, 'invoiceBackend'])
    ->name('pesanan.invoice')
    ->middleware('auth');


// Route untuk laporan pesanan
Route::get('backend/laporan/formorderproses', [OrderController::class, 'formOrderProses'])
    ->name('backend.laporan.formorderproses')
    ->middleware('auth');

Route::post('backend/laporan/cetakorderproses', [OrderController::class, 'cetakOrderProses'])
    ->name('backend.laporan.cetakorderproses')
    ->middleware('auth');

Route::get('backend/laporan/penjualan', [OrderController::class, 'laporanPenjualan'])
    ->name('backend.laporan.penjualan')
    ->middleware('auth');

Route::post('backend/laporan/penjualan/filter', [OrderController::class, 'filterLaporanPenjualan'])
    ->name('backend.laporan.penjualan.filter')
    ->middleware('auth');

Route::get('backend/laporan/penjualan/reset', [OrderController::class, 'resetLaporanPenjualan'])
    ->name('backend.laporan.penjualan.reset')
    ->middleware('auth');

Route::get(
    'backend/laporan/penjualan/cetak',
    [OrderController::class, 'cetakLaporanPenjualan']
)->name('backend.laporan.penjualan.cetak')
 ->middleware('auth');

Route::post('backend/laporan/cetakorderselesai', [OrderController::class, 'cetakOrderSelesai'])
    ->name('backend.laporan.cetakorderselesai')
    ->middleware('auth');


// Route untuk Produk 
Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])
    ->middleware('auth'); 

// Route untuk menambahkan foto 
Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])
    ->name('backend.foto_produk.store')
    ->middleware('auth'); 

// Route untuk menghapus foto
Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])
    ->name('backend.foto_produk.destroy')
    ->middleware('auth');

// Route untuk laporan produk 
Route::get('/backend/produk/export/excel', [ProdukController::class, 'exportExcel'])
    ->name('backend.produk.export.excel');

Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])
    ->name('backend.laporan.formproduk')
    ->middleware('auth'); 

Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])
    ->name('backend.laporan.cetakproduk')
    ->middleware('auth');


// Route untuk Customer 
Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])
    ->middleware('auth');

Route::get('/backend/customer', [CustomerController::class, 'index'])
    ->name('backend.customer.index');

Route::get('backend/customer/{id}', [CustomerController::class, 'show'])
    ->name('backend.customer.show');


// Route untuk TOPSIS
Route::get('backend/topsis', [TopsisController::class, 'index'])->name('backend.topsis.index')->middleware('auth');
Route::get('backend/topsis/manual', [TopsisController::class, 'manual'])->name('backend.topsis.manual')->middleware('auth');
Route::post('backend/topsis/manual', [TopsisController::class, 'prosesManual'])->name('backend.topsis.prosesManual')->middleware('auth');
Route::post('backend/topsis/manual/reset', [TopsisController::class, 'resetManual'])->name('backend.topsis.resetManual')->middleware('auth');
Route::get('backend/topsis/tentang', [TopsisController::class, 'tentang'])->name('backend.topsis.tentang')->middleware('auth');
Route::post('backend/topsis/upload', [TopsisController::class, 'uploadExcel'])->name('backend.topsis.upload')->middleware('auth');
Route::get('/topsis/download-excel', [TopsisController::class, 'downloadExcel'])->name('backend.topsis.downloadExcel')->middleware('auth');
Route::get('backend/topsis/hasil', [TopsisController::class, 'hasil'])->name('backend.topsis.hasil')->middleware('auth');
Route::get('backend/topsis/upload', function () {
    return redirect()->route('backend.topsis.index');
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

// Realtime Showroom Motors API
Route::get('/api/showroom-motors', [ProdukController::class, 'apiShowroomMotors'])
    ->name('api.showroom.motors');

// Marketplace Routes: Jual / Titip Jual Motor
Route::get('/jual-motor', [ProdukController::class, 'jualMotor'])
    ->name('jual.motor');
Route::post('/jual-motor', [ProdukController::class, 'prosesJualMotor'])
    ->name('jual.motor.proses');

// Unified Login Routes (Admin & Customer satu pintu)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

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
    return view('v_login.register');
})->name('customer.register.form');

Route::post('/register', [CustomerController::class, 'register'])
    ->name('customer.register');

// Logout 
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('customer.logout');


// Sinkronisasi unit motor dari 3D Showroom ke Keranjang Belanja
Route::match(['get', 'post'], '/cart/sync-showroom', [OrderController::class, 'syncShowroom'])
    ->name('order.syncShowroom');

// Group route untuk customer 
Route::middleware('is.customer')->group(function () { 

    Route::get('/customer/akun/{id_user}', [CustomerController::class, 'akun']) 
    ->name('customer.akun'); 

    Route::put('/customer/updateakun/{id_user}', [CustomerController::class, 'updateAkun']) 
        ->name('customer.updateakun'); 
 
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