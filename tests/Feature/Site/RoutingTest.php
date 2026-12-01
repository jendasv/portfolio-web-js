<?php

declare(strict_types=1);

use App\Enums\Locale;

dataset('locales', Locale::values());

dataset('pages', [
    'home' => '',
    'services' => 'services',
    'stack' => 'stack',
    'experience' => 'experience',
    'projects' => 'projects',
    'contact' => 'contact',
    'impressum' => 'impressum',
    'datenschutz' => 'datenschutz',
]);

it('renders every page in every language', function (string $locale, string $path): void {
    $this->get("/{$locale}/{$path}")
        ->assertOk()
        ->assertSee('<html lang="'.$locale.'">', false);
})->with('locales')->with('pages');

it('redirects the root by Accept-Language', function (string $header, string $expected): void {
    $this->get('/', ['Accept-Language' => $header])
        ->assertRedirect("/{$expected}")
        ->assertHeader('Vary', 'Accept-Language');
})->with([
    'czech' => ['cs-CZ,cs;q=0.9,en;q=0.8', 'cs'],
    'english' => ['en-US,en;q=0.9', 'en'],
    'austrian german' => ['de-AT', 'de'],
    'unsupported' => ['fr-FR,fr;q=0.9', 'de'],
    'empty' => ['', 'de'],
]);

it('returns 404 for an unsupported locale', function (): void {
    $this->get('/fr/services')->assertNotFound();
});

it('renders hreflang alternates, x-default and canonical', function (): void {
    $this->get('/en/services')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/en/services').'">', false)
        ->assertSee('hreflang="de" href="'.url('/de/services').'"', false)
        ->assertSee('hreflang="cs" href="'.url('/cs/services').'"', false)
        ->assertSee('hreflang="x-default" href="'.url('/de/services').'"', false);
});

it('links the language switcher to the same page', function (): void {
    $this->get('/cs/stack')
        ->assertOk()
        ->assertSee('href="'.url('/de/stack').'"', false)
        ->assertSee('href="'.url('/en/stack').'"', false);
});

it('marks the active navigation item', function (): void {
    $this->get('/en/stack')
        ->assertSeeInOrder(['href="'.url('/en/stack').'"', 'aria-current="page"'], false);
});

it('serves the styleguide outside production only', function (): void {
    $this->get('/_styleguide')->assertOk();
});
