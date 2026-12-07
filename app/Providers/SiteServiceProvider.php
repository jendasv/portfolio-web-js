<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Locale;
use App\Http\Middleware\SetLocale;
use App\Settings\ContactSettings;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;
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

        // Maintenance mode comes from the starter (admin → System → Maintenance): site-styled page,
        // legal pages stay reachable (Impressum duty).
        config([
            'maintenance.view' => 'pages.maintenance',
            'maintenance.except' => ['*/impressum', '*/datenschutz'],
        ]);

        View::composer('pages.maintenance', function (ViewInstance $view): void {
            // Rendered by middleware, possibly outside a localized route.
            if (! array_key_exists('locale', URL::getDefaultParameters())) {
                $this->useLocaleFrom(request());
            }

            $view->with('email', app(ContactSettings::class)->email);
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
