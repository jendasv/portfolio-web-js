<?php

declare(strict_types=1);

namespace App\Actions;

use App\Services\ImageVariants;
use App\Settings\PhotoSettings;
use Illuminate\Support\Facades\Storage;

/**
 * Generates variants of the photos uploaded in the admin. A preset is only rebuilt when its
 * source changed (the version is a hash of the file), so saving the form again is cheap.
 * Old variants and uploads no longer referenced are deleted.
 */
final readonly class BuildPhotoVariants
{
    public function __construct(private ImageVariants $variants) {}

    /**
     * @return list<string> presets that were rebuilt or reset to the default
     */
    public function handle(): array
    {
        $settings = app(PhotoSettings::class);
        $settings->refresh();

        $disk = Storage::disk(PhotoSettings::VARIANT_DISK);
        $disk->makeDirectory(PhotoSettings::VARIANT_DIRECTORY);

        /** @var array<string, array{source: string, ratio: array{int, int}, widths: list<int>, focus?: float}> $presets */
        $presets = config('images.presets');
        // Settings properties are lazy-loaded (magic), so the array is modified as a copy.
        $versions = $settings->versions;
        $changed = [];

        foreach ($presets as $name => $preset) {
            $source = $settings->sourcePathFor($name);
            $old = $settings->versionFor($name);
            $version = $source === null ? null : substr((string) hash_file('xxh128', $source), 0, 12);

            if ($version === $old) {
                continue;
            }

            if ($source !== null && $version !== null) {
                foreach ($preset['widths'] as $width) {
                    foreach (ImageVariants::FORMATS as $format) {
                        $this->variants->render(
                            $source,
                            $disk->path(PhotoSettings::variantPath($name, $width, $version, $format)),
                            $width,
                            ImageVariants::height($preset, $width),
                            $format,
                            $preset['focus'] ?? null,
                        );
                    }
                }
            }

            $versions[$name] = $version;
            $changed[] = $name;

            if ($old !== null) {
                $this->deleteVariants($name, $old, $preset['widths']);
            }
        }

        if ($changed !== []) {
            $settings->versions = $versions;
            $settings->save();
        }

        $this->deleteOrphanedSources($settings);

        return $changed;
    }

    /**
     * @param  list<int>  $widths
     */
    private function deleteVariants(string $preset, string $version, array $widths): void
    {
        $paths = [];

        foreach ($widths as $width) {
            foreach (ImageVariants::FORMATS as $format) {
                $paths[] = PhotoSettings::variantPath($preset, $width, $version, $format);
            }
        }

        Storage::disk(PhotoSettings::VARIANT_DISK)->delete($paths);
    }

    /** Replaced or removed originals are not deleted by the upload field, keep the private disk clean. */
    private function deleteOrphanedSources(PhotoSettings $settings): void
    {
        $disk = Storage::disk(PhotoSettings::SOURCE_DISK);
        $used = array_filter($settings->sources);

        $orphans = array_diff($disk->files(PhotoSettings::SOURCE_DIRECTORY), $used);

        $disk->delete(array_values($orphans));
    }
}
