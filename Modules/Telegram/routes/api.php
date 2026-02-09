<?php

use Illuminate\Support\Facades\Route;
use Modules\Telegram\Http\Controllers\TelegramController;

Route::post('telegram', [TelegramController::class, 'handle'])->name('telegram.handle');
