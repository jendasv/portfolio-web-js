<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\Locale;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Sitemap of all public pages and case studies in every language, with hreflang alternates.
 */
final class GenerateSitemap
{
    /** Static pages (route name => priority). */
    private const array PAGES = [
        'home' => 1.0,
        'services' => 0.9,
        'projects.index' => 0.8,
        'stack' => 0.7,
        'experience' => 0.7,
        'contact' => 0.6,
        'impressum' => 0.2,
        'datenschutz' => 0.2,
    ];

    public function handle(): Sitemap
    {
        $sitemap = Sitemap::create();

        foreach (self::PAGES as $route => $priority) {
            $this->addLocalized($sitemap, $route, [], $priority);
        }

        $projects = Project::query()->published()->whereHas('caseStudy', fn (Builder $query) => $query->published())->with('caseStudy')->ordered()->get();

        foreach ($projects as $project) {
            $this->addLocalized($sitemap, 'projects.show', ['slug' => $project->slug], 0.6, $project->caseStudy?->updated_at);
        }

        return $sitemap;
    }

    public function writeTo(string $path): void
    {
        $this->handle()->writeToFile($path);
    }

    /**
     * @param  array<string, string>  $parameters
     */
    private function addLocalized(Sitemap $sitemap, string $route, array $parameters, float $priority, ?\DateTimeInterface $modified = null): void
    {
        $urls = [];

        foreach (Locale::cases() as $locale) {
            $urls[$locale->value] = route($route, [...$parameters, 'locale' => $locale->value]);
        }

        foreach ($urls as $url) {
            $tag = Url::create($url)->setPriority($priority);

            foreach ($urls as $alternateLocale => $alternateUrl) {
                $tag->addAlternate($alternateUrl, $alternateLocale);
            }

            $tag->addAlternate($urls[Locale::DEFAULT->value], 'x-default');

            if ($modified !== null) {
                $tag->setLastModificationDate($modified);
            }

            $sitemap->add($tag);
        }
    }
}
