<?php

declare(strict_types=1);

/*
| Switchable maintenance mode (admin → System → Maintenance).
| Only routes with the `maintenance` middleware are affected — put the public routes in that group,
| the admin panel, Livewire, Horizon and /up are never blocked.
| For deploys use `php artisan down` instead (works without the database).
*/
return [
    // Blade view of the "unavailable" page. Gets no data; it must not depend on route parameters.
    'view' => 'errors.503',

    // Seconds for the Retry-After header (search engines treat 503 + Retry-After as temporary).
    'retry_after' => 3600,

    // Paths (Request::is patterns) that stay reachable, e.g. legal pages: ['*/imprint', 'privacy'].
    'except' => [],
];
