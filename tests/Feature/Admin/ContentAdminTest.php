<?php

declare(strict_types=1);

use App\Enums\AvailabilityStatus;
use App\Filament\Pages\Website\ManageAvailability;
use App\Filament\Pages\Website\ManageBeyond;
use App\Filament\Pages\Website\ManageContactSettings;
use App\Filament\Pages\Website\ManagePhotos;
use App\Filament\Pages\Website\ManageSiteSettings;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\References\ReferenceResource;
use App\Models\CaseStudy;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Reference;
use App\Models\User;
use App\Settings\AvailabilitySettings;
use App\Settings\BeyondSettings;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

it('keeps content pages away from guests', function (string $url): void {
    $this->get($url)->assertRedirect('/admin/login');
})->with([
    'projects' => fn (): string => ProjectResource::getUrl('index'),
    'references' => fn (): string => ReferenceResource::getUrl('index'),
    'faqs' => fn (): string => FaqResource::getUrl('index'),
    'messages' => fn (): string => ContactMessageResource::getUrl('index'),
    'availability' => fn (): string => ManageAvailability::getUrl(),
    'photos' => fn (): string => ManagePhotos::getUrl(),
    'beyond' => fn (): string => ManageBeyond::getUrl(),
]);

it('lets a super admin open every content page', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    $project = Project::factory()->create();
    CaseStudy::factory()->for($project)->create();

    foreach ([
        ProjectResource::getUrl('index'),
        ProjectResource::getUrl('create'),
        ProjectResource::getUrl('edit', ['record' => $project]),
        ReferenceResource::getUrl('index'),
        ReferenceResource::getUrl('edit', ['record' => Reference::factory()->create()]),
        FaqResource::getUrl('index'),
        FaqResource::getUrl('edit', ['record' => Faq::factory()->create()]),
        ContactMessageResource::getUrl('index'),
        ContactMessageResource::getUrl('view', ['record' => ContactMessage::factory()->create()]),
        ManageAvailability::getUrl(),
        ManageContactSettings::getUrl(),
        ManageSiteSettings::getUrl(),
        ManagePhotos::getUrl(),
        ManageBeyond::getUrl(),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

it('denies content resources without permission', function (): void {
    $this->actingAs(User::factory()->withPermissions(['user.view_any'])->create());

    $this->get(ProjectResource::getUrl('index'))->assertForbidden();
    $this->get(ContactMessageResource::getUrl('index'))->assertForbidden();
    $this->get(ManageAvailability::getUrl())->assertForbidden();
    $this->get(ManagePhotos::getUrl())->assertForbidden();
    $this->get(ManageBeyond::getUrl())->assertForbidden();
});

it('creates a project with translations and a case study', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());
    $undoRepeaterFake = Repeater::fake();

    livewire(CreateProject::class)
        ->fillForm([
            'slug' => 'new-project',
            'kind' => ['en' => 'SaaS', 'de' => 'SaaS'],
            'title' => ['en' => 'New project', 'de' => 'Neues Projekt', 'cs' => ''],
            'summary' => ['en' => 'Summary'],
            'points' => ['en' => [['point' => 'One'], ['point' => 'Two']]],
            'caseStudy' => ['title' => ['en' => 'How it was built'], 'client' => 'ACME'],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $project = Project::query()->where('slug', 'new-project')->with('caseStudy')->sole();

    expect($project->getTranslations('title'))->toEqual(['en' => 'New project', 'de' => 'Neues Projekt'])
        ->and($project->getTranslation('points', 'en'))->toBe(['One', 'Two'])
        ->and($project->caseStudy?->client)->toBe('ACME');

    $undoRepeaterFake();
});

it('fills the edit form with all translations', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    $project = Project::factory()->create(['title' => ['en' => 'English', 'cs' => 'Česky']]);

    livewire(EditProject::class, ['record' => $project->getRouteKey()])
        ->assertSchemaStateSet(['title.en' => 'English', 'title.cs' => 'Česky']);
});

it('hides a case study without deleting it', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());
    $undoRepeaterFake = Repeater::fake();

    $project = Project::factory()->create();
    CaseStudy::factory()->for($project)->create(['client' => 'ACME']);

    livewire(EditProject::class, ['record' => $project->getRouteKey()])
        ->fillForm(['caseStudy.is_published' => false])
        ->call('save')
        ->assertHasNoFormErrors();

    $caseStudy = $project->refresh()->caseStudy;

    expect($caseStudy?->is_published)->toBeFalse()
        ->and($caseStudy?->client)->toBe('ACME')
        ->and($project->hasCaseStudy())->toBeFalse();

    $undoRepeaterFake();
});

it('stores project screenshots on the public disk', function (): void {
    Storage::fake('public');
    Storage::fake('local');
    $this->actingAs(User::factory()->superAdmin()->create());
    $project = Project::factory()->create();

    livewire(EditProject::class, ['record' => $project->getRouteKey()])
        ->fillForm(['screenshot' => UploadedFile::fake()->image('shot.jpg', 1280, 800)])
        ->call('save')
        ->assertHasNoFormErrors();

    $media = $project->refresh()->getFirstMedia(Project::SCREENSHOT);

    expect($media?->disk)->toBe('public')
        ->and($media?->getUrl('thumb-jpg'))->toContain('/storage/');
    Storage::disk('public')->assertExists($media->getPathRelativeToRoot('thumb-jpg'));
});

it('requires the English source texts', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    livewire(CreateProject::class)
        ->fillForm(['slug' => 'x', 'title' => ['de' => 'Nur Deutsch']])
        ->call('create')
        ->assertHasFormErrors(['title.en' => 'required', 'kind.en' => 'required']);
});

it('marks a message as read when it is opened', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    $message = ContactMessage::factory()->create();

    livewire(ViewContactMessage::class, ['record' => $message->getRouteKey()]);

    expect($message->fresh()?->isRead())->toBeTrue()
        ->and(ContactMessageResource::getNavigationBadge())->toBeNull();
});

it('saves the availability settings', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    livewire(ManageAvailability::class)
        ->fillForm(['status' => AvailabilityStatus::Limited->value, 'until' => ['en' => 'March 2027', 'de' => 'März 2027', 'cs' => 'březen 2027']])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = app(AvailabilitySettings::class);
    $settings->refresh();

    expect($settings->status)->toBe(AvailabilityStatus::Limited)
        ->and($settings->until['de'])->toBe('März 2027');
});

it('saves the hobby texts in every language', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    $current = app(BeyondSettings::class);
    $text = $current->text;
    $text['cs'] = 'Úvod sekce';
    $hobbies = $current->hobbies;
    $hobbies[0]['title']['de'] = 'Klettern';
    $hobbies[0]['text']['de'] = 'Hoch hinaus.';

    livewire(ManageBeyond::class)
        ->assertSchemaStateSet(['hobbies.2.title.en' => 'Beer brewing'])
        ->fillForm(['text' => $text, 'hobbies' => $hobbies])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = app(BeyondSettings::class);
    $settings->refresh();

    expect($settings->text['cs'])->toBe('Úvod sekce')
        ->and($settings->hobbies[0]['title']['de'])->toBe('Klettern')
        ->and($settings->hobbies[0]['text']['de'])->toBe('Hoch hinaus.')
        ->and($settings->hobbies[2]['title']['en'])->toBe('Beer brewing');
});

it('requires the English hobby texts', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    livewire(ManageBeyond::class)
        ->fillForm(['hobbies' => [1 => ['title' => ['en' => '', 'de' => null, 'cs' => null], 'text' => ['en' => 'Text', 'de' => null, 'cs' => null]]]])
        ->call('save')
        ->assertHasFormErrors(['hobbies.1.title.en' => 'required']);
});

it('prunes messages older than twelve months', function (): void {
    $old = ContactMessage::factory()->create(['created_at' => now()->subMonths(13)]);
    $recent = ContactMessage::factory()->create(['created_at' => now()->subMonths(11)]);

    $this->artisan('model:prune', ['--model' => [ContactMessage::class]])->assertSuccessful();

    expect(ContactMessage::query()->pluck('id')->all())->toBe([$recent->id])
        ->and($old->fresh())->toBeNull();
});
