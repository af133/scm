<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Exports\ProdukExport;
use Maatwebsite\Excel\Facades\Excel;

use App\Http\Controllers\{
    Autentifikasi,
    Supplier,
    Produks,
    Pemesanans,
    Dashboard,
    Gaji,
    Akumulasi,
    ForecastingController,
    ImportController
};

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/', [Autentifikasi::class, 'index'])->name('login.index');
    Route::post('/login/store', [Autentifikasi::class, 'login'])->name('login');

    // Upload CSV
    Route::get('/upload-csv', [ImportController::class, 'index'])->name('csv.index');
    Route::post('/upload-csv', [ImportController::class, 'import'])->name('csv.import');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [Dashboard::class,'index'])->name('dashboard');

    /*
    |-------------------------------------------
    | Akun
    |-------------------------------------------
    */
    Route::get('/tambahAkun', fn() => view('akun.tambahAkun'))->name('tambahAkun');
    Route::post('/tambahAkun/storage', [Autentifikasi::class, 'create'])->name('akun.store');

    /*
    |-------------------------------------------
    | Supply
    |-------------------------------------------
    */
    Route::prefix('supply')->group(function () {
        Route::get('/', [Supplier::class, 'SupplyShow'])->name('supply.index');
        Route::get('/create', [Supplier::class, 'create'])->name('supply.create');
        Route::get('/{id}/edit', [Supplier::class, 'edit'])->name('supply.edit');
        Route::post('/store', [Supplier::class, 'store'])->name('supply.store');
        Route::put('/{id}', [Supplier::class, 'update'])->name('supply.update');
        Route::post('/konfirmasi/{id}', [Supplier::class, 'konfirmasi'])->name('supply.konfirmasi');
        Route::post('/pemasok', [Supplier::class, 'pemasokStore'])->name('pemasok.store');
        Route::post('/jenissupply', [Supplier::class, 'jenisSupplyStore'])->name('jenissupply.store');
        Route::get('/export', [Supplier::class, 'excel'])->name('supply.export');
    });

    /*
    |-------------------------------------------
    | Produk
    |-------------------------------------------
    */
    Route::prefix('produk')->group(function () {
        Route::get('/', [Produks::class, 'show'])->name('produk.index');
        Route::get('/create', [Produks::class, 'created'])->name('produk.create');
        Route::get('/{id}/edit', [Produks::class, 'edit'])->name('produk.edit');
        Route::put('/{id}', [Produks::class, 'update'])->name('produk.update');
        Route::post('/store', [Produks::class, 'store'])->name('produk.store');
        Route::post('/konfirmasi/{id}', [Produks::class, 'konfirmasi'])->name('produk.konfirmasi');
        Route::get('/export', [Produks::class, 'excel'])->name('produk.export');
    });

    /*
    |-------------------------------------------
    | Pemesanan
    |-------------------------------------------
    */
    Route::prefix('pemesanan')->group(function () {
        Route::get('/', [Pemesanans::class, 'index'])->name('pemesanan.index');
        Route::get('/edit', [Pemesanans::class, 'index'])->name('pemesanan.edit');
        Route::get('/create', [Pemesanans::class, 'create'])->name('pemesanan.create');
        Route::post('/store', [Pemesanans::class, 'store'])->name('pemesanan.store');
        Route::get('/export', [Pemesanans::class, 'excel'])->name('pemesanan.export');
        Route::post('/ubah-status/{id}', [Pemesanans::class, 'ubahStatus'])->name('pemesanan.ubahStatus');
    });

    /*
    |-------------------------------------------
    | Forecasting
    |-------------------------------------------
    */
    Route::get('/forecasting', [ForecastingController::class, 'index'])->name('forecasting.index');

    /*
    |-------------------------------------------
    | Gaji
    |-------------------------------------------
    */
    Route::prefix('gaji')->group(function () {
        Route::get('/', [Gaji::class, 'index'])->name('gaji.index');
        Route::get('/create', [Gaji::class, 'create'])->name('gaji.create');
        Route::post('/', [Gaji::class, 'store'])->name('gaji.store');
        Route::get('/{id}/edit', [Gaji::class, 'edit'])->name('gaji.edit');
        Route::put('/{id}', [Gaji::class, 'update'])->name('gaji.update');
        Route::get('/export', [Gaji::class, 'export'])->name('gaji.export');
    });

    /*
    |-------------------------------------------
    | Akumulasi & Transaksi
    |-------------------------------------------
    */
    Route::get('/akumulasi', [Akumulasi::class, 'index'])->name('akumulasi.index');
    Route::get('/transaksi/export', [Akumulasi::class, 'export'])->name('transaksi.export');

    /*
    |-------------------------------------------
    | Setting & Profile
    |-------------------------------------------
    */
    Route::get('/setting', [Autentifikasi::class, 'setting'])->name('setting.index');
    Route::post('/profile', [Autentifikasi::class, 'update'])->name('profile.update');

    /*
    |-------------------------------------------
    | Logout
    |-------------------------------------------
    */
    Route::post('/logout', [Autentifikasi::class, 'logout'])->name('logout');
});
