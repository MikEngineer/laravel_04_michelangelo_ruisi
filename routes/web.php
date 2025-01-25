<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('home');
Route::get('/products',  [PublicController::class, 'products'])->name('products');
Route::get('/detail/{id}', [PublicController::class, 'detail'])->name('detail');
