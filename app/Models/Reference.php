<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslatedContent;
use Database\Factories\ReferenceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $quote
 * @property string $name
 * @property string|null $role
 * @property string|null $company
 * @property bool $is_published
 * @property int $sort
 */
class Reference extends Model
{
    /** @use HasFactory<ReferenceFactory> */
    use HasFactory;

    use HasTranslatedContent;

    /** @var list<string> */
    public array $translatable = ['quote'];

    protected $fillable = ['quote', 'name', 'role', 'company', 'is_published', 'sort'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderBy('id');
    }
}
