<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\Locale;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

/**
 * URLs of the current page in other languages (language switcher, hreflang).
 */
final class LocalizedUrl
{
    public static function current(Locale $locale, ?Request $request = null): string
    {
        $request ??= request();
        $route = $request->route();

        if (! $route instanceof Route || ! is_string($route->getName()) || ! self::isLocalized($route)) {
            return route('home', ['locale' => $locale->value]);
        }

        $url = route($route->getName(), [...$route->parameters(), 'locale' => $locale->value]);

        return $url;
    }

    /**
     * @return array<string, string> locale value => URL
     */
    public static function alternates(?Request $request = null): array
    {
        $urls = [];

        foreach (Locale::cases() as $locale) {
            $urls[$locale->value] = self::current($locale, $request);
        }

        return $urls;
    }

    private static function isLocalized(Route $route): bool
    {
        return in_array('locale', $route->parameterNames(), true);
    }
}
