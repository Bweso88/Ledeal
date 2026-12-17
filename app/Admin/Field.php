<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Declarative description of an editable attribute in the administration.
 * Drives the form rendering, the validation rules and the persistence of the value.
 */
class Field
{
    public string $label;

    public bool $translatable = false;

    public bool $required = false;

    public array $rules = [];

    public array $options = [];

    public ?string $help = null;

    public ?string $relatedModel = null;

    public string $relatedLabel = 'name';

    public bool $wide = false;

    public function __construct(public string $name, public string $type = 'text')
    {
        $this->label = Str::headline($name);
    }

    public static function make(string $name, string $type = 'text'): static
    {
        return new static($name, $type);
    }

    public static function text(string $name): static
    {
        return static::make($name, 'text');
    }

    public static function textarea(string $name): static
    {
        return static::make($name, 'textarea')->wide();
    }

    public static function markdown(string $name): static
    {
        return static::make($name, 'markdown')->wide();
    }

    /** A list of short strings, one per line. */
    public static function lines(string $name): static
    {
        return static::make($name, 'lines')->wide();
    }

    public static function boolean(string $name): static
    {
        return static::make($name, 'boolean');
    }

    public static function number(string $name): static
    {
        return static::make($name, 'number');
    }

    public static function datetime(string $name): static
    {
        return static::make($name, 'datetime');
    }

    public static function email(string $name): static
    {
        return static::make($name, 'email');
    }

    public static function select(string $name, array $options): static
    {
        return tap(static::make($name, 'select'), fn ($f) => $f->options = $options);
    }

    /** Single image uploaded to public/images/uploads; the column stores the public path. */
    public static function image(string $name): static
    {
        return (new static($name, 'image'))->wide();
    }

    /** Several screenshots; the JSON column stores [['src', 'alt' => [fr, en], 'device'], …]. */
    public static function gallery(string $name): static
    {
        return (new static($name, 'gallery'))->wide();
    }

    public static function belongsTo(string $name, string $model, string $labelAttribute = 'name'): static
    {
        return tap(static::make($name, 'belongsTo'), function ($f) use ($model, $labelAttribute) {
            $f->relatedModel = $model;
            $f->relatedLabel = $labelAttribute;
        });
    }

    public static function belongsToMany(string $relation, string $model, string $labelAttribute = 'name'): static
    {
        return tap(static::make($relation, 'belongsToMany'), function ($f) use ($model, $labelAttribute) {
            $f->relatedModel = $model;
            $f->relatedLabel = $labelAttribute;
        })->wide();
    }

    public function label(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function translatable(bool $value = true): static
    {
        $this->translatable = $value;

        return $this;
    }

    public function required(bool $value = true): static
    {
        $this->required = $value;

        return $this;
    }

    public function rules(array $rules): static
    {
        $this->rules = $rules;

        return $this;
    }

    public function help(string $help): static
    {
        $this->help = $help;

        return $this;
    }

    public function wide(bool $value = true): static
    {
        $this->wide = $value;

        return $this;
    }

    public function isUpload(): bool
    {
        return in_array($this->type, ['image', 'gallery'], true);
    }

    public function isRelation(): bool
    {
        return $this->type === 'belongsToMany';
    }

    /** Options for select / relation fields: [value => label]. */
    public function choices(): array
    {
        if (! $this->relatedModel) {
            return $this->options;
        }

        $model = new $this->relatedModel;
        $query = $this->relatedModel::query();

        if ($model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'sort_order')) {
            $query->orderBy('sort_order');
        }

        return $query->get()->mapWithKeys(fn (Model $m) => [$m->getKey() => $m->{$this->relatedLabel}])->all();
    }

    /** Validation rules, keyed by input name. */
    public function validationRules(): array
    {
        $base = $this->required ? ['required'] : ['nullable'];

        $typeRules = match ($this->type) {
            'boolean' => ['boolean'],
            'number' => ['integer', 'min:0', 'max:1000000'],
            'datetime' => ['date'],
            'email' => ['email', 'max:190'],
            'select' => [Rule::in(array_map('strval', array_keys($this->options)))],
            'belongsTo' => [Rule::exists((new $this->relatedModel)->getTable(), 'id')],
            'belongsToMany' => ['array'],
            'text' => ['string', 'max:255'],
            default => ['string', 'max:20000'],
        };

        if ($this->type === 'boolean') {
            return [$this->name => ['nullable', 'boolean']];
        }

        $imageRules = ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];

        if ($this->type === 'image') {
            return [$this->name => array_merge(['nullable'], $imageRules), $this->name.'_remove' => ['nullable', 'boolean']];
        }

        if ($this->type === 'gallery') {
            return [
                $this->name.'_upload' => ['nullable', 'array', 'max:12'],
                $this->name.'_upload.*' => $imageRules,
                $this->name.'_remove' => ['nullable', 'array'],
                $this->name.'_remove.*' => ['string'],
            ];
        }

        if ($this->type === 'belongsToMany') {
            return [
                $this->name => ['nullable', 'array'],
                $this->name.'.*' => [Rule::exists((new $this->relatedModel)->getTable(), 'id')],
            ];
        }

        if (! $this->translatable) {
            return [$this->name => array_merge($base, $typeRules, $this->rules)];
        }

        // Translatable: one input per locale; required fields must be filled in every language.
        $rules = [$this->name => ['nullable', 'array']];
        foreach (array_keys(config('agency.locales')) as $locale) {
            $rules["{$this->name}.{$locale}"] = array_merge($base, $this->type === 'text' ? ['string', 'max:255'] : ['string', 'max:20000'], $this->rules);
        }

        return $rules;
    }

    /** Converts the validated input into the value stored on the model. */
    public function valueFromInput(array $input): mixed
    {
        $value = $input[$this->name] ?? null;

        return match (true) {
            $this->type === 'boolean' => (bool) $value,
            $this->translatable => collect(config('agency.locales'))->keys()->mapWithKeys(function ($locale) use ($value) {
                $text = $value[$locale] ?? null;

                return [$locale => $this->type === 'lines' ? $this->splitLines($text) : (string) $text];
            })->all(),
            $this->type === 'lines' => $this->splitLines($value),
            $this->type === 'number' => (int) $value,
            default => $value === '' ? null : $value,
        };
    }

    /** Current value of the field, formatted for the form. */
    public function formValue(?Model $model, ?string $locale = null): mixed
    {
        if (! $model) {
            return $this->type === 'boolean' ? true : null;
        }

        if ($this->type === 'belongsToMany') {
            return $model->{$this->name}()->pluck((new $this->relatedModel)->getQualifiedKeyName())->all();
        }

        $value = $this->translatable ? ($model->getTranslations($this->name)[$locale] ?? null) : $model->getAttribute($this->name);

        return match ($this->type) {
            'lines' => is_array($value) ? implode("\n", $value) : $value,
            'datetime' => $value ? Carbon::parse($value)->format('Y-m-d\TH:i') : null,
            default => $value,
        };
    }

    /** Stores new uploads on the model and drops the images marked for removal. */
    public function applyUpload(Model $model, array $input): void
    {
        if ($this->type === 'image') {
            $current = $model->getAttribute($this->name);
            if (($input[$this->name] ?? null) instanceof UploadedFile) {
                $this->deleteUpload($current);
                $model->setAttribute($this->name, $this->storeUpload($input[$this->name]));
            } elseif (! empty($input[$this->name.'_remove'])) {
                $this->deleteUpload($current);
                $model->setAttribute($this->name, null);
            }

            return;
        }

        $remove = $input[$this->name.'_remove'] ?? [];
        $shots = collect($model->getAttribute($this->name) ?? [])
            ->reject(function (array $shot) use ($remove) {
                $drop = in_array($shot['src'], $remove, true);
                if ($drop) {
                    $this->deleteUpload($shot['src']);
                }

                return $drop;
            })->values();

        $alt = method_exists($model, 'getTranslations') ? $model->getTranslations('title') : [];
        foreach ($input[$this->name.'_upload'] ?? [] as $file) {
            [$width, $height] = getimagesize($file->getRealPath()) ?: [1, 1];
            $shots->push(['src' => $this->storeUpload($file), 'device' => $height > $width ? 'mobile' : 'desktop', 'alt' => $alt]);
        }

        $model->setAttribute($this->name, $shots->isEmpty() ? null : $shots->all());
    }

    private function storeUpload(UploadedFile $file): string
    {
        $name = Str::lower(Str::random(24)).'.'.$file->guessExtension();
        $file->move(public_path('images/uploads'), $name);

        return 'images/uploads/'.$name;
    }

    /** Only files uploaded through the admin are deleted, never the images shipped with the site. */
    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/uploads/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    private function splitLines(?string $text): array
    {
        return collect(preg_split('/\R/', (string) $text))->map(fn ($l) => trim($l))->filter()->values()->all();
    }
}
