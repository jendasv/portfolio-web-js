<?php

declare(strict_types=1);

use App\Livewire\ProjectList;
use App\Models\CaseStudy;
use App\Models\Project;
use Illuminate\Support\Facades\URL;

use function Pest\Livewire\livewire;

beforeEach(function (): void {
    URL::defaults(['locale' => 'en']);
    app()->setLocale('en');
});

it('shows the intro and the projects collage', function (): void {
    $this->get('/en/projects')
        ->assertOk()
        ->assertSee(__('projects.lead'))
        ->assertSee('images/projects-380.jpg', false)
        ->assertSee('alt="Collage of screenshots from projects Jan has worked on"', false);
});

it('shows three projects and a link to the next page', function (): void {
    Project::factory()->count(7)->sequence(fn ($sequence) => ['sort' => $sequence->index])->create();

    $this->get('/en/projects')
        ->assertOk()
        ->assertSee('Showing 3 of 7 projects')
        ->assertSee(url('/en/projects').'?page=2', false)
        ->assertSee('wire:click.prevent="loadMore"', false);
});

it('renders more projects without JavaScript via ?page', function (): void {
    Project::factory()->count(7)->create();

    $this->get('/en/projects?page=2')->assertSee('Showing 6 of 7 projects');
    $this->get('/en/projects?page=3')->assertSee('All 7 projects shown')->assertDontSee('?page=4', false);
});

it('loads three more projects with Livewire', function (): void {
    Project::factory()->count(5)->create();

    livewire(ProjectList::class)
        ->assertSee('Showing 3 of 5 projects')
        ->call('loadMore')
        ->assertSee('All 5 projects shown')
        ->assertDontSee('Show more projects');
});

it('hides unpublished projects', function (): void {
    Project::factory()->create(['title' => ['en' => 'Public project']]);
    Project::factory()->unpublished()->create(['title' => ['en' => 'Secret project']]);

    $this->get('/en/projects')->assertSee('Public project')->assertDontSee('Secret project');
});

it('links tiles by type', function (): void {
    Project::factory()->external('https://www.tropeninstitut.de')->create(['sort' => 1]);
    $withStudy = Project::factory()->create(['slug' => 'with-study', 'sort' => 2]);
    CaseStudy::factory()->for($withStudy)->create();
    Project::factory()->create(['sort' => 3, 'title' => ['en' => 'Static tile']]);

    $this->get('/en/projects')
        ->assertSee('href="https://www.tropeninstitut.de" class="project-tile__link" target="_blank" rel="noopener"', false)
        ->assertSee('(opens tropeninstitut.de in a new tab)')
        ->assertSee('href="'.url('/en/projects/with-study').'" class="project-tile__link"', false)
        ->assertSee('Case study');
});

it('renders a case study in every language', function (string $locale): void {
    $project = Project::factory()->create(['slug' => 'rabbit', 'kind' => ['en' => 'E-commerce · Shop']]);
    CaseStudy::factory()->for($project)->create([
        'title' => ['en' => 'From cron to queues', 'de' => 'Von Cron zu Queues'],
        'decisions' => ['en' => ['**Queue per domain** — isolated']],
        'metrics' => [['value' => '3', 'label' => ['en' => 'queues', 'de' => 'Queues', 'cs' => 'fronty']]],
        'diagram' => ['source' => 'Shop', 'hub' => 'Exchange', 'targets' => ['queue: a']],
    ]);

    $response = $this->get("/{$locale}/projects/rabbit")
        ->assertOk()
        ->assertSee('<strong>Queue per domain</strong>', false)
        ->assertSee('Exchange');

    if ($locale === 'de') {
        $response->assertSee('Von Cron zu Queues');
    } else {
        $response->assertSee('From cron to queues');
    }
})->with(['de', 'en', 'cs']);

it('strips raw html from case study markdown', function (): void {
    $project = Project::factory()->create(['slug' => 'xss']);
    CaseStudy::factory()->for($project)->create(['problem' => ['en' => "Hello <script>alert(1)</script>\n\n[link](javascript:alert(1))"]]);

    $this->get('/en/projects/xss')
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertDontSee('javascript:alert', false);
});

it('returns 404 for projects without a case study or unpublished ones', function (): void {
    Project::factory()->create(['slug' => 'plain']);
    $hidden = Project::factory()->unpublished()->create(['slug' => 'hidden']);
    CaseStudy::factory()->for($hidden)->create();

    $this->get('/en/projects/plain')->assertNotFound();
    $this->get('/en/projects/hidden')->assertNotFound();
});

it('hides a case study switched off in the admin', function (): void {
    $project = Project::factory()->create(['slug' => 'draft-study', 'title' => ['en' => 'Draft study project']]);
    CaseStudy::factory()->for($project)->hidden()->create();

    $this->get('/en/projects/draft-study')->assertNotFound();

    $this->get('/en/projects')
        ->assertSee('Draft study project')
        ->assertDontSee(url('/en/projects/draft-study'));
});
