@php
    $me = auth()->user();
    $grouped = $navModules->groupBy('group');
    $currentModule = request()->route('module');
    $currentKey = $currentModule instanceof \App\Models\Module ? $currentModule->key : null;
    $outlook = $navModules->firstWhere('key', 'outlook');
@endphp
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Übersicht') · BeisnerINSIDE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/beisner-inside-symbol.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/beisner.css') }}?v={{ config('beisner.version') }}">
    <script src="{{ asset('js/beisner.js') }}?v={{ config('beisner.version') }}" defer></script>
</head>
<body>
<div class="app" id="app">
    <aside class="side" aria-label="Hauptmenü">
        <a class="brand" href="{{ route('start') }}" aria-label="BeisnerINSIDE – Übersicht">
            <img src="{{ asset('images/beisner-druck-logo.png') }}" alt="">
            <span class="wm">Beisner<span>INSIDE</span></span>
            <span class="mark">BI</span>
        </a>
        <nav class="nav">
            <h4>Allgemein</h4>
            <a href="{{ route('start') }}" title="Übersicht" @if (request()->routeIs('start')) aria-current="page" @endif><x-icon name="home"/><span class="t">Übersicht</span></a>
            <a href="{{ route('news') }}" title="Mitteilungen" @if (request()->routeIs('news')) aria-current="page" @endif><x-icon name="bell"/><span class="t">Mitteilungen</span></a>

            @foreach (($me->role?->orderedGroups() ?? []) as $groupId => $groupName)
                @if ($grouped->has($groupId))
                    <h4>{{ $groupName }}</h4>
                    @foreach ($grouped[$groupId] as $m)
                        <a href="{{ route('modules.show', $m->key) }}" title="{{ $m->name }}" @if ($currentKey === $m->key) aria-current="page" @endif>
                            <x-icon :name="$m->icon"/><span class="t">{{ $m->name }}</span>
                            @unless ($m->isLinked())<span class="dot" title="Verknüpfung folgt"></span>@endunless
                        </a>
                    @endforeach
                @endif
            @endforeach

            <h4>System</h4>
            @can('admin')
                <a href="{{ route('admin.rights') }}" title="Benutzer & Rechte" @if (request()->routeIs('admin.rights')) aria-current="page" @endif><x-icon name="shield"/><span class="t">Benutzer &amp; Rechte</span></a>
                <a href="{{ route('admin.audit') }}" title="Protokoll" @if (request()->routeIs('admin.audit')) aria-current="page" @endif><x-icon name="list"/><span class="t">Protokoll</span></a>
            @endcan
            <a href="{{ route('help') }}" title="Hilfe" @if (request()->routeIs('help')) aria-current="page" @endif><x-icon name="help"/><span class="t">Hilfe</span></a>
        </nav>
        <div class="side-foot">
            <button type="button" id="collapse" title="Menü einklappen"><x-icon name="collapse"/><span class="t">Menü einklappen</span></button>
        </div>
    </aside>
    <div class="scrim" id="scrim"></div>

    <div class="main">
        <header class="top">
            <div class="topin">
                <button type="button" class="ib burger" id="burger" aria-label="Menü öffnen"><x-icon name="menu"/></button>
                <nav class="crumb" aria-label="Brotkrume">
                    @hasSection('crumb')
                        <a href="{{ route('start') }}">Übersicht</a><span class="sep">›</span>@yield('crumb')
                    @else
                        <span>Übersicht</span>
                    @endif
                </nav>
                <div class="tools">
                    @if ($outlook?->url)
                        <a class="ib" href="{{ $outlook->url }}" target="_blank" rel="noopener" title="Outlook öffnen"><x-icon name="mail"/><span class="lbl">Outlook</span></a>
                    @endif
                    <div class="usr" title="{{ $me->role?->name ?? 'Keine Rolle' }}">
                        <span class="av">{{ $me->initials() }}</span>
                        <span class="who"><b>{{ $me->name }}</b><small>{{ $me->role?->name ?? 'Keine Rolle' }}</small></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="ib" title="Abmelden" aria-label="Abmelden"><x-icon name="logout"/></button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main>
            @if ($errors->any())
                <div class="note bad" role="alert"><b>Bitte prüfen:</b> {{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>

        <footer>
            <span>© {{ now()->year }} BEISNER DRUCK GmbH &amp; Co. KG · Fortschritt und Leidenschaft seit 1924.</span>
            <span class="v">Version {{ config('beisner.version') }}</span>
        </footer>
    </div>
</div>
@if (session('toast'))
    <div class="toast" id="toast" role="status">{{ session('toast') }}</div>
@endif
</body>
</html>
