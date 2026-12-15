<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Sector extends ContentModel
{
    protected array $translatable = ['name', 'summary', 'challenges'];

    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }
}
