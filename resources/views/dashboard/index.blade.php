@extends('layouts.app')

@section('content')
    <div class="head-row">
        <div>
            <h1>{{ $greeting }}, {{ $user->firstName() }}</h1>
            <p class="lead">Plattform für digitale Werkzeuge der BEISNER DRUCK GmbH &amp; Co. KG.</p>
        </div>
        @unless ($editing)
            <a class="btn" href="{{ route('start', ['anpassen' => 1]) }}"><x-icon name="sliders"/>Dashboard anpassen</a>
        @endunless
    </div>

    <div class="chips">
        <span class="chip">Rolle <b>{{ $user->role?->name ?? 'keine' }}</b></span>
        <span class="chip"><b>{{ $modules->count() }}</b> von {{ $totalModules }} Werkzeugen freigegeben</span>
        <span class="chip"><b>{{ $modules->whereNotNull('app_url')->count() }}</b> als Desktop-App</span>
    </div>

    @if ($editing)
        @include('dashboard.customizer')
    @endif

    @if ($modules->isEmpty())
        <div class="empty"><x-icon name="shield"/><b>Noch keine Werkzeuge freigegeben</b><span>Die Administration vergibt die Rechte unter Benutzer &amp; Rechte.</span></div>
    @else
        @foreach ($layout['widgets'] as $widget)
            @if ($widget['on'])
                @include('dashboard.widget-'.$widget['id'])
            @endif
        @endforeach
    @endif
@endsection
