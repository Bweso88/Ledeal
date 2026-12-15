<?php

use App\Admin\Resources;

/*
 * Entities managed in the administration (/admin/{slug}).
 * To add one: create a Resource class in app/Admin/Resources and register it here.
 */
return [
    'resources' => [
        'divisions' => Resources\DivisionResource::class,
        'services' => Resources\ServiceResource::class,
        'capabilities' => Resources\CapabilityResource::class,
        'ai-solutions' => Resources\AiSolutionResource::class,
        'technologies' => Resources\TechnologyResource::class,
        'sectors' => Resources\SectorResource::class,
        'case-studies' => Resources\CaseStudyResource::class,
        'articles' => Resources\ArticleResource::class,
        'contact-requests' => Resources\ContactRequestResource::class,
    ],
];
