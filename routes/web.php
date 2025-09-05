<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', fn() => redirect()->route('menus.index'));

Route::resource('menus', MenuController::class);
Route::resource('orders', OrderController::class)->only(['index','create','store']);
Route::get('/orders/{id}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
