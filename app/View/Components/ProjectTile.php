<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Project;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Project tile. The whole tile is a link (stretched link) when the project has an external URL
 * (new tab) or a case study; otherwise it is static.
 */
class ProjectTile extends Component
{
    public ?string $href;

    public bool $external;

    public bool $caseStudy;

    /** @var array<string, string> format => srcset */
    public array $srcsets = [];

    public ?string $screenshot = null;

    public function __construct(
        public Project $project,
        public bool $compact = false,
        public string $headingLevel = 'h3',
    ) {
        $this->external = $project->isExternal();
        $this->caseStudy = ! $this->external && $project->hasCaseStudy();
        $this->href = match (true) {
            $this->external => $project->url,
            $this->caseStudy => route('projects.show', ['slug' => $project->slug]),
            default => null,
        };

        $media = $project->getFirstMedia(Project::SCREENSHOT);

        if ($media !== null && $media->hasGeneratedConversion('thumb-jpg')) {
            foreach (['avif', 'webp', 'jpg'] as $format) {
                $this->srcsets[$format] = $media->getUrl("thumb-{$format}").' 640w, '.$media->getUrl("thumb-2x-{$format}").' 1280w';
            }
            $this->screenshot = $media->getUrl('thumb-jpg');
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.project-tile');
    }
}
