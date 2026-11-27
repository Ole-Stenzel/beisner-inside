@extends('layouts.app')
@section('title', $module->name)
@section('crumb')<span>{{ $module->groupName() }}</span><span class="sep">›</span><span>{{ $module->name }}</span>@endsection

@section('content')
    <div class="mhead">
        @if ($module->app_icon)
            <img class="appicon lg" src="{{ $module->appIconUrl() }}" alt="" width="72" height="72">
        @else
            <span class="ic"><x-icon :name="$module->icon"/></span>
        @endif
        <div>
            <h1>{{ $module->name }}</h1>
            <p class="lead">{{ $module->description }}</p>
        </div>
        <div class="row">
            <form method="POST" action="{{ route('favorites.toggle', $module->key) }}">
                @csrf
                <button class="star{{ $isFavorite ? ' on' : '' }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}" title="{{ $isFavorite ? 'Aus Favoriten entfernen' : 'Zu Favoriten' }}"><x-icon name="star"/></button>
            </form>
            @if ($module->app_url)
                <a class="btn primary" href="{{ $module->app_url }}"><x-icon name="app"/>App starten</a>
            @endif
            @if ($module->url)
                <a class="btn{{ $module->app_url ? '' : ' primary' }}" href="{{ $module->url }}" target="_blank" rel="noopener"><x-icon name="link"/>Im Browser öffnen</a>
            @endif
        </div>
    </div>

    @unless ($module->isLinked())
        <div class="empty">
            <x-icon name="link"/><b>Verknüpfung folgt</b>
            <span>Sobald App oder Link hinterlegt sind, startet {{ $module->name }} von hier aus.
                @can('admin') Eintragen unter <a href="{{ route('admin.rights') }}">Benutzer &amp; Rechte</a>. @endcan</span>
        </div>
    @endunless

    <div class="panel">
        <h2>Details</h2>
        <dl class="meta">
            <dt>Bereich</dt><dd>{{ $module->groupName() }}</dd>
            <dt>System</dt><dd>{{ $module->system ?: '–' }}</dd>
            <dt>Freigegeben für</dt><dd>{{ $module->roles->pluck('name')->prepend('Administration')->implode(', ') }}</dd>
            @if ($module->app_url)<dt>Desktop-App</dt><dd class="wrap">{{ $module->app_url }}</dd>@endif
            @if ($module->url)<dt>Web-Adresse</dt><dd class="wrap">{{ $module->url }}</dd>@endif
        </dl>
    </div>
@endsection
