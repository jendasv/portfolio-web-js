<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\SyncPermissions;
use Illuminate\Database\Seeder;

/**
 * Syncs permissions and the super admin role (idempotent). No users are seeded:
 * create admins with `php artisan app:create-admin`.
 */
class AccessSeeder extends Seeder
{
    public function run(SyncPermissions $syncPermissions): void
    {
        $syncPermissions->handle();
    }
}
