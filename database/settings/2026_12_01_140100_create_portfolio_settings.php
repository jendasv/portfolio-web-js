<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('availability.status', 'available');
        $this->migrator->add('availability.until', ['en' => '', 'de' => '', 'cs' => '']);

        // Placeholders from the design — real values are entered in the admin (docs/TODO-content.md).
        $this->migrator->add('contact.email', 'kontakt@jansvoboda.example');
        $this->migrator->add('contact.street', null);
        $this->migrator->add('contact.postal_code', null);
        $this->migrator->add('contact.city', 'Klagenfurt am Wörthersee');
        $this->migrator->add('contact.github_url', null);
        $this->migrator->add('contact.linkedin_url', null);
        $this->migrator->add('contact.cv_path', null);

        $this->migrator->add('site.show_pricing', false);
        $this->migrator->add('site.show_references', true);
    }
};
