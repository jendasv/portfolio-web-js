<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum FaqPage: string implements HasLabel
{
    case Services = 'services';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }
}
