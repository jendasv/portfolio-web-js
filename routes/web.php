<?php

declare(strict_types=1);

use App\Http\Controllers\CspReportController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

// Public routes: everything that should go offline with the maintenance toggle (admin → System → Maintenance).
Route::middleware('maintenance')->group(function (): void {
    Route::view('/', 'welcome');
});

Route::post('/csp-report', CspReportController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->middleware('throttle:csp-reports')
    ->name('csp-report');
