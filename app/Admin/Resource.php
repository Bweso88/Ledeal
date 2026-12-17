<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * An entity editable in the administration. Subclasses declare the model and its fields;
 * the generic ResourceController does the rest (list, search, create, edit, delete).
 */
abstract class Resource
{
    /** @var class-string<Model> */
    public static string $model;

    public static string $label;

    public static string $singular;

    public static string $icon = 'article';

    /** Attributes shown as columns in the list (the first one links to the edit form). */
    public static array $columns = ['name'];

    /** Attributes searched by the list's search box. */
    public static array $searchable = ['name'];

    public static bool $creatable = true;

    /** @return Field[] */
    abstract public function fields(): array;

    public function query(): Builder
    {
        $query = static::$model::query();
        $model = new static::$model;

        return $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'sort_order')
            ? $query->orderBy('sort_order')->orderBy('id')
            : $query->latest('id');
    }

    public function newModel(): Model
    {
        return new static::$model;
    }

    public function rules(?Model $model = null): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $rules += $field->validationRules();
        }

        if (isset($rules['slug'])) {
            $rules['slug'] = ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique($this->newModel()->getTable(), 'slug')->ignore($model?->getKey())];
        }

        return $rules;
    }

    /** Fills the model from validated input, saves it, then syncs many-to-many relations. */
    public function save(Model $model, array $input): Model
    {
        $relations = [];

        foreach ($this->fields() as $field) {
            if ($field->isUpload()) {
                $field->applyUpload($model, $input);

                continue;
            }
            if ($field->isRelation()) {
                $relations[$field->name] = $input[$field->name] ?? [];

                continue;
            }
            $model->setAttribute($field->name, $field->valueFromInput($input));
        }

        $model->save();

        foreach ($relations as $relation => $ids) {
            $model->{$relation}()->sync($ids);
        }

        return $model;
    }

    /** Value displayed in a list cell. */
    public function display(Model $model, string $column): string
    {
        $value = $model->getAttribute($column);

        if (str_ends_with($column, '_id') && $relation = $model->{str($column)->beforeLast('_id')->camel()}) {
            $value = $relation->name ?? $relation->title ?? $relation->getKey();
        }

        return match (true) {
            is_bool($value) => $value ? '✓' : '—',
            $value instanceof \DateTimeInterface => $value->format('d/m/Y H:i'),
            is_array($value) => implode(', ', $value),
            default => (string) str((string) $value)->limit(80),
        };
    }

    public static function slug(): string
    {
        return array_search(static::class, config('admin.resources'), true);
    }
}
