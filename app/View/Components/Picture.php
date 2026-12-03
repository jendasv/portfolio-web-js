<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Settings\PhotoSettings;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Component;
use InvalidArgumentException;

/**
 * <picture> with AVIF + WebP + JPEG sources for a preset from config/images.php.
 * Uses the photo uploaded in the admin when there is one, otherwise the bundled default.
 * The alt text comes from Website → Photos unless passed explicitly.
 */
class Picture extends Component
{
    public int $width;

    public int $height;

    /** @var array<string, string> format => srcset */
    public array $srcsets = [];

    public string $fallback;

    public function __construct(
        public string $name,
        public ?string $alt = null,
        public ?string $sizes = null,
        public bool $priority = false,
        public ?string $imgClass = null,
    ) {
        /** @var array{source: string, ratio: array{int, int}, widths: list<int>}|null $preset */
        $preset = config("images.presets.{$name}");

        if ($preset === null) {
            throw new InvalidArgumentException("Unknown image preset [{$name}].");
        }

        $photos = app(PhotoSettings::class);
        $version = $photos->versionFor($name);
        $this->alt ??= $photos->altFor($name);

        $url = $version === null
            ? fn (int $width, string $format): string => asset("images/{$name}-{$width}.{$format}")
            : fn (int $width, string $format): string => Storage::disk(PhotoSettings::VARIANT_DISK)
                ->url(PhotoSettings::variantPath($name, $width, $version, $format));

        $this->width = $preset['widths'][0];
        $this->height = (int) round($this->width * $preset['ratio'][1] / $preset['ratio'][0]);
        $this->sizes ??= $this->width.'px';

        foreach (['avif', 'webp', 'jpg'] as $format) {
            $this->srcsets[$format] = implode(', ', array_map(
                fn (int $width): string => $url($width, $format)." {$width}w",
                $preset['widths'],
            ));
        }

        $this->fallback = $url($this->width, 'jpg');
    }

    public function render(): View|Closure|string
    {
        return view('components.picture');
    }
}
