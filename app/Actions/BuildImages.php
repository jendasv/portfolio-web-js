<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Support\Facades\File;
use RuntimeException;
use Spatie\Image\Enums\CropPosition;
use Spatie\Image\Image;
use Spatie\ImageOptimizer\OptimizerChainFactory;

/**
 * Generates responsive variants of the static photos (see config/images.php).
 */
final class BuildImages
{
    public const array FORMATS = ['avif', 'webp', 'jpg'];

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
                $height = (int) round($width * $preset['ratio'][1] / $preset['ratio'][0]);

                foreach (self::FORMATS as $format) {
                    $target = public_path("images/{$name}-{$width}.{$format}");

                    if (! $force && is_file($target) && filemtime($target) >= filemtime($source)) {
                        $result['skipped'][] = basename($target);

                        continue;
                    }

                    $this->render($source, $target, $width, $height, $format, $preset['focus'] ?? null);
                    $result['built'][] = basename($target);
                }
            }
        }

        return $result;
    }

    private function render(string $source, string $target, int $width, int $height, string $format, ?float $focusY): void
    {
        $image = Image::load($source);

        if ($focusY === null) {
            $image->crop($image->getWidth(), (int) min($image->getHeight(), round($image->getWidth() * $height / $width)), CropPosition::Center);
        } else {
            // Crop around a vertical focus point (e.g. the face in the portrait).
            $cropHeight = (int) min($image->getHeight(), round($image->getWidth() * $height / $width));
            $y = (int) max(0, min($image->getHeight() - $cropHeight, round($image->getHeight() * $focusY - $cropHeight * 0.3)));
            $image->manualCrop($image->getWidth(), $cropHeight, 0, $y);
        }

        $image->width($width)
            ->quality((int) config("images.quality.{$format}"))
            ->format($format);

        // Lossless pass for the JPEG fallback (same optimizers as media library conversions).
        if ($format === 'jpg') {
            /** @var array<class-string, list<string>> $optimizers */
            $optimizers = config('media-library.image_optimizers');
            $image->optimize(OptimizerChainFactory::create($optimizers));
        }

        $image->save($target);
    }
}
