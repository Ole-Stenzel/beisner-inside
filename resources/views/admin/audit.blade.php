@extends('layouts.app')
@section('title', 'Protokoll')
@section('crumb')<span>Protokoll</span>@endsection

@section('content')
    <h1>Protokoll</h1>
    <p class="lead">Wer hat wann was geändert. Einträge werden nach zwei Jahren automatisch gelöscht.</p>
    <div class="panel">
        @if ($entries->isEmpty())
            <p class="muted">Noch keine Einträge.</p>
        @else
            <div class="scroll">
                <table>
                    <thead><tr><th>Zeitpunkt</th><th>Benutzer</th><th>Aktion</th><th>Betrifft</th><th>Details</th></tr></thead>
                    <tbody>
                    @foreach ($entries as $e)
                        <tr>
                            <td class="nowrap">{{ $e->created_at?->format('d.m.Y H:i:s') }}</td>
                            <td>{{ $e->user?->name ?? '–' }}</td>
                            <td><code>{{ $e->action }}</code></td>
                            <td>{{ $e->subject ?? '–' }}</td>
                            <td class="muted small">
                                @if ($e->details)
                                    @foreach ($e->details as $k => $v)
                                        <div><b>{{ $k }}:</b> {{ is_array($v) ? implode(', ', array_map(fn ($x) => is_scalar($x) ? (string) $x : json_encode($x), $v)) : (is_scalar($v) ? $v : json_encode($v)) }}</div>
                                    @endforeach
                                @else
                                    –
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pager">
                @if ($entries->previousPageUrl())<a class="btn" href="{{ $entries->previousPageUrl() }}">Neuere</a>@endif
                <span class="muted">Seite {{ $entries->currentPage() }} von {{ $entries->lastPage() }}</span>
                @if ($entries->nextPageUrl())<a class="btn" href="{{ $entries->nextPageUrl() }}">Ältere</a>@endif
            </div>
        @endif
    </div>
@endsection
