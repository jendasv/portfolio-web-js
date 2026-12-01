<?php

declare(strict_types=1);

it('redirects the root to a language', function (): void {
    $this->get('/')->assertRedirect();
});

it('responds on the health endpoint', function (): void {
    $this->get('/up')->assertOk();
});
