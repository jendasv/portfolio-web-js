<?php

declare(strict_types=1);

use App\Models\CaseStudy;
use App\Models\Project;
use Illuminate\Support\Facades\File;

it('disallows crawling outside production', function (): void {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /');
});

it('points crawlers to the sitemap in production', function (): void {
    app()->detectEnvironment(fn (): string => 'production');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.url('sitemap.xml'));
});

it('lists all pages and case studies in every language', function (): void {
    $withStudy = Project::factory()->create(['slug' => 'with-study']);
    CaseStudy::factory()->for($withStudy)->create();
    $hidden = Project::factory()->unpublished()->create(['slug' => 'hidden-study']);
    CaseStudy::factory()->for($hidden)->create();
    $draft = Project::factory()->create(['slug' => 'draft-study']);
    CaseStudy::factory()->for($draft)->hidden()->create();
    Project::factory()->create(['slug' => 'no-study']);

    $response = $this->get('/sitemap.xml')->assertOk();
    $xml = $response->getContent();

    foreach (['de', 'en', 'cs'] as $locale) {
        expect($xml)
            ->toContain('<loc>'.url($locale).'</loc>')
            ->toContain('<loc>'.url("{$locale}/services").'</loc>')
            ->toContain('<loc>'.url("{$locale}/projects/with-study").'</loc>');
    }

    expect($xml)
        ->toContain('hreflang="x-default" href="'.url('de').'"')
        ->not->toContain('hidden-study')
        ->not->toContain('no-study')
        ->not->toContain('draft-study')
        ->and(substr_count((string) $xml, '<url>'))->toBe(27);
});

it('writes the sitemap file', function (): void {
    $path = public_path('sitemap.xml');
    File::delete($path);

    $this->artisan('sitemap:generate')->assertSuccessful();

    expect(File::get($path))->toContain('<urlset');
    File::delete($path);
});

it('renders structured data, social tags and icons', function (): void {
    $html = $this->get('/en')->assertOk()->getContent();

    preg_match('#<script type="application/ld\+json">(.+?)</script>#s', (string) $html, $match);
    $data = json_decode($match[1] ?? '', true, flags: JSON_THROW_ON_ERROR);

    expect(collect($data['@graph'])->pluck('@type')->all())->toBe(['Person', 'ProfessionalService'])
        ->and($html)->toContain('property="og:image" content="'.asset('images/og-image.png').'"')
        ->and($html)->toContain('favicon.svg');

    foreach (['images/og-image.png', 'favicon.svg', 'favicon.ico', 'apple-touch-icon.png', 'site.webmanifest', 'images/icon-512.png'] as $file) {
        expect(public_path($file))->toBeFile();
    }
});

it('has unique titles and descriptions per page', function (string $locale): void {
    $pages = ['', '/services', '/stack', '/experience', '/projects', '/contact'];
    $titles = [];
    $descriptions = [];

    foreach ($pages as $page) {
        $html = (string) $this->get("/{$locale}{$page}")->assertOk()->getContent();
        preg_match('#<title>(.+?)</title>#', $html, $title);
        preg_match('#<meta name="description" content="([^"]+)"#', $html, $description);
        $titles[] = $title[1] ?? '';
        $descriptions[] = $description[1] ?? '';
    }

    expect(array_unique($titles))->toHaveCount(count($pages))
        ->and(array_filter(array_unique($descriptions)))->toHaveCount(count($pages));
})->with(['de', 'en', 'cs']);
