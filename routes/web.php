<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('locations', LocationController::class)->except('show');