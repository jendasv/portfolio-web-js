<?php

declare(strict_types=1);

// Filament uses blade-icons internally. The generic <x-icon> component is renamed so that
// the public site's own inline SVG component <x-icon name="…"/> (resources/views/components/icon.blade.php) wins.
return [
    'sets' => [],
    'class' => '',
    'attributes' => [],
    'fallback' => '',
    'components' => [
        'disabled' => false,
        'default' => 'blade-icon',
    ],
];
