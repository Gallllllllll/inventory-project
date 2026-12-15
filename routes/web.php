<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;

Route::redirect('/', '/katalog');

// Area guest/peminjam tanpa login
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{inventory}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{inventory}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{inventory}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{inventory}', [CartController::class, 'remove'])->name('cart.remove');

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('locations', LocationController::class)->except('show');
Route::resource('inventories', InventoryController::class)->except('show');
