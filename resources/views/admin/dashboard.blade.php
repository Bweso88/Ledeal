<x-admin.layout title="Tableau de bord">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $slug => $stat)
            <a href="{{ route('admin.resources.index', $slug) }}" class="card card-hover flex items-center gap-4 p-5">
                <x-accent color="vermilion" class="size-11"><x-icon :name="$stat['icon']" class="text-[22px]" /></x-accent>
                <div><p class="font-display text-headline-md font-semibold text-fg">{{ $stat['count'] }}</p><p class="text-body-sm text-muted">{{ $stat['label'] }}</p></div>
            </a>
        @endforeach
    </div>
    <section class="card mt-8 p-6">
        <h2 class="mb-4 text-title-lg font-semibold text-fg">Dernières demandes de contact <span class="chip ml-2">{{ $newRequests }} nouvelle(s)</span></h2>
        @forelse ($requests as $request)
            <a href="{{ route('admin.resources.edit', ['contact-requests', $request->id]) }}" class="flex items-center justify-between gap-4 border-t border-line py-3 text-body-sm hover:text-fg">
                <span class="text-fg">{{ $request->name }} <span class="text-subtle">· {{ $request->company }}</span></span>
                <span class="flex items-center gap-3 text-subtle"><span class="chip">{{ \App\Models\ContactRequest::STATUSES[$request->status] ?? $request->status }}</span>{{ $request->created_at->format('d/m/Y H:i') }}</span>
            </a>
        @empty
            <p class="text-body-sm text-muted">Aucune demande pour le moment.</p>
        @endforelse
    </section>
</x-admin.layout>
