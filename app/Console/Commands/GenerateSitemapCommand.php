<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\GenerateSitemap;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sitemap:generate')]
#[Description('Write public/sitemap.xml (all pages and case studies in de, en, cs)')]
class GenerateSitemapCommand extends Command
{
    public function handle(GenerateSitemap $sitemap): int
    {
        $sitemap->writeTo(public_path('sitemap.xml'));

        $this->components->info('Sitemap written to public/sitemap.xml.');

        return self::SUCCESS;
    }
}
