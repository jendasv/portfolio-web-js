<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Settings\BeyondSettings;
use App\Settings\ContactSettings;
use Illuminate\Contracts\View\View;

class ExperienceController
{
    public function __invoke(ContactSettings $contact, BeyondSettings $beyond): View
    {
        return view('pages.experience', [
            'contact' => $contact,
            'beyondText' => $beyond->introText(),
            'hobbies' => $beyond->localizedHobbies(),
        ]);
    }
}
