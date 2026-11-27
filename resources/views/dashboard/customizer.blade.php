@php
    $favModules = collect($layout['fav'])->map(fn ($k) => $modules->firstWhere('key', $k))->filter()->values();
    $widgetNames = config('beisner.widgets');
@endphp
<form class="panel editing" method="POST" action="{{ route('layout.update') }}">
    @csrf
    <div class="sec-h">
        <h2>Dashboard anpassen</h2>
        <button class="btn primary" name="action" value="fertig">Fertig</button>
    </div>
    <p>Lege fest, welche Bausteine du siehst und in welcher Reihenfolge. Die Einstellung gilt für dein Konto auf jedem Rechner.</p>
    <div class="cust">
        <div>
            <h3>Bausteine</h3>
            @foreach ($layout['widgets'] as $i => $w)
                <div class="crow">
                    <label><input type="checkbox" name="widgets_on[]" value="{{ $w['id'] }}" @checked($w['on'])>{{ $widgetNames[$w['id']] }}</label>
                    <button class="ib" name="action" value="wmove:{{ $i }}:-1" @disabled($loop->first) title="Nach oben" aria-label="Nach oben"><x-icon name="up"/></button>
                    <button class="ib" name="action" value="wmove:{{ $i }}:1" @disabled($loop->last) title="Nach unten" aria-label="Nach unten"><x-icon name="down"/></button>
                </div>
            @endforeach
        </div>
        <div>
            <h3>Reihenfolge der Favoriten</h3>
            @forelse ($favModules as $i => $m)
                <div class="crow">
                    <label><x-icon :name="$m->icon"/>{{ $m->name }}</label>
                    <button class="ib" name="action" value="fmove:{{ $i }}:-1" @disabled($loop->first) title="Nach oben" aria-label="Nach oben"><x-icon name="up"/></button>
                    <button class="ib" name="action" value="fmove:{{ $i }}:1" @disabled($loop->last) title="Nach unten" aria-label="Nach unten"><x-icon name="down"/></button>
                    <button class="ib" name="action" value="fdel:{{ $m->key }}" title="Entfernen" aria-label="Aus Favoriten entfernen"><x-icon name="star"/></button>
                </div>
            @empty
                <p class="muted">Noch keine Favoriten. Markiere Werkzeuge mit dem Stern.</p>
            @endforelse
        </div>
    </div>
    <div class="row" style="margin-top:14px">
        <button class="btn" form="resetLayout">Standardansicht wiederherstellen</button>
    </div>
</form>
<form id="resetLayout" method="POST" action="{{ route('layout.reset') }}" hidden>@csrf</form>
