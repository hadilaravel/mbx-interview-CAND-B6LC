<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\OrderController;


Route::prefix('orders')->middleware('auth:sanctum')->group(function () {

    Route::get('/', [OrderController::class, 'index'])->name('orders.index');
    Route::post('store', [OrderController::class, 'store'])->name('orders.store');
    Route::post('change-status/{order}', [OrderController::class, 'changeStatus'])->name('orders.changeStatus');

});

