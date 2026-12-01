<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Static photos
|--------------------------------------------------------------------------
| Sources live in resources/images. `php artisan images:build` writes AVIF, WebP
| and JPEG variants to public/images/{name}-{width}.{ext}. The first width is
| the 1× size, the second the 2× (retina) size. Alt texts are in lang/{locale}/images.php.
*/

return [
    'quality' => [
        'avif' => 55,
        'webp' => 78,
        'jpg' => 80,
    ],

    'presets' => [
        'portrait' => ['source' => 'photo-portrait.jpg', 'ratio' => [4, 5], 'widths' => [440, 880]],
        'avatar' => ['source' => 'photo-portrait.jpg', 'ratio' => [1, 1], 'widths' => [72, 144], 'focus' => 0.18],
        'whiteboard' => ['source' => 'photo-whiteboard.jpg', 'ratio' => [4, 5], 'widths' => [380, 760]],
        'at-work' => ['source' => 'photo-at-work.jpg', 'ratio' => [3, 4], 'widths' => [340, 680]],
        'hobby-1' => ['source' => 'photo-hobby-1.jpg', 'ratio' => [4, 5], 'widths' => [380, 760]],
        'hobby-2' => ['source' => 'photo-hobby-2.jpg', 'ratio' => [4, 5], 'widths' => [380, 760]],
        'hobby-3' => ['source' => 'photo-hobby-3.jpg', 'ratio' => [4, 5], 'widths' => [380, 760]],
    ],
];
