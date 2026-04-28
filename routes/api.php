<?php

use App\Http\Controllers\API\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('orders')->group(function () {
  Route::get('/', [OrderController::class, 'index']);
  Route::post('/', [OrderController::class, 'store']);
  Route::get('/status/count', [OrderController::class, 'getStatusCount']);
  Route::get('/{id}', [OrderController::class, 'show']);
  Route::put('/{id}', [OrderController::class, 'update']);
  Route::delete('/{id}', [OrderController::class, 'destroy']);
});
