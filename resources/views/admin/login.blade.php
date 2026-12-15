<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
    <title>Connexion — Administration {{ config('agency.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wght@600;700&family=Commissioner:wght@400;500&family=Reddit+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center p-6">
    <form method="POST" action="{{ route('admin.login') }}" class="card flex w-full max-w-sm flex-col gap-5 p-8">
        @csrf
        <x-logo class="self-start" />
        <h1 class="text-headline-md font-semibold text-fg">Administration</h1>
        @foreach (['email' => 'E-mail', 'password' => 'Mot de passe'] as $field => $label)
            <label class="flex flex-col gap-1.5">
                <span class="font-mono text-label-md uppercase text-muted">{{ $label }}</span>
                <input name="{{ $field }}" type="{{ $field }}" value="{{ $field === 'email' ? old('email') : '' }}" required autocomplete="{{ $field === 'email' ? 'username' : 'current-password' }}"
                       class="rounded border border-line-strong bg-ink-900 px-3.5 py-2.5 text-fg focus:border-sky focus:outline-none">
            </label>
        @endforeach
        @error('email')<p class="text-body-sm text-brand-soft">{{ $message }}</p>@enderror
        <label class="flex items-center gap-2 text-body-sm text-muted"><input type="checkbox" name="remember" class="accent-brand"> Se souvenir de moi</label>
        <button class="btn btn-primary">Se connecter</button>
    </form>
</body>
</html>
