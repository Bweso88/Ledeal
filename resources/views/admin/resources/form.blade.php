@php
    $input = 'w-full rounded border border-line-strong bg-ink-900 px-3 py-2 text-body-sm text-fg focus:border-sky focus:outline-none';
    $locales = config('agency.locales');
    $action = $model ? route('admin.resources.update', [$slug, $model->id]) : route('admin.resources.store', $slug);
@endphp
<x-admin.layout :title="($model ? 'Modifier : ' : 'Ajouter : ').$resource::$singular">
    <x-slot:actions>
        <a href="{{ route('admin.resources.index', $slug) }}" class="btn btn-ghost !py-2"><x-icon name="arrow_back" class="text-[18px]" /> Retour</a>
    </x-slot:actions>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-md border border-brand/40 bg-brand/10 px-4 py-3 text-body-sm text-brand-soft">
            Le formulaire contient des erreurs. Les champs requis doivent être remplis en français <strong>et</strong> en anglais.
        </div>
    @endif

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card grid gap-6 p-6 lg:grid-cols-2">
        @csrf
        @if ($model) @method('PUT') @endif

        @foreach ($resource->fields() as $field)
            @php($name = $field->name)
            <div @class(['flex flex-col gap-1.5', 'lg:col-span-2' => $field->wide || $field->translatable])>
                <span class="font-mono text-label-md uppercase text-muted">{{ $field->label }}@if ($field->required) <span class="text-brand-soft">*</span>@endif</span>

                @if ($field->translatable)
                    <div class="grid gap-3 lg:grid-cols-2">
                        @foreach ($locales as $locale => $language)
                            <label class="flex flex-col gap-1">
                                <span class="font-mono text-label-sm text-subtle">{{ strtoupper($locale) }} · {{ $language }}</span>
                                @if ($field->type === 'text')
                                    <input type="text" name="{{ $name }}[{{ $locale }}]" value="{{ old("$name.$locale", $field->formValue($model, $locale)) }}" class="{{ $input }}">
                                @else
                                    <textarea name="{{ $name }}[{{ $locale }}]" rows="{{ $field->type === 'markdown' ? 14 : 4 }}" class="{{ $input }} {{ $field->type === 'markdown' ? 'font-mono' : '' }}">{{ old("$name.$locale", $field->formValue($model, $locale)) }}</textarea>
                                @endif
                                @error("$name.$locale")<span class="text-body-sm text-brand-soft">{{ $message }}</span>@enderror
                            </label>
                        @endforeach
                    </div>
                @elseif ($field->type === 'image')
                    @php($current = $field->formValue($model))
                    <div class="flex flex-wrap items-start gap-4">
                        @if ($current)
                            <img src="{{ asset($current) }}" alt="" class="h-28 rounded border border-line object-cover">
                        @endif
                        <div class="flex flex-col gap-2">
                            <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="text-body-sm text-muted">
                            @if ($current)
                                <label class="flex items-center gap-2 text-body-sm text-muted"><input type="checkbox" name="{{ $name }}_remove" value="1" class="size-4 accent-brand"> Retirer l’image</label>
                            @endif
                        </div>
                    </div>
                @elseif ($field->type === 'gallery')
                    @php($shots = $field->formValue($model) ?? [])
                    @if ($shots)
                        <div class="flex flex-wrap gap-3">
                            @foreach ($shots as $shot)
                                <label class="flex w-28 flex-col gap-1 text-body-sm text-muted">
                                    <img src="{{ asset($shot['src']) }}" alt="" class="h-28 w-28 rounded border border-line object-cover object-top">
                                    <span class="flex items-center gap-1.5"><input type="checkbox" name="{{ $name }}_remove[]" value="{{ $shot['src'] }}" class="size-4 accent-brand"> Retirer</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="{{ $name }}_upload[]" multiple accept="image/jpeg,image/png,image/webp" class="text-body-sm text-muted">
                    @error($name.'_upload.*')<span class="text-body-sm text-brand-soft">{{ $message }}</span>@enderror
                @elseif ($field->type === 'boolean')
                    <label class="flex items-center gap-2 text-body-sm text-fg">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input type="checkbox" name="{{ $name }}" value="1" class="size-4 accent-brand" @checked(old($name, $field->formValue($model)))> Oui
                    </label>
                @elseif (in_array($field->type, ['select', 'belongsTo']))
                    <select name="{{ $name }}" class="{{ $input }}">
                        @unless ($field->required)<option value="">—</option>@endunless
                        @foreach ($field->choices() as $value => $text)
                            @continue($value === '')
                            <option value="{{ $value }}" @selected((string) old($name, $field->formValue($model)) === (string) $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                @elseif ($field->type === 'belongsToMany')
                    @php($selected = collect(old($name, $field->formValue($model) ?? []))->map(fn ($v) => (string) $v)->all())
                    <div class="flex max-h-56 flex-wrap gap-2 overflow-y-auto rounded border border-line-strong bg-ink-900 p-3">
                        @foreach ($field->choices() as $value => $text)
                            <label class="cursor-pointer">
                                <input type="checkbox" name="{{ $name }}[]" value="{{ $value }}" class="peer sr-only" @checked(in_array((string) $value, $selected, true))>
                                <span class="chip peer-checked:!border-brand peer-checked:!text-fg peer-focus-visible:outline peer-focus-visible:outline-sky">{{ $text }}</span>
                            </label>
                        @endforeach
                    </div>
                @elseif (in_array($field->type, ['textarea', 'markdown', 'lines']))
                    <textarea name="{{ $name }}" rows="5" class="{{ $input }}">{{ old($name, $field->formValue($model)) }}</textarea>
                @else
                    <input type="{{ ['number' => 'number', 'datetime' => 'datetime-local', 'email' => 'email'][$field->type] ?? 'text' }}" name="{{ $name }}" value="{{ old($name, $field->formValue($model)) }}" class="{{ $input }}">
                @endif

                @if ($field->help)<span class="text-body-sm text-subtle">{{ $field->help }}</span>@endif
                @error($name)<span class="text-body-sm text-brand-soft">{{ $message }}</span>@enderror
            </div>
        @endforeach

        <div class="flex items-center justify-between border-t border-line pt-5 lg:col-span-2">
            <button class="btn btn-primary"><x-icon name="save" class="text-[18px]" /> Enregistrer</button>
        </div>
    </form>

    @if ($model)
        <form method="POST" action="{{ route('admin.resources.destroy', [$slug, $model->id]) }}" class="mt-6" onsubmit="return confirm('Supprimer définitivement cet élément ?')">
            @csrf @method('DELETE')
            <button class="btn border border-brand/40 !py-2 text-brand-soft hover:bg-brand/10"><x-icon name="delete" class="text-[18px]" /> Supprimer</button>
        </form>
    @endif
</x-admin.layout>
