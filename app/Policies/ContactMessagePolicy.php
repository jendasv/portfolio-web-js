<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

/**
 * Messages come only from the website form: no create, "update" = mark as read/unread.
 */
class ContactMessagePolicy extends ResourcePolicy
{
    public function create(User $user): bool
    {
        return false;
    }

    public function reorder(User $user): bool
    {
        return false;
    }

    protected function resource(): string
    {
        return 'contact_message';
    }
}
