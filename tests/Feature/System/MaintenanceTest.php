<?php

declare(strict_types=1);

use App\Filament\Pages\ManageMaintenance;
use App\Models\User;
use App\Settings\MaintenanceSettings;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

use function Pest\Livewire\livewire;

// Own test routes, so the tests keep working in projects that replace the starter's routes.
beforeEach(function (): void {
    Route::middleware(['web', 'maintenance'])->group(function (): void {
        Route::get('_maintenance-test', fn (): string => View::shared('maintenancePreview') ? 'Public page (preview)' : 'Public page');
        Route::get('_maintenance-test/legal', fn (): string => 'Legal page');
    });
});

function setMaintenance(bool $enabled, bool $adminPreview = true): void
{
    $settings = app(MaintenanceSettings::class);
    $settings->enabled = $enabled;
    $settings->admin_preview = $adminPreview;
    $settings->save();
}

it('serves public routes when maintenance is off', function (): void {
    $this->get('/_maintenance-test')->assertOk()->assertSee('Public page')->assertDontSee('(preview)');
});

it('answers public routes with a non-cacheable 503 page', function (): void {
    setMaintenance(true);

    $response = $this->get('/_maintenance-test')
        ->assertStatus(503)
        ->assertViewIs((string) config('maintenance.view'))
        ->assertHeader('Retry-After', (string) config('maintenance.retry_after'))
        ->assertHeader('X-Robots-Tag', 'noindex');

    expect($response->headers->get('Cache-Control'))->toContain('no-store');
});

it('renders the default maintenance page', function (): void {
    config(['maintenance.view' => 'errors.503']);
    setMaintenance(true);

    $this->get('/_maintenance-test')->assertStatus(503)->assertSee('HTTP 503');
});

it('is back online right after switching maintenance off', function (): void {
    setMaintenance(true);
    $this->get('/_maintenance-test')->assertStatus(503);

    setMaintenance(false);
    $this->get('/_maintenance-test')->assertOk();
});

it('keeps the admin and health check reachable', function (): void {
    setMaintenance(true, adminPreview: false);

    $this->get('/admin/login')->assertOk();
    $this->get('/up')->assertOk();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get('/admin')
        ->assertOk();
});

it('shows the website to admins when preview is on', function (): void {
    setMaintenance(true);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get('/_maintenance-test')
        ->assertOk()
        ->assertSee('Public page (preview)');
});

it('shows the maintenance page to admins when preview is off', function (): void {
    setMaintenance(true, adminPreview: false);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get('/_maintenance-test')
        ->assertStatus(503);
});

it('shows the maintenance page to users without panel access', function (): void {
    setMaintenance(true);

    $this->actingAs(User::factory()->create())
        ->get('/_maintenance-test')
        ->assertStatus(503);
});

it('keeps excepted paths reachable', function (): void {
    config(['maintenance.except' => ['_maintenance-test/legal']]);
    setMaintenance(true);

    $this->get('/_maintenance-test/legal')->assertOk()->assertSee('Legal page');
    $this->get('/_maintenance-test')->assertStatus(503);
});

it('switches maintenance mode in the admin', function (): void {
    $this->actingAs(User::factory()->withPermissions(['settings.manage'])->create());

    $this->get(ManageMaintenance::getUrl())->assertOk();

    livewire(ManageMaintenance::class)
        ->fillForm(['enabled' => true, 'admin_preview' => false])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = app(MaintenanceSettings::class)->refresh();

    expect($settings->enabled)->toBeTrue()
        ->and($settings->admin_preview)->toBeFalse();
});

it('hides the maintenance page from users without permission', function (): void {
    $this->actingAs(User::factory()->withPermissions(['user.view_any'])->create())
        ->get(ManageMaintenance::getUrl())
        ->assertForbidden();
});
