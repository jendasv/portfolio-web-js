<?php

declare(strict_types=1);

use Spatie\ImageOptimizer\Optimizers\Gifsicle;
use Spatie\ImageOptimizer\Optimizers\Jpegoptim;
use Spatie\ImageOptimizer\Optimizers\Optipng;
use Spatie\ImageOptimizer\Optimizers\Pngquant;

/*
|--------------------------------------------------------------------------
| Media library overrides
|--------------------------------------------------------------------------
| Only the keys listed here override the package defaults (top-level merge).
|
| Optimizers run on every generated conversion. Cwebp and Avifenc are left out on
| purpose: GD already encodes WebP/AVIF at the configured quality, re-encoding them
| only adds a second lossy pass (and avifenc cannot read AVIF input at all).
| Binaries are installed in docker/php/Dockerfile; missing ones are skipped silently.
| Also used by `php artisan images:build` for the static photos.
*/

return [
    'image_optimizers' => [
        Jpegoptim::class => [
            '-m85',
            '--force',
            '--strip-all',
            '--all-progressive',
        ],
        Pngquant::class => [
            '--force',
        ],
        Optipng::class => [
            '-i0',
            '-o2',
            '-quiet',
        ],
        Gifsicle::class => [
            '-b',
            '-O3',
        ],
    ],
];
