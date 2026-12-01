@props(['file' => 'Developer.php'])

{{-- Decorative code sample, hidden from assistive technology. --}}
<div {{ $attributes->class(['code-window']) }} aria-hidden="true">
    <div class="code-window__bar">
        <span class="code-window__light"></span>
        <span class="code-window__light"></span>
        <span class="code-window__light"></span>
        <span class="code-window__file">{{ $file }}</span>
    </div>
    <pre class="code-window__code"><span class="code-window__keyword">final readonly class</span> <span class="code-window__plain">Developer</span>
{
    <span class="code-window__keyword">public function</span> <span class="code-window__accent">__construct</span>(
        <span class="code-window__keyword">public string</span> $name  = <span class="code-window__string">'Jan Svoboda'</span>,
        <span class="code-window__keyword">public string</span> $base  = <span class="code-window__string">'Klagenfurt, AT'</span>,
        <span class="code-window__keyword">public array</span>  $stack = [
            <span class="code-window__string">'PHP'</span>, <span class="code-window__string">'Laravel'</span>, <span class="code-window__string">'Symfony'</span>,
            <span class="code-window__string">'Nette'</span>, <span class="code-window__string">'Vue.js'</span>, <span class="code-window__string">'PostgreSQL'</span>,
        ],
        <span class="code-window__keyword">public bool</span>   $available = <span class="code-window__accent">{{ $slot->isEmpty() ? 'true' : $slot }}</span>,
    ) {}
}</pre>
</div>
