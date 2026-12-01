<?php

declare(strict_types=1);

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

/**
 * <picture> with AVIF + WebP + JPEG sources for a preset from config/images.php.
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
        public string $alt,
        public ?string $sizes = null,
        public bool $priority = false,
        public ?string $imgClass = null,
    ) {
        /** @var array{source: string, ratio: array{int, int}, widths: list<int>}|null $preset */
        $preset = config("images.presets.{$name}");

        if ($preset === null) {
            throw new InvalidArgumentException("Unknown image preset [{$name}].");
        }

        $this->width = $preset['widths'][0];
        $this->height = (int) round($this->width * $preset['ratio'][1] / $preset['ratio'][0]);
        $this->sizes ??= $this->width.'px';

        foreach (['avif', 'webp', 'jpg'] as $format) {
            $this->srcsets[$format] = implode(', ', array_map(
                fn (int $width): string => asset("images/{$name}-{$width}.{$format}")." {$width}w",
                $preset['widths'],
            ));
        }

        $this->fallback = asset("images/{$name}-{$this->width}.jpg");
    }

    public function render(): View|Closure|string
    {
        return view('components.picture');
    }
}
