<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Models\CaseStudy;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProjectController
{
    public function index(Request $request): View
    {
        return view('pages.projects.index', [
            'page' => max(1, $request->integer('page', 1)),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()
            ->published()
            ->where('slug', $slug)
            ->whereHas('caseStudy', fn (Builder $query) => $query->published())
            ->with('caseStudy')
            ->firstOrFail();

        /** @var CaseStudy $caseStudy */
        $caseStudy = $project->caseStudy;

        return view('pages.projects.show', [
            'project' => $project,
            'caseStudy' => $caseStudy,
            // "E-commerce · Topforsport" → "E-commerce"
            'category' => Str::before($project->kind, ' · '),
            'ctaText' => new HtmlString(__('projects.show.cta_text', [
                'link' => '<a href="'.e(route('services').'#integrate').'">'.e(__('projects.show.cta_link')).'</a>',
            ])),
        ]);
    }
}
