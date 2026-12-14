<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * "Beyond the code" section on the Experience page (Website → Beyond the code).
 * Hobby N is shown with the photo preset "hobby-N" from config/images.php.
 */
class BeyondSettings extends Settings
{
    public const int HOBBY_COUNT = 3;

    /** @phpstan-var array<string, string|null> locale => intro text */
    public array $text;

    /** @phpstan-var array<int, array{title: array<string, string|null>, text: array<string, string|null>}> */
    public array $hobbies;

    public static function group(): string
    {
        return 'beyond';
    }

    public function introText(): string
    {
        return self::localized($this->text);
    }

    /**
     * Hobbies in the current locale (falls back to English), in display order.
     *
     * @return list<array{title: string, text: string}>
     */
    public function localizedHobbies(): array
    {
        $hobbies = [];

        for ($i = 0; $i < self::HOBBY_COUNT; $i++) {
            $hobbies[] = [
                'title' => self::localized($this->hobbies[$i]['title'] ?? []),
                'text' => self::localized($this->hobbies[$i]['text'] ?? []),
            ];
        }

        return $hobbies;
    }

    /**
     * @param  array<string, string|null>  $texts
     */
    private static function localized(array $texts): string
    {
        $text = $texts[app()->getLocale()] ?? null;

        return filled($text) ? (string) $text : (string) ($texts['en'] ?? '');
    }
}
