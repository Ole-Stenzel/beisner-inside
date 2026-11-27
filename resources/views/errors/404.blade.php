<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seite nicht gefunden · BeisnerINSIDE</title>
    <link rel="stylesheet" href="{{ asset('css/beisner.css') }}">
</head>
<body class="login-page">
<main class="login">
    <div class="login-card">
        <img class="login-logo" src="{{ asset('images/beisner-druck-logo.png') }}" alt="BEISNER DRUCK">
        <p class="kicker">Fehler 404</p>
        <h1>Seite nicht gefunden</h1>
        <p class="lead">Diese Adresse gibt es in BeisnerINSIDE nicht.</p>
        <p><a class="btn primary" href="{{ url('/') }}">Zur Übersicht</a></p>
    </div>
</main>
</body>
</html>
