<?php

declare(strict_types=1);

/**
 * Every key of the English source (lang/en) must exist in de and cs — nothing may fall back silently.
 * Maps whose keys are themselves translated terms (term => description) are compared by size only.
 */
const TERM_MAPS = [
    '/^stack\.groups\.\d+\.items$/',
    '/^experience\.languages\.items$/',
];

/**
 * @param  array<array-key, mixed>  $array
 * @return array<string, int|string> dotted key => value or item count
 */
function flattenTranslations(array $array, string $prefix = ''): array
{
    $flat = [];

    foreach ($array as $key => $value) {
        $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;

        $isTermMap = array_filter(TERM_MAPS, static fn (string $pattern): bool => preg_match($pattern, $path) === 1) !== [];

        if (is_array($value) && $isTermMap) {
            $flat[$path] = count($value);
        } elseif (is_array($value)) {
            $flat += flattenTranslations($value, $path);
        } else {
            $flat[$path] = (string) $value;
        }
    }

    return $flat;
}

/**
 * @return array<string, int|string>
 */
function translationsFor(string $locale): array
{
    $all = [];

    foreach (glob(dirname(__DIR__, 2).'/lang/en/*.php') ?: [] as $file) {
        $group = basename($file, '.php');
        $path = dirname(__DIR__, 2)."/lang/{$locale}/{$group}.php";
        $all += flattenTranslations(is_file($path) ? require $path : [], $group);
    }

    return $all;
}

it('has every English key in the other languages', function (string $locale): void {
    $source = translationsFor('en');
    $target = translationsFor($locale);

    expect(array_keys(array_diff_key($source, $target)))->toBe([])
        ->and(array_keys(array_diff_key($target, $source)))->toBe([]);

    foreach ($source as $key => $value) {
        if (is_int($value)) {
            expect($target[$key])->toBe($value, "Item count differs for [{$key}] in {$locale}");
        }
    }
})->with(['de', 'cs']);

it('keeps placeholders in translations', function (string $locale): void {
    $source = translationsFor('en');
    $target = translationsFor($locale);

    foreach ($source as $key => $value) {
        preg_match_all('/:([a-z_]+)/', (string) $value, $expected);
        preg_match_all('/:([a-z_]+)/', (string) ($target[$key] ?? ''), $actual);

        expect(array_values(array_unique($actual[1])))->toEqualCanonicalizing(array_values(array_unique($expected[1])), "Placeholders differ for [{$key}] in {$locale}");
    }
})->with(['de', 'cs']);
