<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\BuildPhotoVariants;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Dispatched after Website → Photos is saved. Unique until it starts, so quick successive saves
 * collapse into one run, while a save during a run still queues the next one.
 */
class BuildPhotoVariantsJob implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function handle(BuildPhotoVariants $buildPhotoVariants): void
    {
        $buildPhotoVariants->handle();
    }
}
