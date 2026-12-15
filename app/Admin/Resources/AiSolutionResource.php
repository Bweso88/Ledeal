<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\AiSolution;

class AiSolutionResource extends Resource
{
    public static string $model = AiSolution::class;

    public static string $label = 'Solutions IA';

    public static string $singular = 'solution IA';

    public static string $icon = 'smart_toy';

    public static array $columns = ['title', 'mockup', 'is_published'];

    public static array $searchable = ['title'];

    public function fields(): array
    {
        return [
            Field::text('title')->label('Titre')->translatable()->required(),
            Field::text('slug')->required(),
            Field::text('icon')->label('Icône')->required(),
            Field::select('mockup', AiSolution::MOCKUPS)->label('Maquette d’interface')->required(),
            Field::textarea('problem')->label('Problème métier')->translatable()->required(),
            Field::lines('steps')->label('Fonctionnement (une étape par ligne)')->translatable()->required(),
            Field::textarea('outcome')->label('Résultat attendu')->translatable()->required(),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
