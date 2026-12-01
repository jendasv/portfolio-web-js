<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Locale;
use App\Http\Middleware\SetLocale;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Portfolio-specific bootstrapping (kept out of the starter's providers to avoid merge conflicts).
 */
class SiteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
            $schedule->command('sitemap:generate')->dailyAt('03:30')->withoutOverlapping();
        });

        // Livewire update requests re-run SetLocale with the original route ({locale}).
        Livewire::addPersistentMiddleware([SetLocale::class]);

        /** @var object $handler */
        $handler = $this->app->make(ExceptionHandler::class);

        if (method_exists($handler, 'renderable')) {
            // Error pages use the site layout: make sure a locale and URL defaults exist even when
            // no localized route matched (e.g. /fr/…, /unknown).
            $handler->renderable(function (Throwable $e, Request $request): null {
                if ($e instanceof HttpExceptionInterface) {
                    $this->useLocaleFrom($request);
                }

                return null;
            });
        }
    }

    private function useLocaleFrom(Request $request): void
    {
        $locale = Locale::tryFrom((string) $request->segment(1))
            ?? Locale::tryFrom(substr((string) $request->getPreferredLanguage(Locale::values()), 0, 2))
            ?? Locale::DEFAULT;

        App::setLocale($locale->value);
        URL::defaults(['locale' => $locale->value]);
    }
}
