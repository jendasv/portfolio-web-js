<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Models\Project;
use App\Settings\ContactSettings;
use Illuminate\Contracts\View\View;

class HomeController
{
    public function __invoke(ContactSettings $contact): View
    {
        return view('pages.home', [
            'projects' => Project::query()
                ->published()
                ->where('is_featured', true)
                ->ordered()
                ->with(['caseStudy', 'media'])
                ->limit(3)
                ->get(),
            'contact' => $contact,
        ]);
    }
}
