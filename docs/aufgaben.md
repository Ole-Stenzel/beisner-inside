# Aufgaben – in dieser Reihenfolge

Jede Aufgabe hat eine Beschreibung in `docs/specs/` und einen **fertigen Auftrag für Claude Code**. Einfach im Projektordner Claude Code starten und den Auftrag einfügen. Danach: Tests prüfen, Pull Request, Ole gibt frei.

Mit `scripts/issues-anlegen.sh` werden alle Aufgaben als GitHub-Issues angelegt.

---

### A0 · Grundgerüst prüfen (zuerst!)
Das Grundgerüst wurde ohne Laravel-Installation geschrieben und ist **noch nie gelaufen**.
> Führe `composer run setup` und `composer test` aus. Behebe alle Fehler, ohne Funktionen zu entfernen oder Tests abzuschwächen. Starte `php artisan serve` und prüfe Anmeldung, Übersicht, Werkzeugseite, Verwaltung und Protokoll mit allen Testbenutzern. Fasse zusammen, was du geändert hast.

### A1 · Auf den Server bringen (ab 3.12.)
> Lies docs/server.md. Erstelle eine Schritt-für-Schritt-Liste für die Debian-13-VM, prüfe Dockerfile und docker-compose.yml auf Fehler, ergänze ein Skript `scripts/update.sh` (git pull, build, migrate, optimize) und eine `.env.production.example` ohne Geheimnisse.

### A2 · Einzelrechte · Spec 00
> Lies CLAUDE.md und docs/specs/00-einzelrechte.md. Installiere laravel-shift/blueprint als Dev-Paket (freigegeben), führe `php artisan blueprint:build drafts/00-einzelrechte.yaml` aus und passe das Ergebnis an die Spec an: Gate 'recht', Seeder mit den vier Rechten, Abschnitt „Einzelrechte“ in /verwaltung/rechte, Höchstzahl 2 für socialmedia.firmenkonto, Protokoll. Schreibe alle Prüfkriterien als Tests.

### A3 · Mitteilungen · Spec 01
> Lies CLAUDE.md und docs/specs/01-mitteilungen.md. Baue mit drafts/01-mitteilungen.yaml und passe an: Rechte über Einzelrecht mitteilungen.schreiben, Sichtbarkeit nach R1, Bereinigung des Inhalts, Lesemarken nur für „neu“, Baustein auf der Startseite, Zähler im Menü, Layout layouts.app. Ersetze die bisherige Platzhalterseite. Prüfkriterien als Tests.

### A4 · Kacheln mit Schnellsuche · Spec 02
> Lies docs/specs/02-kacheln.md. Ergänze modules.quick_search (Migration, Verwaltung, Kachel-Formular). Richte die Kachel Papierpreise mit den Parametern q, menge, einheit ein. Prinect-Kachel nur für Produktion, AV/Vorstufe, GF. Tests.

### A5 · Microsoft-Anmeldung · Spec 03 (wenn CSB die App-Registrierung geliefert hat)
> Lies docs/microsoft-login.md und docs/specs/03-microsoft-login.md. Installiere laravel/socialite und socialiteproviders/microsoft-azure (freigegeben), baue Weiterleitung und Rückkehr, Regeln R1–R6, Tests mit simuliertem Microsoft-Benutzer.

### A6 · LECTOR-Spiegel und Abgleich · Spec 04, Teil 1
> Lies docs/specs/04-vertriebsauswertungen.md, docs/integrationen.md, docs/lector-schema/erkenntnisse.md und mapping.md. Ergänze im Dockerfile den Microsoft-ODBC-Treiber und pdo_sqlsrv. Baue drafts/04-lector-spiegel.yaml und ergänze lector_orders und lector_prospects laut mapping.md. Lege app/Integrations/Lector an: Lese-Client über die Verbindung 'lector', Mapping.php (zunächst Platzhalter laut docs/lector-schema/mapping-vorlage.md), Befehl `lector:sync` (Kunden alle 15 Min., Umsätze nachts) mit Fehlerbehandlung nach R3. Ohne LECTOR-Zugang: Tests mit Fake-Client. Lade die Testdaten mit DemoSeeder.

### A7 · Vertriebsauswertungen · Spec 04, Teil 2
> Baue die Seiten aus docs/specs/04-vertriebsauswertungen.md auf den Spiegel-Tabellen: Übersicht, Kundenliste, Kundenblatt, Warnliste, ABC, Vertreter, Export. Sichtbarkeit nach Rolle und rep_code, auch im Export. Diagramme ohne externe Bibliothek (SVG/CSS). Prüfkriterien mit den Testdaten als Tests.

### A8 · BeisnerCRM · Spec 05
> Lies docs/specs/05-crm.md und docs/crm-felder.md. Baue drafts/05-crm.yaml und passe an: Kundenblatt, Besuchsberichte (auch mobil), Wiedervorlagen, Kampagnen nur mit crm.kampagnen, Zielgruppe nur mit Einwilligung, Export protokolliert. Prüfkriterien als Tests.

### A9 · BeisnerNEWS · Spec 07 (Konzept zuerst)
> Lies docs/specs/07-news.md. Prüfe, ob print.de und Deutscher Drucker RSS-Feeds anbieten, und schlage eine Umsetzung vor, die nur Überschrift, Quelle, Datum und Link übernimmt. Noch nichts bauen – Vorschlag an Ole.

### A10 · Bestellvorschlag Papier · Spec 06 (nach A6)
> Konzept aus docs/specs/06-bestellvorschlag.md ausarbeiten, offene Fragen sammeln.

---

## Was Ole liefert
| Was | Für | Wann |
|---|---|---|
| ~~Ergebnis der LECTOR-Strukturabfrage~~ – **liegt vor** (01.12.), siehe `docs/lector-schema/erkenntnisse.md` | A6–A8 | erledigt |
| Entscheidung Vertreter-Zuordnung, Mandant, Nutzung INFOKONTAKTE/eCRM | A6–A8 | vor A7 |
| Screenshot LECTOR-Kundenanlage | A8 | nächste Woche |
| Die zwei Personen für den Firmen-Account | A2 | vor A2 |
| Adressen Papierlager/Papierpreise, Startadresse Prinect-Lese-Ansicht | A4 | vor A4 |
| App-Registrierung Microsoft (CSB) | A5 | offen |
