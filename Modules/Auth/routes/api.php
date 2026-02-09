<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;


Route::prefix('auth')->group(function () {
   Route::post('login', [AuthController::class, 'login'])->name('login');
   Route::post('register', [AuthController::class, 'register'])->name('register');

   Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout'])->name('logout');

});
