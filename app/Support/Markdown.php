<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Markdown from the admin rendered without raw HTML and unsafe links.
 */
final class Markdown
{
    private const array OPTIONS = [
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
    ];

    public static function block(?string $markdown): HtmlString
    {
        return new HtmlString(Str::markdown((string) $markdown, self::OPTIONS));
    }

    public static function inline(?string $markdown): HtmlString
    {
        return new HtmlString(Str::inlineMarkdown((string) $markdown, self::OPTIONS));
    }
}
