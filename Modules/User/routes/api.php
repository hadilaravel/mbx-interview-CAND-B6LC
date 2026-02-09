<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\UserController;


Route::get('get-suspicious-users' , [UserController::class, 'getSuspiciousUsers'])->name('get-suspicious-users');
