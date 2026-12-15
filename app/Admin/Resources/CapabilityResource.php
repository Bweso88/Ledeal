<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Capability;
use App\Models\Division;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Builder;

class CapabilityResource extends Resource
{
    public static string $model = Capability::class;

    public static string $label = 'Offres détaillées';

    public static string $singular = 'offre détaillée';

    public static string $icon = 'layers';

    public static array $columns = ['title', 'page', 'division_id', 'is_published'];

    public static array $searchable = ['title'];

    public function query(): Builder
    {
        return Capability::query()->with('division')->orderBy('page')->orderBy('sort_order');
    }

    public function fields(): array
    {
        return [
            Field::select('page', ['ai' => 'Page IA & Innovation', 'engineering' => 'Page Ingénierie & Technologie'])->label('Page')->required(),
            Field::text('title')->label('Titre')->translatable()->required(),
            Field::text('slug')->required()->help('Ancre dans la page (#slug).'),
            Field::belongsTo('division_id', Division::class)->label('Division'),
            Field::text('icon')->label('Icône')->required(),
            Field::select('visual', ['' => '—', 'agents' => 'Agents', 'rag' => 'RAG', 'pipeline' => 'Pipeline de données', 'cloud' => 'Cloud', 'architecture' => 'Architecture', 'security' => 'Sécurité'])->label('Visuel associé'),
            Field::textarea('summary')->label('Résumé')->translatable()->required(),
            Field::textarea('problem')->label('Problème métier')->translatable()->required(),
            Field::textarea('solution')->label('Solution proposée')->translatable()->required(),
            Field::textarea('technology')->label('Technologies mobilisées')->translatable()->required(),
            Field::textarea('value')->label('Valeur métier attendue')->translatable()->required(),
            Field::textarea('approach')->label('Démarche de mise en œuvre')->translatable()->required(),
            Field::belongsToMany('technologies', Technology::class)->label('Technologies (étiquettes)'),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
