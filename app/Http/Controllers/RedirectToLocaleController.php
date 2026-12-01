<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Locale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * "/" → preferred supported language from Accept-Language, otherwise German.
 */
class RedirectToLocaleController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $supported = Locale::values();

        // Symfony falls back to the first supported value (de) when nothing matches.
        $preferred = $request->getPreferredLanguage($supported) ?? Locale::DEFAULT->value;
        $locale = Locale::tryFrom(substr($preferred, 0, 2)) ?? Locale::DEFAULT;

        return redirect()
            ->route('home', ['locale' => $locale->value])
            ->setVary('Accept-Language');
    }
}
