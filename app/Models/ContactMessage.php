<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContactTopic;
use Carbon\CarbonImmutable;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * Message from the contact form. Contains no IP address; deleted after 12 months.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $company
 * @property ContactTopic $topic
 * @property string $message
 * @property string $locale
 * @property CarbonImmutable|null $read_at
 * @property CarbonImmutable $created_at
 */
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    use MassPrunable;

    public const int RETENTION_MONTHS = 12;

    protected $fillable = ['name', 'email', 'company', 'topic', 'message', 'locale', 'read_at'];

    protected function casts(): array
    {
        return [
            'topic' => ContactTopic::class,
            'read_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return Builder<self>
     */
    public function prunable(): Builder
    {
        return self::query()->where('created_at', '<', now()->subMonths(self::RETENTION_MONTHS));
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        if (! $this->isRead()) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }
}
