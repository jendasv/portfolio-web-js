<?php

declare(strict_types=1);

namespace App\View\Components\Site;

use App\Enums\Locale;
use App\Support\LocalizedUrl;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class Header extends Component
{
    /** Navigation: route name => translation key; the active item also covers child routes (projects.*). */
    private const array ITEMS = [
        'services' => 'nav.services',
        'stack' => 'nav.stack',
        'experience' => 'nav.experience',
        'projects.index' => 'nav.projects',
        'contact' => 'nav.contact',
    ];

    /**
     * @param  bool  $minimal  Logo and language switch only (maintenance page).
     */
    public function __construct(public bool $minimal = false) {}

    public function render(): View|Closure|string
    {
        return view('components.site.header', [
            'items' => $this->minimal ? [] : $this->items(),
            'languages' => $this->languages(),
            'current' => Locale::current(),
        ]);
    }

    /**
     * @return list<array{label: string, url: string, active: bool}>
     */
    private function items(): array
    {
        $currentRoute = (string) Route::currentRouteName();
        $items = [];

        foreach (self::ITEMS as $route => $key) {
            $section = explode('.', $route)[0];

            $items[] = [
                'label' => __($key),
                'url' => route($route),
                'active' => $currentRoute === $route || str_starts_with($currentRoute, $section.'.'),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{locale: Locale, url: string, active: bool}>
     */
    private function languages(): array
    {
        $current = Locale::current();

        return array_map(static fn (Locale $locale): array => [
            'locale' => $locale,
            'url' => LocalizedUrl::current($locale),
            'active' => $locale === $current,
        ], Locale::cases());
    }
}
