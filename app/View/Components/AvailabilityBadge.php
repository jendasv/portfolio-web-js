<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Enums\AvailabilityStatus;
use App\Settings\AvailabilitySettings;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Availability pill. Without arguments it shows the current state from the admin settings.
 */
class AvailabilityBadge extends Component
{
    public AvailabilityStatus $status;

    public ?string $until;

    public string $href;

    public function __construct(
        AvailabilitySettings $settings,
        ?AvailabilityStatus $status = null,
        ?string $until = null,
        ?string $href = null,
    ) {
        $this->status = $status ?? $settings->status;
        $this->until = $status !== null ? $until : ($until ?? $settings->untilText());
        $this->href = $href ?? route('contact');
    }

    public function render(): View|Closure|string
    {
        return view('components.availability-badge');
    }
}
