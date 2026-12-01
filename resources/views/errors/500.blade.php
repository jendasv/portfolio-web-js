{{-- Standalone: no database, no settings, no Vite, no translations — must render even when the app is broken. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>500 · Something broke · Jan Svoboda</title>
    <link rel="stylesheet" href="/css/error.css">
</head>
<body>
    <header class="e-header"><a class="e-logo" href="/">jan<span>.</span>svoboda</a></header>
    <main class="e-main">
        <div class="e-text">
            <p class="e-status">HTTP 500 · Internal Server Error</p>
            <h1>Something broke on my side.</h1>
            <p class="e-lead">An unexpected error stopped this page from loading. It has been logged — please try again in a moment.</p>
            <div class="e-actions">
                <a class="e-btn e-btn--primary" href="/">Back to home</a>
                <a class="e-btn" href="">Try again</a>
            </div>
            <p class="e-help">Still not working? <a href="/de/contact">Contact me</a>.</p>
        </div>
        <div class="e-code" aria-hidden="true">
            <div class="e-bar"><span></span><span></span><span></span><em>storage/logs/laravel.log</em></div>
            <div class="e-number">500</div>
            <pre><b>throw new</b> <i>ServerErrorException</i>(
    <s>'Unexpected error, already logged.'</s>
);</pre>
        </div>
    </main>
    <footer class="e-footer"><span>© Ing. Jan Svoboda</span><span><a href="/de/impressum">Impressum</a> <a href="/de/datenschutz">Datenschutz</a></span></footer>
</body>
</html>
