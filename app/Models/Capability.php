<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A detailed offer on the "AI & Innovation" or "Engineering & Technology" landing pages:
 * business problem → solution → technology → business value → implementation approach.
 */
class Capability extends ContentModel
{
    public const PAGES = ['ai' => 'AI & Innovation', 'engineering' => 'Engineering & Technology'];

    protected array $translatable = ['title', 'summary', 'problem', 'solution', 'technology', 'value', 'approach'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    public function scopeForPage(Builder $query, string $page): Builder
    {
        return $query->where('page', $page);
    }
}
