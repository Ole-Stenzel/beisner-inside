@extends('layouts.app')
@section('title', 'Mitteilungen')
@section('crumb')<span>Mitteilungen</span>@endsection

@section('content')
    <h1>Mitteilungen</h1>
    <p class="lead">Hinweise aus Geschäftsleitung, Produktion und IT für alle Mitarbeitenden.</p>
    <div class="empty"><x-icon name="bell"/><b>Keine neuen Mitteilungen</b><span>Hier erscheinen künftig Hinweise wie Wartungsfenster, Termine oder Änderungen im Ablauf.</span></div>
@endsection
