<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends ContentModel
{
    protected array $translatable = ['name', 'summary'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }
}
