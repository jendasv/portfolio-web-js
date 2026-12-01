<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('renders a picture with avif, webp and jpeg sources', function (): void {
    $html = Blade::render('<x-picture name="portrait" alt="Portrait" sizes="440px" :priority="true" />');

    expect($html)
        ->toContain('type="image/avif"')
        ->toContain('images/portrait-440.webp 440w')
        ->toContain('images/portrait-880.jpg 880w')
        ->toContain('width="440"')
        ->toContain('height="550"')
        ->toContain('alt="Portrait"')
        ->toContain('fetchpriority="high"');
});

it('builds image variants', function (): void {
    $target = public_path('images/avatar-72.webp');
    File::delete($target);

    $this->artisan('images:build', ['preset' => 'avatar'])->assertSuccessful();

    expect(File::exists($target))->toBeTrue()
        ->and(array_slice((array) getimagesize($target), 0, 2))->toBe([72, 72]);
});
