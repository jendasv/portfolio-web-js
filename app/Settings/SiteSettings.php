<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public bool $show_pricing;

    public bool $show_references;

    public static function group(): string
    {
        return 'site';
    }
}
