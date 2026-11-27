@php $favList = collect($layout['fav'])->map(fn ($k) => $modules->firstWhere('key', $k))->filter(); @endphp
<section class="sec">
    <div class="sec-h"><h2>Meine Favoriten</h2><small>{{ $favList->count() }} markiert</small></div>
    @if ($favList->isNotEmpty())
        <div class="grid">
            @foreach ($favList as $m)
                <x-module-card :module="$m" :favorites="$layout['fav']"/>
            @endforeach
        </div>
    @else
        <div class="empty flush"><x-icon name="star"/><b>Noch keine Favoriten</b><span>Markiere Werkzeuge mit dem Stern, dann stehen sie hier ganz oben.</span></div>
    @endif
</section>
