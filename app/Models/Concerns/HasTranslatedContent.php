<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Spatie\Translatable\HasTranslations;

/**
 * spatie/laravel-translatable with two additions:
 *  - empty translations (null, '', []) are dropped on write, so the fallback locale (en) is used;
 *  - attributesToArray() returns the full {locale: value} map, which is what the Filament forms
 *    (one tab per locale, fields "title.en" …) expect when they are filled.
 */
trait HasTranslatedContent
{
    use HasTranslations {
        HasTranslations::setAttribute as traitSetAttribute;
    }

    /**
     * @param  string  $key
     * @param  mixed  $value
     */
    public function setAttribute($key, $value): mixed
    {
        if ($this->isTranslatableAttribute($key) && is_array($value) && ! array_is_list($value)) {
            $value = array_filter($value, static fn (mixed $translation): bool => ! in_array($translation, [null, '', []], true));

            // Replace, don't merge: a translation removed in the admin must disappear.
            $this->attributes[$key] = $this->asJson([]);

            return $this->setTranslations($key, $value);
        }

        return $this->traitSetAttribute($key, $value);
    }

    /**
     * @return array<string, mixed>
     */
    public function attributesToArray(): array
    {
        $attributes = parent::attributesToArray();

        foreach ($this->getTranslatableAttributes() as $key) {
            if (array_key_exists($key, $attributes)) {
                $attributes[$key] = $this->getTranslations($key);
            }
        }

        return $attributes;
    }
}
