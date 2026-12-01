<?php

declare(strict_types=1);

namespace App\Settings;

use Illuminate\Support\Facades\Storage;
use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public string $email;

    public ?string $street;

    public ?string $postal_code;

    public string $city;

    public ?string $github_url;

    public ?string $linkedin_url;

    /** Path of the CV PDF on the "public" disk. */
    public ?string $cv_path;

    public static function group(): string
    {
        return 'contact';
    }

    public function cvUrl(): ?string
    {
        return filled($this->cv_path) ? Storage::disk('public')->url((string) $this->cv_path) : null;
    }
}
