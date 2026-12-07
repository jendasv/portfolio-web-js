<?php

declare(strict_types=1);

use App\Enums\Locale;
use App\Http\Controllers\CspReportController;
use App\Http\Controllers\Pages;
use App\Http\Controllers\RedirectToLocaleController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StyleguideController;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/', RedirectToLocaleController::class)->name('root');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

// Public site: /{de|en|cs}/… — slugs are English in all languages.
Route::prefix('{locale}')
    ->where(['locale' => Locale::routePattern()])
    ->middleware([SetLocale::class, 'maintenance']) // admin → System → Maintenance
    ->group(function (): void {
        Route::get('/', Pages\HomeController::class)->name('home');
        Route::get('services', Pages\ServicesController::class)->name('services');
        Route::get('stack', Pages\StackController::class)->name('stack');
        Route::get('experience', Pages\ExperienceController::class)->name('experience');
        Route::get('projects', [Pages\ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/{slug}', [Pages\ProjectController::class, 'show'])->name('projects.show');
        Route::get('contact', Pages\ContactController::class)->name('contact');
        Route::get('impressum', Pages\ImpressumController::class)->name('impressum');
        Route::get('datenschutz', Pages\DatenschutzController::class)->name('datenschutz');
    });

// Component overview for development only.
if (app()->environment('local', 'testing')) {
    Route::get('_styleguide', StyleguideController::class)->middleware(SetLocale::class)->name('styleguide');
}

Route::post('/csp-report', CspReportController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->middleware('throttle:csp-reports')
    ->name('csp-report');
