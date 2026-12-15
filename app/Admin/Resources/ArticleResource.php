<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    public static string $model = Article::class;

    public static string $label = 'Articles & insights';

    public static string $singular = 'article';

    public static string $icon = 'newspaper';

    public static array $columns = ['title', 'category', 'published_at', 'is_published'];

    public static array $searchable = ['title'];

    public function query(): Builder
    {
        return Article::query()->orderByDesc('published_at');
    }

    public function fields(): array
    {
        return [
            Field::text('title')->label('Titre')->translatable()->required(),
            Field::text('slug')->required(),
            Field::select('category', Article::CATEGORIES)->label('Catégorie')->required(),
            Field::text('author')->label('Auteur'),
            Field::datetime('published_at')->label('Date de publication')->help('Une date future programme la publication.'),
            Field::number('reading_time')->label('Temps de lecture (min)')->required(),
            Field::textarea('excerpt')->label('Chapô')->translatable()->required(),
            Field::markdown('body')->label('Contenu (Markdown)')->translatable()->required(),
            Field::text('seo_title')->label('Titre SEO')->translatable(),
            Field::textarea('seo_description')->label('Description SEO')->translatable(),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
