<?php

declare(strict_types=1);

namespace App\Services;

use Spatie\Image\Enums\CropPosition;
use Spatie\Image\Image;
use Spatie\ImageOptimizer\OptimizerChainFactory;

/**
 * Renders one responsive variant (crop to the preset ratio, resize, encode) of a photo.
 * Shared by the bundled defaults (BuildImages) and admin uploads (BuildPhotoVariants).
 */
final class ImageVariants
{
    public const array FORMATS = ['avif', 'webp', 'jpg'];

    /**
     * @param  array{ratio: array{int, int}, widths: list<int>, focus?: float}  $preset
     */
    public static function height(array $preset, int $width): int
    {
        return (int) round($width * $preset['ratio'][1] / $preset['ratio'][0]);
    }

    public function render(string $source, string $target, int $width, int $height, string $format, ?float $focusY = null): void
    {
        $image = Image::load($source);
        $cropHeight = (int) min($image->getHeight(), round($image->getWidth() * $height / $width));

        if ($focusY === null) {
            $image->crop($image->getWidth(), $cropHeight, CropPosition::Center);
        } else {
            // Crop around a vertical focus point (e.g. the face in the portrait).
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
