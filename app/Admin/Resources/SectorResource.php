<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Sector;

class SectorResource extends Resource
{
    public static string $model = Sector::class;

    public static string $label = 'Secteurs';

    public static string $singular = 'secteur';

    public static string $icon = 'domain';

    public static array $columns = ['name', 'slug', 'is_published'];

    public function fields(): array
    {
        return [
            Field::text('name')->label('Nom')->translatable()->required(),
            Field::text('slug')->required(),
            Field::text('icon')->label('Icône')->required(),
            Field::textarea('summary')->label('Résumé')->translatable()->required(),
            Field::lines('challenges')->label('Enjeux (un par ligne)')->translatable(),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
