<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technology extends ContentModel
{
    public const CATEGORIES = [
        'ai' => 'AI & LLM',
        'backend' => 'Backend',
        'frontend' => 'Frontend',
        'mobile' => 'Mobile',
        'data' => 'Data',
        'cloud' => 'Cloud & DevOps',
        'security' => 'Security',
        'automation' => 'Automation',
        'design' => 'Design',
    ];

    protected array $translatable = ['description'];

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function capabilities(): BelongsToMany
    {
        return $this->belongsToMany(Capability::class);
    }

    public function caseStudies(): BelongsToMany
    {
        return $this->belongsToMany(CaseStudy::class);
    }
}
