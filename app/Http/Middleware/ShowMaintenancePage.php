<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Settings\MaintenanceSettings;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Answers public routes with a 503 page while maintenance mode is enabled in the admin.
 * Registered as the `maintenance` alias; the views receive `$maintenancePreview = true`
 * when an admin is looking at the site during maintenance (to show a notice).
 */
class ShowMaintenancePage
{
    public function __construct(private readonly MaintenanceSettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->settings->enabled) {
            return $next($request);
        }

        if ($this->settings->admin_preview && $this->canPreview($request)) {
            View::share('maintenancePreview', true);

            return $next($request);
        }

        /** @var list<string> $except */
        $except = config('maintenance.except', []);

        if ($except !== [] && $request->is(...$except)) {
            return $next($request);
        }

        /** @var view-string $view */
        $view = (string) config('maintenance.view');

        return response()
            ->view($view, [], Response::HTTP_SERVICE_UNAVAILABLE)
            ->header('Retry-After', (string) config('maintenance.retry_after'))
            ->header('X-Robots-Tag', 'noindex')
            // Never keep the 503 page in browser or proxy caches once the site is back online.
            ->header('Cache-Control', 'no-store, private');
    }

    private function canPreview(Request $request): bool
    {
        $user = $request->user();
        $panel = Filament::getPanel('admin');

        return $user instanceof User && $panel !== null && $user->canAccessPanel($panel);
    }
}
