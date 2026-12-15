<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends ContentModel
{
    protected array $translatable = ['name', 'tagline', 'summary', 'description', 'expertise', 'seo_title', 'seo_description'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function capabilities(): HasMany
    {
        return $this->hasMany(Capability::class);
    }

    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }

    public function code(): string
    {
        return str_pad((string) $this->number, 2, '0', STR_PAD_LEFT);
    }
}
