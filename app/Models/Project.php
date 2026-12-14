<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslatedContent;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property int $id
 * @property string $slug
 * @property string $kind
 * @property string $title
 * @property string $summary
 * @property list<string>|null $points
 * @property string|null $stack
 * @property string|null $url
 * @property bool $is_featured
 * @property bool $is_published
 * @property int $sort
 * @property-read CaseStudy|null $caseStudy
 */
class Project extends Model implements HasMedia
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    use HasTranslatedContent;
    use InteractsWithMedia;

    public const string SCREENSHOT = 'screenshot';

    /** @var list<string> */
    public array $translatable = ['kind', 'title', 'summary', 'points'];

    protected $fillable = [
        'slug', 'kind', 'title', 'summary', 'points', 'stack', 'url', 'is_featured', 'is_published', 'sort',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort' => 'integer',
        ];
    }

    /**
     * @return HasOne<CaseStudy, $this>
     */
    public function caseStudy(): HasOne
    {
        return $this->hasOne(CaseStudy::class);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort')->orderBy('id');
    }

    public function isExternal(): bool
    {
        return filled($this->url);
    }

    /**
     * Whether the project has a case study that is shown on the public site.
     */
    public function hasCaseStudy(): bool
    {
        return $this->caseStudy?->is_published === true;
    }

    public function host(): ?string
    {
        $host = $this->url !== null ? parse_url($this->url, PHP_URL_HOST) : null;

        return is_string($host) ? preg_replace('/^www\./', '', $host) : null;
    }

    public function registerMediaCollections(): void
    {
        // Explicit disk: the Filament upload field would otherwise fall back to the private default disk.
        $this->addMediaCollection(self::SCREENSHOT)
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        foreach ([640 => 'thumb', 1280 => 'thumb-2x'] as $width => $name) {
            foreach (['webp', 'avif', 'jpg'] as $format) {
                $this->addMediaConversion($name.'-'.$format)
                    ->performOnCollections(self::SCREENSHOT)
                    ->fit(Fit::Crop, $width, (int) round($width / 1.6))
                    ->format($format);
            }
        }
    }
}
