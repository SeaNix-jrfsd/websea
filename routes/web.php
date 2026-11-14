<?php

use App\Http\Controllers\EarlyAccessController;
use App\Http\Controllers\MagazineController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\DiagnosticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\QuoteController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\Article;
use App\Models\Quote;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Public front door: the landing page.
Route::get('/', fn() => response()->file(public_path('landing.html')))->name('landing');

Route::post('/early-access', [EarlyAccessController::class, 'store'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->middleware('throttle:10,1')
    ->name('early-access.store');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// The app (requires login).
Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        $quotes = Quote::query()
            ->when(Schema::hasColumn('quotes', 'is_active'), fn($q) => $q->where('is_active', true))
            ->orderBy('id')
            ->get();

        $quote = $quotes->isNotEmpty()
            ? $quotes[(int) now('Africa/Lagos')->format('z') % $quotes->count()]
            : null;

        $author = $quote?->author;
        $attribution = (! $author || $author === 'WEBSEA') ? 'WEBSEA Original' : $author;
        $quoteSaved = $quote
            ? auth()->user()->savedQuotes()->whereKey($quote->id)->exists()
            : false;

        $latest = Article::published()->orderByDesc('published_at')->take(3)->get();

        return view('home', compact('quote', 'quoteSaved', 'attribution', 'latest'));
    })->name('home');

    Route::post('/quotes/{quote}/save', [QuoteController::class, 'save'])->name('quotes.save');
    Route::delete('/quotes/{quote}/save', [QuoteController::class, 'destroy'])->name('quotes.destroy');

    Route::get('/magazine', [MagazineController::class, 'index'])->name('magazine');
    Route::get('/magazine/{slug}', [MagazineController::class, 'show'])->name('magazine.show');

    // Task routes
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

    // Goal routes
    Route::get('/goals', [GoalController::class, 'index'])->name('goals.index');
    Route::get('/goals/create', [GoalController::class, 'create'])->name('goals.create');
    Route::post('/goals', [GoalController::class, 'store'])->name('goals.store');
    Route::get('/goals/{goal}', [GoalController::class, 'show'])->name('goals.show');

    Route::view('/settings', 'settings')->name('settings');

    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
});

// Admin routes
Route::get('/admin', [AdminArticleController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminArticleController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

Route::middleware(EnsureAdmin::class)->group(function () {
    Route::post('/admin/logout', [AdminArticleController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/articles/new', [AdminArticleController::class, 'create'])->name('admin.new');
    Route::post('/admin/articles', [AdminArticleController::class, 'store'])->name('admin.store');
});

// Diagnostics
Route::view('/diagnostics', 'diagnostics')->name('diagnostics');
Route::post('/diagnostics/status', [DiagnosticsController::class, 'status'])
    ->middleware('throttle:30,1')->name('diagnostics.status');
Route::post('/diagnostics/test', [DiagnosticsController::class, 'test'])
    ->middleware('throttle:6,1')->name('diagnostics.test');
