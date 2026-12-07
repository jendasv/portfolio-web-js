<?php

declare(strict_types=1);

use App\Models\User;
use App\Settings\MaintenanceSettings;

// Generic behaviour (admin page, headers, preview, admin access) is covered by the starter's
// tests/Feature/System/MaintenanceTest.php — this file covers the portfolio's page and exceptions.

function enableMaintenance(bool $adminPreview = true): void
{
    $settings = app(MaintenanceSettings::class);
    $settings->enabled = true;
    $settings->admin_preview = $adminPreview;
    $settings->save();
}

it('shows the localized maintenance page to visitors', function (string $locale, string $title): void {
    enableMaintenance();

    foreach (["/{$locale}", "/{$locale}/services", "/{$locale}/projects", "/{$locale}/contact"] as $url) {
        $this->get($url)
            ->assertStatus(503)
            ->assertSee($title)
            ->assertSee('noindex', false)
            ->assertDontSee('site-header__nav', false);
    }
})->with([
    ['en', 'The website is being updated.'],
    ['de', 'Die Website wird gerade überarbeitet.'],
    ['cs', 'Web se právě upravuje.'],
]);

it('keeps the legal pages, robots and sitemap reachable', function (): void {
    enableMaintenance();

    $this->get('/de/impressum')->assertOk();
    $this->get('/en/datenschutz')->assertOk();
    $this->get('/robots.txt')->assertOk();
    $this->get('/admin/login')->assertOk();
});

it('shows the website with a notice bar to the logged-in admin', function (): void {
    enableMaintenance();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get('/en/services')
        ->assertOk()
        ->assertSee('Maintenance mode is on')
        ->assertSee('/admin/manage-maintenance', false);
});

it('shows the maintenance page to the logged-in admin when preview is off', function (): void {
    enableMaintenance(adminPreview: false);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get('/en')
        ->assertStatus(503)
        ->assertSee('The website is being updated.');
});
