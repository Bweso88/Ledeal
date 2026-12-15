{{-- Enterprise RAG pipeline: ingestion lane + query lane + evaluation/guardrails. --}}
@props(['compact' => false])
@php
    $ingest = [['folder_open', tr('Sources', 'Sources'), 'PDF · Wiki · SharePoint'], ['content_cut', tr('Découpage', 'Chunking'), tr('par structure', 'by structure')], ['scatter_plot', 'Embeddings', tr('vecteurs', 'vectors')], ['database', tr('Index hybride', 'Hybrid index'), 'pgvector + BM25']];
    $query = [['person', tr('Question', 'Question'), tr('utilisateur', 'user')], ['lock_person', tr('Droits', 'Permissions'), tr('filtrage', 'filtering')], ['sort', tr('Recherche + re-ranking', 'Retrieve + re-rank'), 'top-k'], ['neurology', 'LLM', tr('génération', 'generation')], ['format_quote', tr('Réponse', 'Answer'), tr('+ citations', '+ citations')]];
@endphp
<figure class="flex flex-col gap-4" aria-label="{{ tr('Pipeline RAG d’entreprise', 'Enterprise RAG pipeline') }}">
    @foreach ([[tr('Ingestion', 'Ingestion'), $ingest, 'amber'], [tr('Requête', 'Query'), $query, 'sky']] as [$lane, $steps, $color])
        <div class="rounded-lg border border-line bg-ink-850 p-3">
            <span @class(['mb-2 block font-mono text-label-sm uppercase', 'text-amber' => $color === 'amber', 'text-sky' => $color === 'sky'])>{{ $lane }}</span>
            <ol class="flex flex-wrap items-stretch gap-y-2">
                @foreach ($steps as $i => [$icon, $label, $hint])
                    <li class="flex items-center">
                        <span class="flex min-w-[92px] flex-col gap-0.5 rounded-md border border-line bg-ink-800 px-2.5 py-2">
                            <span class="flex items-center gap-1.5"><x-icon :name="$icon" :class="'text-[16px] text-'.$color" /><span class="font-mono text-[10.5px] text-fg">{{ $label }}</span></span>
                            @unless ($compact)<span class="font-mono text-[9.5px] text-subtle">{{ $hint }}</span>@endunless
                        </span>
                        @if (! $loop->last)<x-icon name="arrow_right_alt" class="mx-1 text-[18px] text-line-strong" />@endif
                    </li>
                @endforeach
            </ol>
        </div>
    @endforeach
    <div class="flex flex-wrap items-center gap-2 rounded-lg border border-emerald/30 bg-emerald/5 px-3 py-2.5">
        <x-icon name="verified_user" class="text-[18px] text-emerald" />
        <span class="font-mono text-label-sm uppercase text-emerald">{{ tr('Évaluation & garde-fous', 'Evaluation & guardrails') }}</span>
        <span class="font-mono text-[10.5px] text-subtle">{{ tr('jeu de questions de référence · détection d’injection · journal d’audit', 'reference question set · injection detection · audit log') }}</span>
    </div>
</figure>
