<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Project;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Project screenshot from the media library (AVIF/WebP/JPEG, 640 + 1280 px) or a placeholder
 * while no screenshot has been uploaded (or its conversions are still queued).
 */
class ProjectScreenshot extends Component
{
    /** @var array<string, string> format => srcset */
    public array $srcsets = [];

    public ?string $src = null;

    public string $alt;

    public function __construct(
        public Project $project,
        public string $sizes = '100vw',
        public bool $priority = false,
        public string $placeholder = '',
    ) {
        $this->alt = __('projects.screenshot_alt', ['title' => $project->title]);
        $media = $project->getFirstMedia(Project::SCREENSHOT);

        if ($media === null || ! $media->hasGeneratedConversion('thumb-2x-jpg')) {
            return;
        }

        foreach (['avif', 'webp', 'jpg'] as $format) {
            $this->srcsets[$format] = $media->getUrl("thumb-{$format}").' 640w, '.$media->getUrl("thumb-2x-{$format}").' 1280w';
        }

        $this->src = $media->getUrl('thumb-jpg');
    }

    public function render(): View|Closure|string
    {
        return view('components.project-screenshot');
    }
}
