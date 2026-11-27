@props(['module', 'favorites' => []])
@php $fav = in_array($module->key, $favorites, true); @endphp
<div class="card">
    <form method="POST" action="{{ route('favorites.toggle', $module->key) }}">
        @csrf
        <button class="star{{ $fav ? ' on' : '' }}" aria-pressed="{{ $fav ? 'true' : 'false' }}" title="{{ $fav ? 'Aus Favoriten entfernen' : 'Zu Favoriten' }}"><x-icon name="star"/></button>
    </form>
    @if ($module->app_icon)
        <img class="appicon" src="{{ $module->appIconUrl() }}" alt="" width="52" height="52">
    @else
        <span class="ic"><x-icon :name="$module->icon"/></span>
    @endif
    <h3><a href="{{ route('modules.show', $module->key) }}">{{ $module->name }}</a></h3>
    <p>{{ $module->description }}</p>
    <div class="acts">
        @if ($module->app_url)
            <a class="btn-s primary" href="{{ $module->app_url }}"><x-icon name="app"/>App starten</a>
        @endif
        @if ($module->url)
            <a class="btn-s" href="{{ $module->url }}" target="_blank" rel="noopener"><x-icon name="link"/>Im Browser</a>
        @endif
        @unless ($module->isLinked())
            <span class="st">Verknüpfung folgt</span>
        @endunless
    </div>
</div>
