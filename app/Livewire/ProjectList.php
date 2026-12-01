<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

/**
 * Project grid with "Show more projects". Without JavaScript the button is a plain link
 * to ?page=N, which renders N × PER_PAGE projects on the server.
 */
class ProjectList extends Component
{
    public const int PER_PAGE = 3;

    public int $shown = self::PER_PAGE;

    /** URL of the projects page (the fallback link must not point to the Livewire endpoint). */
    public string $pageUrl = '';

    public function mount(int $page = 1): void
    {
        $this->pageUrl = route('projects.index');
        $this->shown = max(1, min($page, 100)) * self::PER_PAGE;
    }

    public function loadMore(): void
    {
        $this->shown += self::PER_PAGE;
    }

    public function render(): View
    {
        $total = $this->query()->count();
        $this->shown = min($this->shown, max($total, self::PER_PAGE));

        return view('livewire.project-list', [
            'projects' => $this->query()->ordered()->with(['caseStudy', 'media'])->limit($this->shown)->get(),
            'total' => $total,
            'nextPage' => intdiv($this->shown, self::PER_PAGE) + 1,
        ]);
    }

    /**
     * @return Builder<Project>
     */
    private function query(): Builder
    {
        return Project::query()->published();
    }
}
