<x-admin.layout :title="$resource::$label">
    <x-slot:actions>
        @if ($resource::$creatable)
            <a href="{{ route('admin.resources.create', $slug) }}" class="btn btn-primary !py-2"><x-icon name="add" class="text-[18px]" /> Ajouter</a>
        @endif
    </x-slot:actions>

    <form method="GET" class="mb-5 flex max-w-md gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher…" aria-label="Rechercher"
               class="flex-1 rounded border border-line-strong bg-ink-900 px-3.5 py-2 text-body-sm text-fg focus:border-sky focus:outline-none">
        <button class="btn btn-ghost !py-2">Filtrer</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="w-full text-left text-body-sm">
            <thead class="border-b border-line font-mono text-label-sm uppercase text-subtle">
                <tr>
                    @foreach ($resource::$columns as $column)<th class="px-4 py-3 font-medium">{{ \Illuminate\Support\Str::headline(str_replace('_id', '', $column)) }}</th>@endforeach
                    <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="border-b border-line/60 last:border-0 hover:bg-ink-700/40">
                        @foreach ($resource::$columns as $column)
                            <td class="px-4 py-3 {{ $loop->first ? 'text-fg' : 'text-muted' }}">
                                @if ($loop->first)
                                    <a href="{{ route('admin.resources.edit', [$slug, $item->id]) }}" class="hover:text-sky">{{ $resource->display($item, $column) }}</a>
                                @else
                                    {{ $resource->display($item, $column) }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.resources.edit', [$slug, $item->id]) }}" class="text-subtle hover:text-fg" aria-label="Modifier"><x-icon name="edit" class="text-[18px]" /></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($resource::$columns) + 1 }}" class="px-4 py-8 text-center text-muted">Aucun élément.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $items->links() }}</div>
</x-admin.layout>
