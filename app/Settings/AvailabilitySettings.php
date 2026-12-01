<?php

declare(strict_types=1);

namespace App\Settings;

use App\Enums\AvailabilityStatus;
use Spatie\LaravelSettings\Settings;

class AvailabilitySettings extends Settings
{
    public AvailabilityStatus $status;

    /** @var array<string, string> locale => text, e.g. "February 2027" */
    public array $until;

    public static function group(): string
    {
        return 'availability';
    }

    public function untilText(): ?string
    {
        $text = $this->until[app()->getLocale()] ?? $this->until['en'] ?? null;

        return filled($text) ? $text : null;
    }
}
