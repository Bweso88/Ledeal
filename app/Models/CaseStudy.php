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
