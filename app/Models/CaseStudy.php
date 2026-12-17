<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * kind = "project": a real, client-approved delivery.
 * kind = "concept": an illustrative scenario, always labelled as such on the site.
 */
class CaseStudy extends ContentModel
{
    public const KINDS = ['project' => 'Client project', 'concept' => 'Illustrative concept'];

    protected array $translatable = ['client', 'title', 'summary', 'challenge', 'solution', 'outcome', 'metrics', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return parent::casts() + ['gallery' => 'array'];
    }

    /**
     * Screenshots: [['src' => 'images/…', 'alt' => ['fr' => …, 'en' => …], 'device' => 'mobile'|'desktop'], …].
     *
     * @return array<int, array{src: string, alt: string, device: string}>
     */
    public function screenshots(): array
    {
        $locale = app()->getLocale();

        return collect($this->gallery ?? [])->map(fn (array $shot) => [
            'src' => $shot['src'],
            'device' => $shot['device'] ?? 'desktop',
            'alt' => is_array($shot['alt'] ?? null)
                ? ($shot['alt'][$locale] ?? reset($shot['alt']) ?: $this->title)
                : ($shot['alt'] ?? $this->title),
        ])->all();
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    public function isConcept(): bool
    {
        return $this->kind === 'concept';
    }
}
