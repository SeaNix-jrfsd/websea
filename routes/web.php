<?php

use App\Http\Controllers\EarlyAccessController;
use App\Http\Controllers\PushSubscriptionController;
use App\Models\Quote;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Public front door: the landing page.
Route::get('/', fn() => response()->file(public_path('landing.html')))
    ->name('landing');

// Early-access signups from the landing page (static page, so no CSRF token).
Route::post('/early-access', [EarlyAccessController::class, 'store'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->middleware('throttle:10,1')
    ->name('early-access.store');

// The app itself (what the installed PWA opens).
Route::get('/home', function () {
    $quotes = Quote::query()
        ->when(Schema::hasColumn('quotes', 'is_active'), fn($q) => $q->where('is_active', true))
        ->orderBy('id')
        ->get();

    // One thought per day, the same all day, cycling through the library.
    $quote = $quotes->isNotEmpty()
        ? $quotes[(int) now('Africa/Lagos')->format('z') % $quotes->count()]
        : null;

    $author = $quote?->author;
    $attribution = (! $author || $author === 'WEBSEA') ? 'WEBSEA Original' : $author;

    return view('welcome', compact('quote', 'attribution'));
})->name('home');

Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])
    ->name('push.subscribe');

Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
    ->name('push.unsubscribe');
