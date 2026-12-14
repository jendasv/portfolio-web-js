<?php

declare(strict_types=1);

use App\Enums\AvailabilityStatus;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Reference;
use App\Settings\AvailabilitySettings;
use App\Settings\BeyondSettings;
use App\Settings\ContactSettings;
use App\Settings\SiteSettings;

it('renders the home page sections', function (): void {
    Project::factory()->featured()->create(['title' => ['en' => 'Featured one']]);
    Project::factory()->create(['title' => ['en' => 'Not featured']]);

    $this->get('/en')
        ->assertOk()
        ->assertSee('Ing. Jan Svoboda')
        ->assertSee('Tools I use every day')
        ->assertSee('Featured one')
        ->assertDontSee('Not featured')
        ->assertSee('images/portrait-440.avif', false)
        ->assertSee('fetchpriority="high"', false);
});

it('shows the availability from the settings', function (): void {
    $settings = app(AvailabilitySettings::class);
    $settings->status = AvailabilityStatus::Booked;
    $settings->until = ['en' => 'March 2027', 'de' => 'März 2027'];
    $settings->save();

    $this->get('/de')->assertSee('Ausgebucht bis März 2027');
    $this->get('/cs')->assertSee('March 2027'); // falls back to English
});

it('hides pricing until it is enabled', function (): void {
    $this->get('/en/services')->assertOk()->assertDontSee('Pick what fits the job');

    $site = app(SiteSettings::class);
    $site->show_pricing = true;
    $site->save();

    $this->get('/en/services')->assertSee('Pick what fits the job');
});

it('shows published references and faqs on services', function (): void {
    Reference::factory()->create(['quote' => ['en' => 'Great to work with.']]);
    Reference::factory()->create(['quote' => ['en' => 'Hidden quote'], 'is_published' => false]);
    Faq::factory()->create(['question' => ['en' => 'Is this a question?']]);

    $this->get('/en/services')
        ->assertSee('Great to work with.')
        ->assertDontSee('Hidden quote')
        ->assertSee('Is this a question?')
        ->assertSee('id="build"', false)
        ->assertSee('id="maintain"', false);
});

it('hides references when switched off', function (): void {
    Reference::factory()->create(['quote' => ['en' => 'Great to work with.']]);

    $site = app(SiteSettings::class);
    $site->show_references = false;
    $site->save();

    $this->get('/en/services')->assertDontSee('Great to work with.');
});

it('renders the legal pages in German with a note in other languages', function (string $page): void {
    $contact = app(ContactSettings::class);
    $contact->email = 'office@example.at';
    $contact->save();

    $this->get("/de/{$page}")
        ->assertOk()
        ->assertSee('office@example.at')
        ->assertDontSee('This page is available in German only');

    $this->get("/en/{$page}")
        ->assertOk()
        ->assertSee('<div class="legal__content" lang="de">', false)
        ->assertSee('This page is available in German only');
})->with(['impressum', 'datenschutz']);

it('renders a localized 404 page', function (): void {
    $this->get('/cs/does-not-exist')
        ->assertNotFound()
        ->assertSee('<html lang="cs">', false)
        ->assertSee('noindex', false);

    $this->get('/whatever', ['Accept-Language' => 'fr'])->assertNotFound()->assertSee('<html lang="de">', false);
});

it('renders the standalone 500 page without the database', function (): void {
    $html = view('errors.500')->render();

    expect($html)->toContain('Something broke on my side.')
        ->and($html)->toContain('/css/error.css')
        ->and($html)->not->toContain('@vite');
});

it('offers the CV download when a file is set', function (): void {
    $this->get('/en/experience')->assertSee('The CV will be available here soon.');

    $contact = app(ContactSettings::class);
    $contact->cv_path = 'cv/jan-svoboda.pdf';
    $contact->save();

    $this->get('/en/experience')->assertSee('storage/cv/jan-svoboda.pdf', false);
});

it('shows the hobbies from the admin settings in the current language', function (): void {
    $beyond = app(BeyondSettings::class);
    $beyond->text = ['en' => 'Life outside work.', 'de' => 'Leben neben der Arbeit.', 'cs' => ''];
    $beyond->hobbies = [
        ['title' => ['en' => 'Climbing', 'de' => 'Klettern', 'cs' => 'Lezení'], 'text' => ['en' => 'Up high.', 'de' => 'Hoch hinaus.', 'cs' => null]],
        ['title' => ['en' => 'Chess'], 'text' => ['en' => 'Slow thinking.']],
        ['title' => ['en' => 'Cooking'], 'text' => ['en' => 'For the family.']],
    ];
    $beyond->save();

    $this->get('/de/experience')
        ->assertOk()
        ->assertSee('Leben neben der Arbeit.')
        ->assertSee('Klettern')
        ->assertSee('Hoch hinaus.')
        ->assertSee('Chess');

    $this->get('/cs/experience')
        ->assertOk()
        ->assertSee('Life outside work.')
        ->assertSee('Lezení')
        ->assertSee('Up high.');
});
