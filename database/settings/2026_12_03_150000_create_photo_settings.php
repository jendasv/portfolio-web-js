<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    private const array PRESETS = ['portrait', 'avatar', 'whiteboard', 'at-work', 'hobby-1', 'hobby-2', 'hobby-3'];

    public function up(): void
    {
        $empty = array_fill_keys(self::PRESETS, null);

        $this->migrator->add('photos.sources', $empty);
        $this->migrator->add('photos.versions', $empty);

        // Alt texts moved here from lang/{locale}/images.php.
        $this->migrator->add('photos.alts', [
            'portrait' => [
                'en' => 'Jan Svoboda, PHP developer in Klagenfurt',
                'de' => 'Jan Svoboda, PHP-Entwickler in Klagenfurt',
                'cs' => 'Jan Svoboda, PHP vývojář v Klagenfurtu',
            ],
            'avatar' => ['en' => 'Jan Svoboda', 'de' => 'Jan Svoboda', 'cs' => 'Jan Svoboda'],
            'whiteboard' => [
                'en' => 'Jan Svoboda explaining a system design at a whiteboard',
                'de' => 'Jan Svoboda erklärt einen Systementwurf am Whiteboard',
                'cs' => 'Jan Svoboda vysvětluje návrh systému u tabule',
            ],
            'at-work' => [
                'en' => 'Jan working at his desk',
                'de' => 'Jan bei der Arbeit an seinem Schreibtisch',
                'cs' => 'Jan při práci u svého stolu',
            ],
            'hobby-1' => ['en' => '[Describe photo 1]', 'de' => '[Foto 1 beschreiben]', 'cs' => '[Popište fotku 1]'],
            'hobby-2' => ['en' => '[Describe photo 2]', 'de' => '[Foto 2 beschreiben]', 'cs' => '[Popište fotku 2]'],
            'hobby-3' => ['en' => '[Describe photo 3]', 'de' => '[Foto 3 beschreiben]', 'cs' => '[Popište fotku 3]'],
        ]);
    }
};
