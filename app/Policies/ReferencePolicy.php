<?php

declare(strict_types=1);

namespace App\Policies;

class ReferencePolicy extends ResourcePolicy
{
    protected function resource(): string
    {
        return 'reference';
    }
}
