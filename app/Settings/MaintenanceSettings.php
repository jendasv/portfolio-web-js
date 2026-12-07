<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Switchable maintenance mode for the public routes (admin → System → Maintenance).
 * See App\Http\Middleware\ShowMaintenancePage and config/maintenance.php.
 */
class MaintenanceSettings extends Settings
{
    /** Public routes answer 503; the admin panel keeps working. */
    public bool $enabled;

    /** While enabled, users who can access the admin panel still see the website. */
    public bool $admin_preview;

    public static function group(): string
    {
        return 'maintenance';
    }
}
