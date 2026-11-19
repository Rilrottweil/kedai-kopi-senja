<?php

use App\Http\Controllers\DataAwalImportController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ManajerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isKasir()) {
        return redirect()->route('kasir.pos');
    }

    if ($user->isManajer()) {
        return redirect('/manajer/dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute Khusus Kasir (Dilindungi Middleware Auth)
Route::middleware(['auth'])->prefix('kasir')->name('kasir.')->group(function () {
    // POS Buat Pesanan
    Route::get('/pos', [KasirController::class, 'pos'])->name('pos');
    Route::post('/pos', [KasirController::class, 'storeOrder'])->name('orders.store');
    // Daftar Pesanan & Struk
    Route::get('/pesanan', [KasirController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{id}/struk', [KasirController::class, 'struk'])->name('orders.struk');
    Route::patch('/pesanan/{id}/status', [KasirController::class, 'updateStatus'])->name('orders.status');
    Route::post('/pesanan/{id}/batal', [KasirController::class, 'cancelOrder'])->name('orders.batal');
    // Layanan Reset Password Pelanggan (Butir 12)
    Route::get('/pelanggan', [KasirController::class, 'customerService'])->name('customer');
    Route::post('/pelanggan/{id}/reset-password', [KasirController::class, 'resetCustomerPassword'])->name('customer.reset');
});

// Rute Khusus Manajer (Dilindungi Middleware Auth)
Route::middleware(['auth'])->prefix('manajer')->name('manajer.')->group(function () {
    Route::get('/dashboard', [ManajerController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-awal', [DataAwalImportController::class, 'index'])->name('data-awal');
    Route::post('/data-awal', [DataAwalImportController::class, 'store'])->name('data-awal.import');

    // Kelola Bahan
    Route::get('/bahan', [ManajerController::class, 'ingredients'])->name('ingredients');
    Route::post('/bahan', [ManajerController::class, 'storeIngredient'])->name('ingredients.store');
    Route::patch('/bahan/{id}/min-stock', [ManajerController::class, 'updateMinStock'])->name('ingredients.min_stock');
    // Catat Stok Masuk
    Route::get('/stok-masuk', [ManajerController::class, 'stockIn'])->name('stock_in');
    Route::post('/stok-masuk', [ManajerController::class, 'storeStockIn'])->name('stock_in.store');
    // Integrasi Supplier API
    Route::post('/supplier/sync', [ManajerController::class, 'syncSupplier'])->name('supplier.sync');

    // Kelola Menu & Komposisi Resep (UC10 & UC11)
    Route::get('/menu', [ManajerController::class, 'menus'])->name('menus');
    Route::post('/menu', [ManajerController::class, 'storeMenu'])->name('menus.store');
    Route::patch('/menu/{id}/toggle', [ManajerController::class, 'toggleMenuStatus'])->name('menus.toggle');
    Route::post('/menu/{id}/recipe', [ManajerController::class, 'updateRecipe'])->name('menus.recipe.update');
    Route::delete('/menu/{id}/recipe/{recipeId}', [ManajerController::class, 'destroyRecipeItem'])->name('menus.recipe.destroy');

    // Laporan Penjualan & Margin (UC13 & UC14)
    Route::get('/laporan', [ManajerController::class, 'reports'])->name('reports');
});

require __DIR__.'/auth.php';
