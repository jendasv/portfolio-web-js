<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Takes the locale from the {locale} route parameter (language lives in the URL, never in a cookie)
 * and makes it the default for generated URLs.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $parameter = $request->route('locale');
        $locale = (is_string($parameter) ? Locale::tryFrom($parameter) : null) ?? Locale::DEFAULT;

        App::setLocale($locale->value);
        URL::defaults(['locale' => $locale->value]);

        // Controllers do not need the locale argument.
        $request->route()?->forgetParameter('locale');

        return $next($request);
    }
}
