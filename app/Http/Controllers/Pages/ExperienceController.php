<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Contracts\View\View;

class ExperienceController
{
    public function __invoke(): View
    {
        return view('pages.experience');
    }
}
