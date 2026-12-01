<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FaqPage;
use App\Models\Concerns\HasTranslatedContent;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property FaqPage $page
 * @property string $question
 * @property string $answer
 * @property bool $is_published
 * @property int $sort
 */
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory;

    use HasTranslatedContent;

    /** @var list<string> */
    public array $translatable = ['question', 'answer'];

    protected $fillable = ['page', 'question', 'answer', 'is_published', 'sort'];

    protected function casts(): array
    {
        return [
            'page' => FaqPage::class,
            'is_published' => 'boolean',
            'sort' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublishedFor(Builder $query, FaqPage $page): void
    {
        $query->where('page', $page)->where('is_published', true)->orderBy('sort')->orderBy('id');
    }
}
