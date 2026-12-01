<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\ContactTopic;

final readonly class ContactMessageData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $company,
        public ContactTopic $topic,
        public string $message,
        public string $locale,
    ) {}
}
