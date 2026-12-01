<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\GenerateSitemap;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

/**
 * robots.txt and a sitemap fallback (the scheduler writes public/sitemap.xml daily;
 * the web server serves that file directly when it exists).
 */
class SeoController
{
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', '', 'Sitemap: '.url('sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(GenerateSitemap $sitemap): BaseResponse
    {
        return $sitemap->handle()->toResponse(request());
    }
}
