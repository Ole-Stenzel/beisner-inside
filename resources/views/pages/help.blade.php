@extends('layouts.app')
@section('title', 'Hilfe')
@section('crumb')<span>Hilfe</span>@endsection

@section('content')
    <h1>Hilfe</h1>
    <p class="lead">Kurz erklärt, wie BeisnerINSIDE funktioniert.</p>
    <div class="panel">
        <h2>So funktioniert es</h2>
        <ul class="help">
            <li>Die Menüleiste zeigt nur die Werkzeuge, die für deine Rolle freigegeben sind. Andere Werkzeuge sind auch über die Adresse nicht erreichbar.</li>
            <li>Ein gelber Punkt im Menü bedeutet: Die Verknüpfung zum System folgt noch.</li>
            <li>Mit dem Stern legst du Favoriten fest. Über „Dashboard anpassen“ blendest du Bausteine ein und aus und änderst die Reihenfolge. Das gilt für dein Konto auf jedem Rechner.</li>
            <li>„App starten“ öffnet das installierte Programm direkt. Beim ersten Mal fragt der Browser, ob er die App öffnen darf. Mit „Immer erlauben“ geht es danach mit einem Klick.</li>
            <li>Fehlt dir ein Werkzeug, wende dich an die Administration.</li>
            <li>Die Anmeldung in LECTOR, TiMaS, Prinect und Outlook erfolgt weiterhin im jeweiligen System.</li>
        </ul>
    </div>
    <div class="panel">
        <h2>Versionshistorie</h2>
        <ul class="log">
            @foreach (config('beisner.changelog') as $entry)
                <li><b>{{ $entry['v'] }}</b> · {{ $entry['date'] }} – {{ $entry['text'] }}</li>
            @endforeach
        </ul>
    </div>
@endsection
