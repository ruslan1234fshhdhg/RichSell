<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ozonController;

Route::get('/', [ozonController::class, 'dashboard'])->name('dashboard');
Route::get('/products', [ozonController::class, 'products'])->name('products');
Route::get('/returns', [ozonController::class, 'returns'])->name('returns');
Route::get('/finances', [ozonController::class, 'finances'])->name('finances');
