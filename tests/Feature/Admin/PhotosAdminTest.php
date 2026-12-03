<?php

declare(strict_types=1);

use App\Actions\BuildPhotoVariants;
use App\Filament\Pages\Website\ManagePhotos;
use App\Models\User;
use App\Settings\PhotoSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

beforeEach(function (): void {
    Storage::fake(PhotoSettings::SOURCE_DISK);
    Storage::fake(PhotoSettings::VARIANT_DISK);
});

function uploadSource(string $preset, int $width = 200, int $height = 250): string
{
    $path = PhotoSettings::SOURCE_DIRECTORY."/{$preset}-".uniqid().'.jpg';
    Storage::disk(PhotoSettings::SOURCE_DISK)->put($path, UploadedFile::fake()->image('photo.jpg', $width, $height)->getContent());

    setSource($preset, $path);

    return $path;
}

function setSource(string $preset, ?string $path): void
{
    $settings = app(PhotoSettings::class);
    $settings->sources = [...$settings->sources, $preset => $path];
    $settings->save();
}

it('uploads a photo in the admin and builds its variants', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    livewire(ManagePhotos::class)
        ->fillForm(['sources.whiteboard' => UploadedFile::fake()->image('board.jpg', 400, 500)])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = app(PhotoSettings::class)->refresh();
    $version = $settings->versionFor('whiteboard');

    expect($settings->sources['whiteboard'])->toStartWith(PhotoSettings::SOURCE_DIRECTORY.'/')
        ->and($version)->not->toBeNull();

    foreach ([380, 760] as $width) {
        foreach (['avif', 'webp', 'jpg'] as $format) {
            Storage::disk(PhotoSettings::VARIANT_DISK)->assertExists(PhotoSettings::variantPath('whiteboard', $width, (string) $version, $format));
        }
    }
});

it('saves alt texts per language', function (): void {
    $this->actingAs(User::factory()->superAdmin()->create());

    livewire(ManagePhotos::class)
        ->fillForm(['alts.at-work' => ['en' => 'Desk', 'de' => 'Schreibtisch', 'cs' => 'Stůl']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(app(PhotoSettings::class)->refresh()->altFor('at-work', 'de'))->toBe('Schreibtisch');
});

it('only rebuilds photos whose file changed', function (): void {
    uploadSource('whiteboard');

    expect(app(BuildPhotoVariants::class)->handle())->toBe(['whiteboard'])
        ->and(app(BuildPhotoVariants::class)->handle())->toBe([]);
});

it('cuts the avatar from the portrait unless an avatar is uploaded', function (): void {
    uploadSource('portrait');

    expect(app(BuildPhotoVariants::class)->handle())->toBe(['portrait', 'avatar']);

    uploadSource('avatar', 200, 200);

    expect(app(BuildPhotoVariants::class)->handle())->toBe(['avatar']);
});

it('goes back to the default and cleans up when a photo is removed', function (): void {
    $source = uploadSource('whiteboard');
    app(BuildPhotoVariants::class)->handle();
    $version = (string) app(PhotoSettings::class)->versionFor('whiteboard');

    setSource('whiteboard', null);
    app(BuildPhotoVariants::class)->handle();

    expect(app(PhotoSettings::class)->versionFor('whiteboard'))->toBeNull();
    Storage::disk(PhotoSettings::VARIANT_DISK)->assertMissing(PhotoSettings::variantPath('whiteboard', 380, $version, 'jpg'));
    Storage::disk(PhotoSettings::SOURCE_DISK)->assertMissing($source);
});

it('renders the uploaded photo, or the default without an upload', function (): void {
    app()->setLocale('en');

    expect(Blade::render('<x-picture name="whiteboard" />'))
        ->toContain('images/whiteboard-380.jpg')
        ->toContain('alt="Jan Svoboda explaining a system design at a whiteboard"');

    uploadSource('whiteboard');
    app(BuildPhotoVariants::class)->handle();
    $version = (string) app(PhotoSettings::class)->versionFor('whiteboard');

    expect(Blade::render('<x-picture name="whiteboard" />'))
        ->toContain("photos/whiteboard-760-{$version}.avif 760w")
        ->not->toContain('images/whiteboard-380.jpg');
});
