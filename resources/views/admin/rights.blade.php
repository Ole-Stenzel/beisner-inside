@extends('layouts.app')
@section('title', 'Benutzer & Rechte')
@section('crumb')<span>Benutzer &amp; Rechte</span>@endsection

@section('content')
    <h1>Benutzer &amp; Rechte</h1>
    <p class="lead">Rollen, Werkzeuge, Verknüpfungen und Benutzer verwalten. Jede Änderung wird im <a href="{{ route('admin.audit') }}">Protokoll</a> festgehalten.</p>

    {{-- Rechtematrix --}}
    <form class="panel" method="POST" action="{{ route('admin.rights.matrix') }}">
        @csrf @method('PUT')
        <div class="sec-h"><h2>Rechtematrix</h2><button class="btn primary">Rechte speichern</button></div>
        <p>Welche Rolle welches Werkzeug sieht und öffnen darf.</p>
        <div class="scroll">
            <table>
                <thead><tr><th>Werkzeug</th>@foreach ($roles as $role)<th class="c">{{ $role->name }}</th>@endforeach</tr></thead>
                <tbody>
                @foreach ($modules as $m)
                    <tr>
                        <td>{{ $m->name }}</td>
                        @foreach ($roles as $role)
                            <td class="c">
                                @if ($role->full_access)
                                    <input type="checkbox" checked disabled title="Administration hat immer Vollzugriff" aria-label="{{ $role->name }}: {{ $m->name }}">
                                @else
                                    <input type="checkbox" name="access[{{ $role->id }}][]" value="{{ $m->id }}" @checked($role->modules->contains($m)) aria-label="{{ $role->name }}: {{ $m->name }}">
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </form>

    {{-- Hauptrubrik --}}
    <form class="panel" method="POST" action="{{ route('admin.rights.primary') }}">
        @csrf @method('PUT')
        <div class="sec-h"><h2>Hauptrubrik je Rolle</h2><button class="btn">Speichern</button></div>
        <p>Diese Rubrik steht im Menü und auf dem Dashboard ganz oben.</p>
        <div class="scroll">
            <table>
                <thead><tr><th>Rolle</th><th>Hauptrubrik</th></tr></thead>
                <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td>
                            <select name="primary[{{ $role->id }}]" class="narrow" aria-label="Hauptrubrik {{ $role->name }}">
                                <option value="">Standardreihenfolge</option>
                                @foreach (config('beisner.groups') as $gid => $gname)
                                    <option value="{{ $gid }}" @selected($role->primary_group === $gid)>{{ $gname }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </form>

    {{-- Werkzeuge --}}
    <div class="panel">
        <h2>Werkzeuge und Verknüpfungen</h2>
        <p>Web-Link öffnet im Browser, Desktop-App startet das installierte Programm über sein Protokoll (z. B. ms-outlook://). Ohne beides erscheint „Verknüpfung folgt“.</p>
        <div class="scroll">
            <table class="edit">
                <thead><tr><th>Name</th><th>Beschreibung</th><th>Bereich</th><th>Symbol</th><th>App-Symbol</th><th>Web-Link</th><th>Desktop-App</th><th></th></tr></thead>
                <tbody>
                @foreach ($modules as $m)
                    @php $f = 'mod-'.$m->id; @endphp
                    <tr>
                        <td><input type="text" form="{{ $f }}" name="name" value="{{ $m->name }}" required aria-label="Name"></td>
                        <td><input type="text" form="{{ $f }}" name="description" value="{{ $m->description }}" class="wide" aria-label="Beschreibung"><input type="hidden" form="{{ $f }}" name="system" value="{{ $m->system }}"></td>
                        <td><select form="{{ $f }}" name="group" aria-label="Bereich">@foreach (config('beisner.groups') as $gid => $gname)<option value="{{ $gid }}" @selected($m->group === $gid)>{{ $gname }}</option>@endforeach</select></td>
                        <td><select form="{{ $f }}" name="icon" aria-label="Symbol">@foreach ($icons as $icon)<option value="{{ $icon }}" @selected($m->icon === $icon)>{{ $icon }}</option>@endforeach</select></td>
                        <td><select form="{{ $f }}" name="app_icon" aria-label="App-Symbol"><option value="">–</option>@foreach (config('beisner.app_icons') as $ai => $aiName)<option value="{{ $ai }}" @selected($m->app_icon === $ai)>{{ $aiName }}</option>@endforeach</select></td>
                        <td><input type="url" form="{{ $f }}" name="url" value="{{ $m->url }}" placeholder="https://…" class="wide" aria-label="Web-Link"></td>
                        <td><input type="text" form="{{ $f }}" name="app_url" value="{{ $m->app_url }}" placeholder="z. B. lector://" aria-label="Desktop-App"></td>
                        <td class="nowrap">
                            <button class="btn" form="{{ $f }}">Speichern</button>
                            <button class="btn danger" form="del-{{ $f }}">Entfernen</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @foreach ($modules as $m)
            <form id="mod-{{ $m->id }}" method="POST" action="{{ route('admin.modules.update', $m) }}" hidden>@csrf @method('PUT')</form>
            <form id="del-mod-{{ $m->id }}" method="POST" action="{{ route('admin.modules.destroy', $m) }}" data-confirm="{{ $m->name }} wirklich entfernen?" hidden>@csrf @method('DELETE')</form>
        @endforeach

        <form class="row add" method="POST" action="{{ route('admin.modules.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Neues Werkzeug" required aria-label="Name des neuen Werkzeugs">
            <input type="hidden" name="description" value="Beschreibung ergänzen.">
            <select name="group" aria-label="Bereich">@foreach (config('beisner.groups') as $gid => $gname)<option value="{{ $gid }}">{{ $gname }}</option>@endforeach</select>
            <input type="hidden" name="icon" value="box">
            <button class="btn">Werkzeug hinzufügen</button>
        </form>
    </div>

    {{-- Benutzer --}}
    <div class="panel">
        <h2>Benutzer</h2>
        <p>Zuordnung der Mitarbeitenden zu Rollen. Mit der Microsoft-Anmeldung werden Name und E-Mail später automatisch übernommen.</p>
        <div class="scroll">
            <table class="edit">
                <thead><tr><th>Name</th><th>E-Mail</th><th>Rolle</th><th class="c">Aktiv</th><th>Letzte Anmeldung</th><th></th></tr></thead>
                <tbody>
                @foreach ($users as $u)
                    @php $f = 'usr-'.$u->id; $self = $u->is(auth()->user()); @endphp
                    <tr>
                        <td><input type="text" form="{{ $f }}" name="name" value="{{ $u->name }}" required aria-label="Name"></td>
                        <td><input type="email" form="{{ $f }}" name="email" value="{{ $u->email }}" required class="wide" aria-label="E-Mail"></td>
                        <td>
                            <select form="{{ $f }}" name="role_id" @disabled($self) aria-label="Rolle">
                                <option value="">keine Rolle</option>
                                @foreach ($roles as $role)<option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>@endforeach
                            </select>
                        </td>
                        <td class="c"><input type="checkbox" form="{{ $f }}" name="active" value="1" @checked($u->active) @disabled($self) aria-label="Aktiv"></td>
                        <td class="muted">{{ $u->last_login_at?->format('d.m.Y H:i') ?? '–' }}</td>
                        <td class="nowrap">
                            <button class="btn" form="{{ $f }}">Speichern</button>
                            <button class="btn danger" form="del-{{ $f }}" @disabled($self) @if ($self) title="Angemeldeter Benutzer" @endif>Entfernen</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @foreach ($users as $u)
            <form id="usr-{{ $u->id }}" method="POST" action="{{ route('admin.users.update', $u) }}" hidden>@csrf @method('PUT')</form>
            <form id="del-usr-{{ $u->id }}" method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="{{ $u->name }} wirklich entfernen?" hidden>@csrf @method('DELETE')</form>
        @endforeach

        <form class="row add" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" required aria-label="Name">
            <input type="email" name="email" placeholder="E-Mail" required aria-label="E-Mail">
            <select name="role_id" aria-label="Rolle">@foreach ($roles as $role)<option value="{{ $role->id }}" @selected($role->key === 'produktion')>{{ $role->name }}</option>@endforeach</select>
            <button class="btn">Benutzer hinzufügen</button>
        </form>
    </div>

    <div class="note"><b>Hinweis:</b> Anders als in Version 2.2 prüft jetzt der Server die Rechte: Ein nicht freigegebenes Werkzeug ist auch über die Adresse nicht erreichbar. Desktop-Apps starten nur, wenn das Programm ein URL-Protokoll registriert hat – Outlook bringt das mit, für LECTOR und TiMaS kann CSB es per Windows-Registry einrichten.</div>
@endsection
