
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanApprovalController;
use App\Http\Controllers\LoanReturnController;

Route::redirect('/', '/katalog');

// Area guest/peminjam tanpa login
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{inventory}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{inventory}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{inventory}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{inventory}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [LoanController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [LoanController::class, 'store'])->name('checkout.store');
Route::get('/pengajuan/{loan:transaction_code}', [LoanController::class, 'receipt'])->name('loan.receipt');

// Route Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route Inventaris: Admin dan Aslab
Route::middleware(['auth', 'role:admin|aslab'])->group(function () {
    Route::resource('inventories', InventoryController::class);
    Route::patch('/inventories/{inventory}/repair', [InventoryController::class, 'repair'])
        ->name('inventories.repair');
});

// Route Kategori dan Lokasi: Admin saja
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('locations', LocationController::class)->except('show');
});

// Persetujuan peminjaman: Admin dan Aslab
Route::middleware(['auth', 'role:admin|aslab'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/peminjaman', [LoanApprovalController::class, 'index'])->name('loans.index');
        Route::get('/peminjaman/{loan}', [LoanApprovalController::class, 'show'])->name('loans.show');
        Route::patch('/peminjaman/{loan}/setujui', [LoanApprovalController::class, 'approve'])->name('loans.approve');
        Route::patch('/peminjaman/{loan}/tolak', [LoanApprovalController::class, 'reject'])->name('loans.reject');
        Route::get('/pengembalian', [LoanReturnController::class, 'index'])->name('returns.index');
        Route::get('/pengembalian/{loan}', [LoanReturnController::class, 'create'])->name('returns.create');
        Route::post('/pengembalian/{loan}', [LoanReturnController::class, 'store'])->name('returns.store');
    });