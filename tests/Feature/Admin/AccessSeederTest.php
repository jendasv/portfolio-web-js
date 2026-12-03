<?php

declare(strict_types=1);

use App\Models\User;
use App\Support\PermissionRegistry;
use Database\Seeders\AccessSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('syncs permissions and the super admin role', function (): void {
    $this->seed(AccessSeeder::class);

    expect(Permission::query()->count())->toBe(count(PermissionRegistry::all()))
        ->and(Role::findByName((string) config('security.super_admin.role')))->not->toBeNull();
});

it('does not create any user', function (): void {
    $this->seed(AccessSeeder::class);
    $this->seed(AccessSeeder::class);

    expect(User::query()->count())->toBe(0);
});
