<?php

declare(strict_types=1);

namespace App\Enums;

enum Locale: string
{
    case De = 'de';
    case En = 'en';
    case Cs = 'cs';

    public const Locale DEFAULT = self::De;

    /**
     * Native language name for the language switcher.
     */
    public function nativeName(): string
    {
        return match ($this) {
            self::De => 'Deutsch',
            self::En => 'English',
            self::Cs => 'Čeština',
        };
    }

    public function code(): string
    {
        return strtoupper($this->value);
    }

    /**
     * Value for Open Graph og:locale.
     */
    public function ogLocale(): string
    {
        return match ($this) {
            self::De => 'de_AT',
            self::En => 'en_GB',
            self::Cs => 'cs_CZ',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $locale): string => $locale->value, self::cases());
    }

    public static function routePattern(): string
    {
        return implode('|', self::values());
    }

    public static function current(): self
    {
        return self::tryFrom(app()->getLocale()) ?? self::DEFAULT;
    }
}
