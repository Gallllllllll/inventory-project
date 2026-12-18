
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
use App\Http\Controllers\ClearanceAdminController;
use App\Http\Controllers\ClearanceController;
use App\Http\Controllers\ReportController;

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

// ===== Surat Bebas Lab (guest) =====
Route::get('/surat-bebas-lab', [ClearanceController::class, 'index'])->name('clearances.index');

Route::get('/surat-bebas-lab/ajukan', [ClearanceController::class, 'create'])->name('clearances.create');
Route::post('/surat-bebas-lab', [ClearanceController::class, 'store'])
    ->middleware('throttle:5,1')->name('clearances.store');

Route::get('/surat-bebas-lab/lacak', [ClearanceController::class, 'trackForm'])->name('clearances.track');
Route::post('/surat-bebas-lab/lacak', [ClearanceController::class, 'trackSubmit'])
    ->middleware('throttle:10,1')->name('clearances.track.submit');

Route::get('/surat-bebas-lab/{clearanceRequest:request_code}', [ClearanceController::class, 'status'])
    ->middleware('throttle:30,1')->name('clearances.status');
Route::get('/surat-bebas-lab/{clearanceRequest:request_code}/unduh', [ClearanceController::class, 'download'])
    ->middleware('throttle:30,1')->name('clearances.download');

Route::get('/verifikasi-surat', [ClearanceController::class, 'verifyForm'])->name('clearances.verify.form');
Route::post('/verifikasi-surat', [ClearanceController::class, 'verifySubmit'])
    ->middleware('throttle:10,1')->name('clearances.verify.submit');
Route::get('/verifikasi-surat/{code}', [ClearanceController::class, 'verify'])
    ->middleware('throttle:30,1')->name('clearances.verify');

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

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/surat-bebas-lab', [ClearanceAdminController::class, 'index'])
                ->name('clearances.index');

            Route::get('/surat-bebas-lab/{clearanceRequest}', [ClearanceAdminController::class, 'show'])
                ->name('clearances.show');

            Route::patch('/surat-bebas-lab/{clearanceRequest}/terbitkan', [ClearanceAdminController::class, 'issue'])
                ->name('clearances.issue');

            Route::patch('/surat-bebas-lab/{clearanceRequest}/tolak', [ClearanceAdminController::class, 'reject'])
                ->name('clearances.reject');
            
            Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/laporan/ekspor/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
            Route::get('/laporan/ekspor/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        });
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