# CLAUDE.md – Arbeitsregeln für BeisnerINSIDE

Diese Datei liest Claude zu Beginn jeder Arbeit an diesem Repository. Sie gilt vor allen anderen Annahmen.

## Projekt
- **BeisnerINSIDE** ist die interne Plattform der **BEISNER DRUCK GmbH & Co. KG** (Buchholz in der Nordheide, ca. 50 Mitarbeitende).
- Schreibweisen: `BeisnerINSIDE`, `BEISNER DRUCK`, Teilprojekte `BeisnerCRM`, `BeisnerPAPERSTOCK`, `BeisnerPAPERPRICES`, `BeisnerTIME`, `BeisnerPROMPT`, `BeisnerSOCIALMEDIA`. Systeme: `LECTOR` (MIS, Hersteller CAI), `TiMaS` (Zeiterfassung), `Heidelberg Prinect`.
- Freigaben erteilt **Jan-Ole Stenzel** (Ole). Nichts geht ohne seinen Pull-Request-Review nach `main`.
- IT-Dienstleister: **CSB** (Buchholz). Server: Debian 13 als VMware-VM, Docker Compose, Caddy, PostgreSQL.

## Technik
- Laravel 13, PHP 8.3+, Blade-Vorlagen, **kein** Frontend-Build (kein npm/Vite). CSS in `public/css/beisner.css`, wenig JavaScript in `public/js/beisner.js`.
- Gestaltung aus BeisnerINSIDE 2.2 beibehalten: dunkle Menüleiste, Kacheln, Inter / Inter Tight / IBM Plex Mono (lokal in `public/fonts`, **keine** externen Schriften oder CDNs).
- Oberfläche, Kommentare, Commit-Nachrichten und Dokumentation auf **Deutsch**. Code-Bezeichner auf Englisch.
- Rechte immer **serverseitig** prüfen (Gates `admin`, `use-module`). Ein Ausblenden im Menü allein reicht nie.
- Jede Änderung an Rechten, Benutzern oder Werkzeugen über `App\Support\Audit::log()` protokollieren.

## Daten und Datenschutz
- **Nur Testdaten.** Keine echten Kunden-, Mitarbeiter- oder Zeitdaten in Code, Tests, Seedern, Issues oder Commits.
- Fremdsysteme (LECTOR, TiMaS, Prinect) werden **nur lesend** angebunden. Nie schreibend zugreifen.
- Zugangsdaten nur in `.env` – nie committen, nie in Logs ausgeben.
- Keine Daten an externe Dienste senden, ohne dass Ole es ausdrücklich freigibt.

## Arbeitsweise
1. Vor dem Ändern: betroffene Dateien lesen, Aufgabe in 2–3 Sätzen zusammenfassen.
2. Auf eigenem Branch arbeiten (`feature/...`, `fix/...`), kleine Schritte, aussagekräftige Commits.
3. Für jede neue Funktion einen Test in `tests/Feature/` schreiben. `php artisan test` muss grün sein.
4. Neue Tabellen nur über Migrationen. Bestehende Migrationen nach dem Einspielen auf dem Server nie mehr ändern.
5. Bei Änderungen für Anwender: `config/beisner.php` → `version` und `changelog` pflegen.
6. Pull Request mit kurzer Beschreibung in einfacher Sprache: Was ändert sich für die Mitarbeitenden?

## Nicht tun
- Keine neuen Pakete ohne Rückfrage (`composer require`).
- Testanmeldung (`BEISNER_TEST_LOGIN`) nie auf dem Produktivserver aktivieren.
- Keine Sicherheitsprüfungen, Tests oder Protokollierung abschalten, um etwas „schnell“ fertig zu bekommen.
