<?php

namespace App\Models\Concerns;

/**
 * Stores translatable attributes as JSON ({"fr": "...", "en": "..."}).
 *
 * Reading `$model->name` returns the value for the current locale, falling back
 * to the fallback locale, then to the first filled value. Values can be strings
 * or lists (e.g. an expertise list per language).
 *
 * Models using this trait declare: protected array $translatable = ['name', ...];
 */
trait HasTranslations
{
    public function isTranslatableAttribute(string $key): bool
    {
        return in_array($key, $this->translatable ?? [], true);
    }

    public function getTranslatableAttributes(): array
    {
        return $this->translatable ?? [];
    }

    public function getAttributeValue($key)
    {
        if (! $this->isTranslatableAttribute($key)) {
            return parent::getAttributeValue($key);
        }

        return $this->translate($key);
    }

    public function translate(string $key, ?string $locale = null): mixed
    {
        $values = $this->getTranslations($key);
        $locale ??= app()->getLocale();

        foreach ([$locale, config('app.fallback_locale'), config('agency.default_locale')] as $candidate) {
            if (isset($values[$candidate]) && $values[$candidate] !== '' && $values[$candidate] !== []) {
                return $values[$candidate];
            }
        }

        foreach ($values as $value) {
            if ($value !== '' && $value !== null && $value !== []) {
                return $value;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    public function getTranslations(string $key): array
    {
        $raw = $this->attributes[$key] ?? null;

        if (is_array($raw)) {
            return $raw;
        }

        $decoded = $raw ? json_decode($raw, true) : [];

        return is_array($decoded) ? $decoded : [];
    }

    public function setAttribute($key, $value)
    {
        if (! $this->isTranslatableAttribute($key)) {
            return parent::setAttribute($key, $value);
        }

        if (! is_array($value) || array_is_list($value)) {
            // A plain value (or a plain list) is stored for the current locale.
            $value = array_merge($this->getTranslations($key), [app()->getLocale() => $value]);
        }

        $this->attributes[$key] = json_encode($value, JSON_UNESCAPED_UNICODE);

        return $this;
    }

    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();

        foreach ($this->getTranslatableAttributes() as $key) {
            if (array_key_exists($key, $attributes)) {
                $attributes[$key] = $this->translate($key);
            }
        }

        return $attributes;
    }
}
