<?php

declare(strict_types=1);

namespace App\Filament\Support;

use App\Enums\Locale;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/**
 * Translatable fields as one tab per language (EN = source, required; DE/CS fall back to EN).
 * Field names use the locale as a suffix, e.g. "title.en", matching spatie/laravel-translatable.
 */
final class Translatable
{
    /** Source language first. */
    private const array ORDER = [Locale::En, Locale::De, Locale::Cs];

    /**
     * @param  Closure(string $locale, bool $isSource): array<Component|Field>  $fields
     */
    public static function tabs(Closure $fields, string $label = 'Content'): Tabs
    {
        return Tabs::make($label)
            ->tabs(array_map(
                static fn (Locale $locale): Tab => Tab::make($locale->code())
                    ->schema($fields($locale->value, $locale === Locale::En)),
                self::ORDER,
            ))
            ->columnSpanFull();
    }
}
