<?php

use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\CustomerOrderController;
use App\Http\Middleware\AuthenticateApiToken;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Kedai Kopi Senja - Modul Pelanggan Mobile (Android APK)
| Memenuhi Butir Wajib Penerimaan UKK RPL 2026/2027: Butir 12, 13, 14
|--------------------------------------------------------------------------
*/

Route::prefix('customer')->group(function () {

    // 1. Publik: Registrasi (Butir 12) & Login (Butir 13)
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('api.customer.register');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('api.customer.login');
    
    // 2. Publik: Daftar Menu Aktif & Ketersediaan Stok
    Route::get('/menus', [CustomerOrderController::class, 'menus'])->name('api.customer.menus');

    // 3. Terlindungi Token Bearer (Otentikasi Pelanggan)
    Route::middleware(AuthenticateApiToken::class)->group(function () {
        // Profil Akun & Status must_change_password
        Route::get('/me', [CustomerAuthController::class, 'me'])->name('api.customer.me');
        
        // Ubah Password Wajib / Mandiri (Butir 13)
        Route::post('/change-password', [CustomerAuthController::class, 'changePassword'])->name('api.customer.change_password');

        // Pemesanan Mandiri Meja 1-10 & Riwayat (Butir 14)
        Route::post('/orders', [CustomerOrderController::class, 'storeOrder'])->name('api.customer.orders.store');
        Route::get('/orders', [CustomerOrderController::class, 'myOrders'])->name('api.customer.orders.index');
        Route::get('/orders/{id}', [CustomerOrderController::class, 'showOrder'])->name('api.customer.orders.show');
    });

});
