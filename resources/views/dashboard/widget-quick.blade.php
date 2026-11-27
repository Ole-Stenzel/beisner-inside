@php $launch = $modules->filter->isLinked(); @endphp
<section class="sec">
    <div class="sec-h"><h2>Schnellstart</h2><small>Ein Klick startet die App</small></div>
    @if ($launch->isNotEmpty())
        <div class="launch">
            @foreach ($launch as $m)
                <a class="lb" href="{{ $m->app_url ?: $m->url }}" @unless ($m->app_url) target="_blank" rel="noopener" @endunless title="{{ $m->name }} {{ $m->app_url ? 'als Desktop-App' : 'im Browser' }} öffnen">
                    @if ($m->app_icon)<img class="appicon" src="{{ $m->appIconUrl() }}" alt="" width="52" height="52">@else<span class="ic"><x-icon :name="$m->icon"/></span>@endif{{ $m->name }}<small>{{ $m->app_url ? 'Desktop-App' : 'Web' }}</small>
                </a>
            @endforeach
        </div>
    @else
        <div class="empty flush"><x-icon name="app"/><b>Noch keine App verknüpft</b><span>Sobald für ein Werkzeug eine Desktop-App oder ein Link hinterlegt ist, erscheint es hier als Startknopf.</span></div>
    @endif
</section>
