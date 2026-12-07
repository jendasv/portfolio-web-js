{{-- Standalone page for `php artisan down` (deploys, migrations): no database, no settings, no Vite, no translations.
     The switchable maintenance mode from the admin uses pages/maintenance.blade.php instead. --}}
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>503 · Wartung · Jan Svoboda</title>
    <link rel="stylesheet" href="/css/error.css">
</head>
<body>
    <header class="e-header"><span class="e-logo">jan<span>.</span>svoboda</span></header>
    <main class="e-main">
        <div class="e-text">
            <p class="e-status">HTTP 503 · Service Unavailable</p>
            <h1>Gleich wieder da.</h1>
            <p class="e-lead">Die Website wird gerade aktualisiert. Bitte versuchen Sie es in wenigen Minuten erneut.</p>
            <p class="e-help" lang="en">Back in a few minutes — the website is being updated.</p>
            <div class="e-actions">
                <a class="e-btn e-btn--primary" href="">Erneut versuchen</a>
            </div>
        </div>
        <div class="e-code" aria-hidden="true">
            <div class="e-bar"><span></span><span></span><span></span><em>terminal</em></div>
            <div class="e-number">503</div>
            <pre><b>$</b> php artisan up</pre>
        </div>
    </main>
    <footer class="e-footer"><span>© Ing. Jan Svoboda</span></footer>
</body>
</html>
