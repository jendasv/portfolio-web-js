<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Settings\ContactSettings;
use Illuminate\Contracts\View\View;

class DatenschutzController
{
    public function __invoke(ContactSettings $contact): View
    {
        return view('pages.datenschutz', ['contact' => $contact]);
    }
}
