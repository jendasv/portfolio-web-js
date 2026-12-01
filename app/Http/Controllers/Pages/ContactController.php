<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Contracts\View\View;

class ContactController
{
    public function __invoke(): View
    {
        return view('pages.contact');
    }
}
