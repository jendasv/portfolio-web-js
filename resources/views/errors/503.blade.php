{{-- Standalone: no database, no settings, no Vite — used by the maintenance toggle and by `php artisan down`. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ config('app.name') }} · Maintenance</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
               font: 17px/1.6 system-ui, -apple-system, "Segoe UI", sans-serif; background: #f8fafc; color: #0f172a; }
        main { max-width: 560px; }
        p.status { margin: 0; font: 14px ui-monospace, monospace; color: #b45309; }
        h1 { margin: 8px 0 12px; font-size: 2rem; line-height: 1.2; }
        p { margin: 0; color: #334155; }
        @media (prefers-color-scheme: dark) {
            body { background: #0f172a; color: #f1f5f9; }
            p { color: #cbd5e1; }
            p.status { color: #fbbf24; }
        }
    </style>
</head>
<body>
    <main>
        <p class="status">HTTP 503 · Service Unavailable</p>
        <h1>We'll be back soon.</h1>
        <p>{{ config('app.name') }} is being updated. Please check back in a little while.</p>
    </main>
</body>
</html>
