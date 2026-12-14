<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslatedContent;
use Database\Factories\CaseStudyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $project_id
 * @property string $title
 * @property string|null $lead
 * @property string|null $client
 * @property string|null $role
 * @property string|null $period
 * @property string|null $stack
 * @property string|null $problem
 * @property string|null $solution
 * @property array{source?: string|null, hub?: string|null, targets?: list<string>}|null $diagram
 * @property string|null $diagram_caption
 * @property list<string>|null $decisions
 * @property string|null $result
 * @property list<array{value: string, label: array<string, string>}>|null $metrics
 * @property string|null $takeaway
 * @property bool $is_published
 * @property-read Project $project
 */
class CaseStudy extends Model
{
    /** @use HasFactory<CaseStudyFactory> */
    use HasFactory;

    use HasTranslatedContent;

    /** @var list<string> */
    public array $translatable = [
        'title', 'lead', 'role', 'problem', 'solution', 'diagram_caption', 'decisions', 'result', 'takeaway',
    ];

    protected $fillable = [
        'title', 'lead', 'client', 'role', 'period', 'stack', 'problem', 'solution', 'diagram',
        'diagram_caption', 'decisions', 'result', 'metrics', 'takeaway', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'diagram' => 'array',
            'metrics' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Metrics with the label in the current locale (falls back to English).
     *
     * @return list<array{value: string, label: string}>
     */
    public function localizedMetrics(): array
    {
        $locale = app()->getLocale();

        return array_map(static fn (array $metric): array => [
            'value' => (string) $metric['value'],
            'label' => (string) ($metric['label'][$locale] ?? $metric['label']['en'] ?? ''),
        ], $this->metrics ?? []);
    }
}
