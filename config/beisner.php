<?php

/*
|--------------------------------------------------------------------------
| BeisnerINSIDE – feste Einstellungen
|--------------------------------------------------------------------------
| Werkzeuge, Rollen und Benutzer stehen in der Datenbank und werden in der
| Oberfläche unter "Benutzer & Rechte" gepflegt. Hier steht nur, was sich
| selten ändert: Version, Bereiche, Bausteine und Schalter.
*/

return [

    'version' => '3.0-dev',

    // Testanmeldung ohne Passwort: NUR für Entwicklung und Vorführung.
    // Auf dem echten Server immer false – dort meldet man sich über Microsoft an.
    'test_login' => (bool) env('BEISNER_TEST_LOGIN', false),

    // Microsoft-Anmeldung (Entra ID) – wird nach Abstimmung mit CSB eingerichtet.
    'microsoft_login' => (bool) env('BEISNER_MICROSOFT_LOGIN', false),

    // Bereiche der Menüleiste, in dieser Reihenfolge
    'groups' => [
        'prod' => 'Produktion',
        'sales' => 'Vertrieb',
        'team' => 'Personal',
        'comm' => 'Kommunikation',
        'ki' => 'KI-Werkzeuge',
    ],

    // Einheitliche App-Symbole der Teilprojekte (public/icons/beisner-<schlüssel>.svg)
    'app_icons' => [
        'inside' => 'BeisnerINSIDE',
        'stock' => 'BeisnerPAPERSTOCK',
        'prices' => 'BeisnerPAPERPRICES',
        'crm' => 'BeisnerCRM',
        'time' => 'BeisnerTIME',
        'prompt' => 'BeisnerPROMPT',
        'social' => 'BeisnerSOCIALMEDIA',
        'news' => 'BeisnerNEWS',
        'calendar' => 'BeisnerCALENDAR',
    ],

    // Bausteine auf der Übersicht, die jeder für sich ein- und ausblenden kann
    'widgets' => [
        'quick' => 'Schnellstart',
        'fav' => 'Meine Favoriten',
        'news' => 'Mitteilungen',
        'all' => 'Alle Werkzeuge',
    ],

    'changelog' => [
        ['v' => '3.0', 'date' => 'in Arbeit', 'text' => 'Server-Version mit Laravel: Rechte werden auf dem Server geprüft und nicht nur im Menü ausgeblendet, Rechte-Änderungen werden protokolliert, Einstellungen liegen zentral in der Datenbank. Microsoft-Anmeldung folgt nach Abstimmung mit CSB. Einheitliche App-Symbole für alle Teilprojekte, neue Kacheln BeisnerSOCIALMEDIA und BeisnerNEWS.'],
        ['v' => '2.2', 'date' => '26.11.2026', 'text' => 'Neuer Bereich KI-Werkzeuge mit BeisnerPROMPT.'],
        ['v' => '2.1', 'date' => '26.11.2026', 'text' => 'Schnellstart für Desktop-Apps, Favoriten, Bausteine ein- und ausblenden, Hauptrubrik je Rolle.'],
        ['v' => '2.0', 'date' => '26.11.2026', 'text' => 'Umbenannt in BeisnerINSIDE (vormals BEISNER Toolbox). Menüleiste mit Bereichen, gefiltert nach Rolle.'],
        ['v' => '1.0', 'date' => '06.10.2026', 'text' => 'Erstversion BEISNER Toolbox mit Rollen und Rechtematrix.'],
    ],

];
