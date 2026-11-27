<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Anmelden · BeisnerINSIDE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/beisner-inside-symbol.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/beisner.css') }}?v={{ config('beisner.version') }}">
</head>
<body class="login-page">
<main class="login">
    <div class="login-card">
        <img class="login-logo" src="{{ asset('images/beisner-druck-logo.png') }}" alt="BEISNER DRUCK – Fortschritt und Leidenschaft seit 1924.">
        <img class="appicon lg" src="{{ asset('icons/beisner-inside.svg') }}" alt="" width="72" height="72" style="margin-bottom:14px">
        <h1>Beisner<span>INSIDE</span></h1>
        <p class="lead">Plattform für digitale Werkzeuge der BEISNER DRUCK GmbH &amp; Co. KG.</p>

        @if (config('beisner.microsoft_login'))
            <a class="btn primary block" href="#"><x-icon name="key"/>Mit Microsoft anmelden</a>
        @else
            <button class="btn block" disabled><x-icon name="shield"/>Mit Microsoft anmelden</button>
            <p class="hint">Die Microsoft-Anmeldung wird nach Abstimmung mit CSB eingerichtet.</p>
        @endif

        @if (config('beisner.test_login'))
            <div class="note">
                <b>Testanmeldung aktiv.</b> Nur für die Testumgebung mit Testdaten – auf dem echten Server ist sie abgeschaltet.
            </div>
            @if ($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
            <div class="testusers">
                @forelse ($testUsers as $u)
                    <form method="POST" action="{{ route('login.test') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                        <button class="tu">
                            <span class="av">{{ $u->initials() }}</span>
                            <span><b>{{ $u->name }}</b><small>{{ $u->role?->name ?? 'Keine Rolle' }}</small></span>
                        </button>
                    </form>
                @empty
                    <p class="muted">Noch keine Benutzer. Bitte <code>php artisan migrate --seed</code> ausführen.</p>
                @endforelse
            </div>
        @endif
    </div>
    <p class="login-foot">© {{ now()->year }} BEISNER DRUCK GmbH &amp; Co. KG · Version {{ config('beisner.version') }}</p>
</main>
</body>
</html>
