@props(['title'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Administration {{ config('agency.name') }}</title>
    <link rel="icon" href="{{ asset('images/ledeal-logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wght@500;600;700&family=Commissioner:wght@400;500;600&family=Reddit+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300,0..1,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen">
<div class="flex min-h-screen">
    <aside class="hidden w-64 shrink-0 flex-col border-r border-line bg-ink-950 md:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 border-b border-line px-5 py-5"><x-logo size="sm" /><span class="font-mono text-label-sm uppercase text-subtle">Admin</span></a>
        <nav class="flex flex-1 flex-col gap-0.5 p-3" aria-label="Administration">
            <a href="{{ route('admin.dashboard') }}" @class(['flex items-center gap-2.5 rounded px-3 py-2 text-body-sm', 'bg-ink-700 text-fg' => request()->routeIs('admin.dashboard'), 'text-muted hover:bg-ink-800 hover:text-fg' => ! request()->routeIs('admin.dashboard')])>
                <x-icon name="dashboard" class="text-[18px]" /> Tableau de bord
            </a>
            @foreach (config('admin.resources') as $slug => $class)
                @php($active = request()->route('resource') === $slug)
                <a href="{{ route('admin.resources.index', $slug) }}" @class(['flex items-center gap-2.5 rounded px-3 py-2 text-body-sm', 'bg-ink-700 text-fg' => $active, 'text-muted hover:bg-ink-800 hover:text-fg' => ! $active])>
                    <x-icon :name="$class::$icon" class="text-[18px]" /> {{ $class::$label }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-line p-3">
            <a href="{{ route('home', ['locale' => 'fr']) }}" target="_blank" class="flex items-center gap-2.5 rounded px-3 py-2 text-body-sm text-muted hover:text-fg"><x-icon name="open_in_new" class="text-[18px]" /> Voir le site</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button class="flex w-full items-center gap-2.5 rounded px-3 py-2 text-body-sm text-muted hover:text-fg"><x-icon name="logout" class="text-[18px]" /> Déconnexion</button>
            </form>
        </div>
    </aside>
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-4 border-b border-line px-6 py-4">
            <h1 class="text-headline-md font-semibold text-fg">{{ $title }}</h1>
            <div class="flex items-center gap-3">{{ $actions ?? '' }}</div>
        </header>
        <main class="flex-1 p-6">
            @if (session('status'))
                <div role="status" class="mb-6 rounded-md border border-emerald/40 bg-emerald/10 px-4 py-3 text-body-sm text-emerald">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
