<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ===================
// Auth (Login & Logout)
// ===================

Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest')
    ->name('login.post');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ===================
// Dashboard Redirect by Role
// ===================

Route::get('/dashboard', function () {
    $user = Auth::user();

    if (! $user) {
        return redirect()->route('login');
    }

    switch ($user->level) {
        case 'administrator':
            return redirect()->route('admin.dashboard');
        case 'gudang':
            return redirect()->route('gudang.dashboard');
        case 'produksi':
            return redirect()->route('produksi.dashboard');
        default:
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['username' => 'Level user tidak dikenali.']);
    }
})->middleware(['auth'])->name('dashboard');

// ===================
// Profile
// ===================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===================
// ADMINISTRATOR (Order + Master)
// ===================

Route::middleware(['auth', 'role:administrator'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Controller Group untuk Admin
    Route::controller(AdminController::class)->group(function () {
        // Customer Management
        Route::get('/admin/customer', 'customerIndex')->name('admin.customer.index');
        Route::post('/admin/customer', 'customerStore')->name('admin.customer.store');
        Route::put('/admin/customer/{id}', 'customerUpdate')->name('admin.customer.update');
        Route::delete('/admin/customer/{id}', 'customerDestroy')->name('admin.customer.destroy');

        // Master Supplier
        Route::get('/admin/supplier', 'supplierIndex')->name('admin.supplier.index');
        Route::post('/admin/supplier', 'supplierStore')->name('admin.supplier.store');
        Route::put('/admin/supplier/{id}', 'supplierUpdate')->name('admin.supplier.update');
        Route::delete('/admin/supplier/{id}', 'supplierDestroy')->name('admin.supplier.destroy');

        // MASTER PRODUK (Tabel: nama_produk)
        Route::get('/admin/produk', 'produkIndex')->name('admin.produk.index');
        Route::post('/admin/produk', 'produkStore')->name('admin.produk.store');

        // --- MASTER MATERIAL DI ADMIN CONTROLLER ---
        Route::get('/admin/material', 'materialIndex')->name('master.material.index');
        Route::post('/admin/material', 'materialStore')->name('master.material.store');
        Route::get('/admin/material/{id}/edit', 'materialEdit')->name('master.material.edit');
        Route::put('/admin/material/{id}', 'materialUpdate')->name('master.material.update');
        Route::delete('/admin/material/{id}', 'materialDestroy')->name('master.material.destroy');

        // Order Management
        Route::get('/admin/order', 'orderIndex')->name('admin.order.index');
        Route::get('/admin/order/create', 'orderCreate')->name('admin.order.create');
        Route::post('/admin/order', 'orderStore')->name('admin.order.store');
        Route::patch('/admin/order/{id}/update-status', 'orderUpdateStatus')->name('admin.order.updateStatus');
        Route::delete('/admin/order/{id}', 'orderDestroy')->name('admin.order.destroy');
        Route::delete('/admin/order/{id}/force', [AdminController::class, 'orderForceDelete'])->name('admin.order.forceDelete');
    });

    // Master Material Resource
    Route::resource('master/material', MaterialController::class)->names([
        'index'   => 'master.material.index_resource',
        'create'  => 'master.material.create',
        'store'   => 'master.material.store_resource',
        'edit'    => 'master.material.edit_resource',
        'update'  => 'master.material.update_resource',
        'destroy' => 'master.material.destroy_resource',
    ])->except(['show']);
});

// ===================
// GUDANG
// ===================

Route::middleware(['auth', 'role:gudang'])->group(function () {
    Route::get('/gudang', [GudangController::class, 'dashboard'])->name('gudang.dashboard');

    // Alur Pengambilan Stok untuk Produksi
    Route::get('/gudang/bahan-masuk/material', [GudangController::class, 'bahanMasukMaterialIndex'])
        ->name('gudang.bahan_masuk.material.index');
    Route::post('/gudang/order/ambil-stok/{id}', [GudangController::class, 'ambilStok'])
        ->name('gudang.order.ambil-stok');

    // Hapus order di gudang
    Route::delete('/gudang/order/{id}', [GudangController::class, 'orderDestroy'])
        ->name('gudang.order.destroy');

    // Konfirmasi Produk Jadi dari Produksi
    Route::get('/gudang/bahan-masuk/produksi', [GudangController::class, 'konfirmasiProduksiIndex'])
        ->name('gudang.bahan_masuk.produksi');
    Route::post('/gudang/konfirmasi-produksi/{id}', [GudangController::class, 'konfirmasiSelesaiProduksi'])
        ->name('gudang.konfirmasi_produksi');

    // === STOK MONITORING ===
    // Nama rute varian underscore (dipakai di file bahan.blade.php)
    Route::get('/gudang/stok-bahan-alt', [GudangController::class, 'stokBahan'])->name('gudang.stok_bahan');

    // Nama rute varian titik (dipakai di sidebar / layouts)
    Route::get('/gudang/stok-bahan', [GudangController::class, 'stokBahan'])->name('gudang.stok.bahan');

    Route::get('/gudang/stok-produk', [GudangController::class, 'stokProduk'])->name('gudang.stok.produk');
});

// ===================
// PRODUKSI
// ===================

Route::middleware(['auth', 'role:produksi'])->group(function () {
    Route::get('/produksi', [ProduksiController::class, 'dashboard'])->name('produksi.dashboard');
    Route::get('/produksi/order', [ProduksiController::class, 'orderSiapProduksi'])->name('produksi.order.index');
    Route::post('/produksi/proses/{id_order}', [ProduksiController::class, 'proses'])->name('produksi.proses');
    Route::get('/produksi/riwayat', [ProduksiController::class, 'riwayat'])->name('produksi.riwayat');
});

Route::get('/cek-login-sementara', function () {
    $u = \App\Models\User::where('username', 'abshadmin@gmail.com')->first();

    return [
        'database' => \Illuminate\Support\Facades\DB::connection()->getDatabaseName(),
        'tabel' => (new \App\Models\User)->getTable(),
        'jumlah_user' => \App\Models\User::count(),
        'akun_ada' => (bool) $u,
        'password_cocok' => $u
            ? \Illuminate\Support\Facades\Hash::check('admin123', $u->getAuthPassword())
            : null,
    ];
});

require __DIR__ . '/auth.php';
