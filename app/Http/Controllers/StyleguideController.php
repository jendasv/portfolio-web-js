<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AvailabilityStatus;
use Illuminate\Contracts\View\View;

/**
 * Component overview, registered only in the local and testing environments.
 */
class StyleguideController
{
    public function __invoke(): View
    {
        return view('pages.styleguide', [
            'statuses' => AvailabilityStatus::cases(),
        ]);
    }
}
