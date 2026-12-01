<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\BuildImages;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('images:build {preset? : Only this preset} {--force : Rebuild unchanged images}')]
#[Description('Generate AVIF/WebP/JPEG variants of the static photos in resources/images')]
class BuildImagesCommand extends Command
{
    public function handle(BuildImages $images): int
    {
        $preset = $this->argument('preset');
        $result = $images->handle((bool) $this->option('force'), is_string($preset) ? $preset : null);

        foreach ($result['built'] as $file) {
            $this->line("  <info>built</info>   public/images/{$file}");
        }

        $this->components->info(sprintf('%d built, %d unchanged.', count($result['built']), count($result['skipped'])));

        return self::SUCCESS;
    }
}
