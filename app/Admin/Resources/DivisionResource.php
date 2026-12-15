<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Division;

class DivisionResource extends Resource
{
    public static string $model = Division::class;

    public static string $label = 'Divisions';

    public static string $singular = 'division';

    public static string $icon = 'hub';

    public static array $columns = ['name', 'number', 'slug', 'is_published'];

    public function fields(): array
    {
        return [
            Field::text('name')->label('Nom')->translatable()->required(),
            Field::text('slug')->required()->help('Utilisé dans l’URL : /fr/services/{slug}'),
            Field::number('number')->label('Numéro')->required(),
            Field::text('icon')->label('Icône')->required()->help('Nom d’une icône Material Symbols (ex. neurology, cloud).'),
            Field::select('accent', ['sky' => 'Bleu ciel', 'vermilion' => 'Vermillon', 'amber' => 'Ambre', 'emerald' => 'Émeraude', 'indigo' => 'Indigo'])->label('Couleur d’accent')->required(),
            Field::text('tagline')->label('Accroche')->translatable()->required(),
            Field::textarea('summary')->label('Résumé')->translatable()->required(),
            Field::textarea('description')->label('Description')->translatable(),
            Field::lines('expertise')->label('Expertises (une par ligne)')->translatable(),
            Field::text('seo_title')->label('Titre SEO')->translatable(),
            Field::textarea('seo_description')->label('Description SEO')->translatable(),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
