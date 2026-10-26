<?php

use App\Http\Controllers\PushSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])
    ->name('push.subscribe');

Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
    ->name('push.unsubscribe');
