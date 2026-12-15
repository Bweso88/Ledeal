<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Technology;

class TechnologyResource extends Resource
{
    public static string $model = Technology::class;

    public static string $label = 'Technologies';

    public static string $singular = 'technologie';

    public static string $icon = 'memory';

    public static array $columns = ['name', 'category', 'slug', 'is_published'];

    public function fields(): array
    {
        return [
            Field::text('name')->label('Nom')->required(),
            Field::text('slug')->required(),
            Field::select('category', Technology::CATEGORIES)->label('Catégorie')->required(),
            Field::textarea('description')->label('Description')->translatable(),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
