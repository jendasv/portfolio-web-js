<?php

declare(strict_types=1);

namespace App\Actions;

use App\Services\ImageVariants;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Generates responsive variants of the bundled default photos (see config/images.php).
 */
final readonly class BuildImages
{
    public const array FORMATS = ImageVariants::FORMATS;

    public function __construct(private ImageVariants $variants) {}

    /**
     * @return array{built: list<string>, skipped: list<string>}
     */
    public function handle(bool $force = false, ?string $only = null): array
    {
        $result = ['built' => [], 'skipped' => []];
        File::ensureDirectoryExists(public_path('images'));

        /** @var array<string, array{source: string, ratio: array{int, int}, widths: list<int>, focus?: float}> $presets */
        $presets = config('images.presets');

        foreach ($presets as $name => $preset) {
            if ($only !== null && $only !== $name) {
                continue;
            }

            $source = resource_path('images/'.$preset['source']);

            if (! is_file($source)) {
                throw new RuntimeException("Missing source image [{$source}] for preset [{$name}].");
            }

            foreach ($preset['widths'] as $width) {
                foreach (self::FORMATS as $format) {
                    $target = public_path("images/{$name}-{$width}.{$format}");

                    if (! $force && is_file($target) && filemtime($target) >= filemtime($source)) {
                        $result['skipped'][] = basename($target);

                        continue;
                    }

                    $this->variants->render($source, $target, $width, ImageVariants::height($preset, $width), $format, $preset['focus'] ?? null);
                    $result['built'][] = basename($target);
                }
            }
        }

        return $result;
    }
}
