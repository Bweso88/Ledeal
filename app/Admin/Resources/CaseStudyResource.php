<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\CaseStudy;
use App\Models\Division;
use App\Models\Sector;
use App\Models\Technology;

class CaseStudyResource extends Resource
{
    public static string $model = CaseStudy::class;

    public static string $label = 'Études de cas';

    public static string $singular = 'étude de cas';

    public static string $icon = 'work';

    public static array $columns = ['title', 'kind', 'sector_id', 'is_featured', 'is_published'];

    public static array $searchable = ['title'];

    public function fields(): array
    {
        return [
            Field::select('kind', ['concept' => 'Scénario illustratif (affiché comme tel)', 'project' => 'Projet client réel (avec accord du client)'])->label('Type')->required()
                ->help('N’utilisez « Projet client » que pour une réalisation réelle dont le client a autorisé la publication.'),
            Field::text('title')->label('Titre')->translatable()->required(),
            Field::text('slug')->required(),
            Field::text('client')->label('Client / contexte')->translatable()->required(),
            Field::belongsTo('sector_id', Sector::class)->label('Secteur'),
            Field::belongsTo('division_id', Division::class)->label('Division'),
            Field::text('url')->label('Lien vers le projet')->rules(['url:https,http'])->help('Optionnel : adresse publique du site ou de l’application.'),
            Field::select('visual', ['scolia' => 'Projet Scolia', 'yosefa' => 'Projet Yosefa', 'kai' => 'Projet KA-I CONGO', 'taxi' => 'Projet Taxi Manager', 'geria' => 'Projet GERIA', 'architecture' => 'Architecture', 'pipeline' => 'Pipeline de données', 'cloud' => 'Cloud', 'security' => 'Sécurité', 'agents' => 'Agents', 'rag' => 'RAG', 'knowledge' => 'Base de connaissances', 'document' => 'Traitement documentaire'])->label('Visuel'),
            Field::image('cover_image')->label('Image principale')->help('Visuel publicitaire ou capture, idéalement 1600 × 1000 px (JPG, PNG ou WebP, 8 Mo max). Remplace le visuel dessiné.'),
            Field::gallery('gallery')->label('Captures de l’application')->help('Ajoutez plusieurs captures à la fois. Les captures en hauteur sont affichées comme des écrans de téléphone.'),
            Field::textarea('summary')->label('Résumé')->translatable()->required(),
            Field::textarea('challenge')->label('Défi')->translatable()->required(),
            Field::textarea('solution')->label('Solution')->translatable()->required(),
            Field::textarea('outcome')->label('Valeur et indicateurs')->translatable()->required(),
            Field::lines('metrics')->label('Points clés (un par ligne)')->translatable(),
            Field::belongsToMany('technologies', Technology::class)->label('Technologies'),
            Field::number('year')->label('Année'),
            Field::text('seo_title')->label('Titre SEO')->translatable(),
            Field::textarea('seo_description')->label('Description SEO')->translatable(),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_featured')->label('Mise en avant (accueil)'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
