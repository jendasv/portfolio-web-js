<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ContactTopic: string implements HasLabel
{
    case Project = 'project';
    case Upgrade = 'upgrade';
    case Integration = 'integration';
    case Maintenance = 'maintenance';
    case Job = 'job';
    case Other = 'other';

    /**
     * Public label in the current locale.
     */
    public function label(): string
    {
        return __('contact.topics.'.$this->value);
    }

    public function getLabel(): string
    {
        return __('contact.topics.'.$this->value, locale: 'en');
    }
}
