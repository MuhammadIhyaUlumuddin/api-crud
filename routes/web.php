<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrderController::class, 'form'])->name('order.form');
Route::get('/admin', [OrderController::class, 'admin'])->name('admin.dashboard');
Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
