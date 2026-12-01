<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AvailabilityStatus: string implements HasColor, HasLabel
{
    case Available = 'available';
    case Limited = 'limited';
    case Booked = 'booked';

    /**
     * Public label in the current locale.
     */
    public function label(?string $until = null): string
    {
        return __('common.availability.'.$this->value, ['until' => $until ?? '']);
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Limited => 'Limited capacity',
            self::Booked => 'Fully booked',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::Limited => 'warning',
            self::Booked => 'danger',
        };
    }

    public function pulses(): bool
    {
        return $this === self::Available;
    }
}
