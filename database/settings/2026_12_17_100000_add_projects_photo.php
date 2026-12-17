<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->addPreset('sources', null);
        $this->addPreset('versions', null);
        $this->addPreset('alts', [
            'en' => 'Collage of screenshots from projects Jan has worked on',
            'de' => 'Collage aus Screenshots von Projekten, an denen Jan gearbeitet hat',
            'cs' => 'Koláž snímků obrazovky z projektů, na kterých Jan pracoval',
        ]);
    }

    public function down(): void
    {
        foreach (['sources', 'versions', 'alts'] as $property) {
            $this->migrator->update("photos.{$property}", function (array|object $values): array {
                $values = (array) $values;
                unset($values['projects']);

                return $values;
            });
        }
    }

    /**
     * @param  array<string, string>|null  $value
     */
    private function addPreset(string $property, ?array $value): void
    {
        // Stored JSON objects are decoded as stdClass.
        $this->migrator->update(
            "photos.{$property}",
            fn (array|object $values): array => [...(array) $values, 'projects' => $value],
        );
    }
};
