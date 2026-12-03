<?php

declare(strict_types=1);

namespace App\Settings;

use Illuminate\Support\Facades\Storage;
use Spatie\LaravelSettings\Settings;

/**
 * Photos uploaded in the admin (Website → Photos), keyed by preset name from config/images.php.
 */
class PhotoSettings extends Settings
{
    public const string SOURCE_DISK = 'local';

    public const string VARIANT_DISK = 'public';

    public const string SOURCE_DIRECTORY = 'photos/sources';

    public const string VARIANT_DIRECTORY = 'photos';

    /** @phpstan-var array<string, string|null> preset => original upload on the private disk */
    public array $sources;

    /** @phpstan-var array<string, array<string, string>> preset => [locale => alt text] */
    public array $alts;

    /** @phpstan-var array<string, string|null> preset => version of the generated variants (null = bundled default) */
    public array $versions;

    public static function group(): string
    {
        return 'photos';
    }

    /**
     * Absolute path of the upload used for a preset (its own, or the inherited preset's), if any.
     */
    public function sourcePathFor(string $preset): ?string
    {
        $path = $this->sources[$preset] ?? null;

        if (blank($path)) {
            $inherits = config("images.presets.{$preset}.inherits");
            $path = is_string($inherits) ? ($this->sources[$inherits] ?? null) : null;
        }

        if (blank($path) || ! Storage::disk(self::SOURCE_DISK)->exists((string) $path)) {
            return null;
        }

        return Storage::disk(self::SOURCE_DISK)->path((string) $path);
    }

    public function versionFor(string $preset): ?string
    {
        $version = $this->versions[$preset] ?? null;

        return filled($version) ? (string) $version : null;
    }

    public function altFor(string $preset, ?string $locale = null): string
    {
        $alts = $this->alts[$preset] ?? [];
        $text = $alts[$locale ?? app()->getLocale()] ?? null;

        return filled($text) ? (string) $text : (string) ($alts['en'] ?? '');
    }

    public static function variantPath(string $preset, int $width, string $version, string $format): string
    {
        return self::VARIANT_DIRECTORY."/{$preset}-{$width}-{$version}.{$format}";
    }
}
