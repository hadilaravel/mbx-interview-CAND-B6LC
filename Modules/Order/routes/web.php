<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\OrderController;

Route::get('get-orders' , [OrderController::class, 'getOrders'])->name('get-orders');
