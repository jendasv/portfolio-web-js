<?php

declare(strict_types=1);

namespace App\Filament\Pages\Website;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Website settings pages share the starter's "settings.manage" permission.
 */
trait ManagesSettings
{
    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->can('settings.manage');
    }
}
