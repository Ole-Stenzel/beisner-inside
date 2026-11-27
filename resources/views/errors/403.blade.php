<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kein Zugriff · BeisnerINSIDE</title>
    <link rel="stylesheet" href="{{ asset('css/beisner.css') }}">
</head>
<body class="login-page">
<main class="login">
    <div class="login-card">
        <img class="login-logo" src="{{ asset('images/beisner-druck-logo.png') }}" alt="BEISNER DRUCK">
        <p class="kicker">Fehler 403</p>
        <h1>Kein Zugriff</h1>
        <p class="lead">Dieses Werkzeug ist für deine Rolle nicht freigegeben. Wende dich an die Administration, wenn du es brauchst.</p>
        <p><a class="btn primary" href="{{ url('/') }}">Zur Übersicht</a></p>
    </div>
</main>
</body>
</html>
