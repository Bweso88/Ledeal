<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Division;
use App\Models\Service;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Builder;

class ServiceResource extends Resource
{
    public static string $model = Service::class;

    public static string $label = 'Services';

    public static string $singular = 'service';

    public static string $icon = 'design_services';

    public static array $columns = ['name', 'division_id', 'is_featured', 'is_published'];

    public function query(): Builder
    {
        return Service::query()->with('division')->orderBy('division_id')->orderBy('sort_order');
    }

    public function fields(): array
    {
        return [
            Field::text('name')->label('Nom')->translatable()->required(),
            Field::text('slug')->required(),
            Field::belongsTo('division_id', Division::class)->label('Division')->required(),
            Field::text('icon')->label('Icône')->help('Nom d’une icône Material Symbols.'),
            Field::textarea('summary')->label('Résumé')->translatable()->required(),
            Field::belongsToMany('technologies', Technology::class)->label('Technologies'),
            Field::number('sort_order')->label('Ordre'),
            Field::boolean('is_featured')->label('Mis en avant'),
            Field::boolean('is_published')->label('Publié'),
        ];
    }
}
