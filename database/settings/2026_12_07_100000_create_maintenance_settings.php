<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('maintenance.enabled', false);
        $this->migrator->add('maintenance.admin_preview', true);

        // Replaced by the maintenance settings above (was only an example flag).
        $this->migrator->deleteIfExists('general.maintenance_notice');
    }
};
