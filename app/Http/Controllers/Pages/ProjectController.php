<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Contracts\View\View;

class ProjectController
{
    public function index(): View
    {
        return view('pages.projects.index');
    }

    public function show(string $slug): View
    {
        abort(404);
    }
}
