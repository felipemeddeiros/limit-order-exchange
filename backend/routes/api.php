<?php

use App\Http\Controllers\OrderController;
use App\Models\Asset;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', fn (Request $r) => [
        'user_id' => $r->user()->id,
        'email' => $r->user()->email,
        'balance' => $r->user()->balance,
        'assets'  => Asset::where('user_id', $r->user()->id)->get(),
    ]);

    // Orders
    Route::get('/orders', [OrderController::class, 'getOrders']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);

    Route::get('/my-orders', [OrderController::class, 'myOrders']);
});
