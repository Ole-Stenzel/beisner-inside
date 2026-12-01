# CLAUDE.md – Arbeitsregeln für BeisnerINSIDE

Claude liest diese Datei zu Beginn jeder Arbeit an diesem Repository. Sie gilt vor allen anderen Annahmen.
Menschen lesen zuerst die [README.md](README.md); die Hintergründe stehen in [docs/](docs/).

---

## 0. Die sieben Grundregeln

1. **Nur Testdaten.** Keine echten Kunden-, Mitarbeiter-, Zeit- oder Umsatzdaten in Code, Tests, Seedern, Screenshots, Issues oder Commits.
2. **Fremdsysteme nur lesen.** LECTOR, TiMaS und Prinect werden nie verändert – kein INSERT, UPDATE, DELETE, kein Anlegen von Aufträgen.
3. **Rechte prüft der Server.** Jede neue Seite und jede Aktion braucht eine Prüfung (`can:` an der Route oder `Gate`). Ausblenden im Menü reicht nie.
4. **Wer ändert, wird protokolliert.** Änderungen an Rechten, Benutzern, Werkzeugen und Einstellungen über `App\Support\Audit::log()`.
5. **Keine Daten nach außen.** Keine externen Schriften, CDNs, Tracking oder Cloud-Dienste ohne ausdrückliche Freigabe von Ole.
6. **Ole gibt frei.** Arbeit auf Branches, Pull Request, Ole prüft. Nichts direkt auf `main`.
7. **Verständlich erklären.** Ole ist Vertriebsleiter, kein Entwickler. Pull Requests und Rückfragen in einfacher Sprache, Fachbegriffe kurz erklären.

---

## 1. Wer und wofür

- **BEISNER DRUCK GmbH & Co. KG**, Buchholz in der Nordheide, rund 50 Mitarbeitende, Bogenoffset und Digitaldruck. „Fortschritt und Leidenschaft seit 1924.“
- **BeisnerINSIDE** ist die interne Plattform: ein Dashboard, über das alle ihre Werkzeuge erreichen, gefiltert nach Rolle – und nach und nach eigene Funktionen mit Daten aus den Hausystemen.
- **Jan-Ole Stenzel (Ole)** – Vertriebsleiter, Prokurist, Mitglied der Geschäftsleitung. Auftraggeber, Produktverantwortlicher, gibt jede Änderung frei.
- **Externer Entwickler** – programmiert mit Ole zusammen, eigener GitHub-Zugang.
- **Geschäftsführung:** Hauke und Helge BEISNER. **Prokuristin:** Sabine Frommann – Schnittstelle zur externen Datenschutz-Kanzlei.
- **CSB** (Buchholz) – IT-Dienstleister: Server, Netz, Backup, Microsoft 365.

---

## 2. Projektrahmen: die Teilprojekte

BeisnerINSIDE ist das Dach. Die Teilprojekte entstehen teils als eigenständige HTML-Werkzeuge und wandern Schritt für Schritt hierher.

| Teilprojekt | Was es ist | Stand (27.11.2026) | Rolle in BeisnerINSIDE |
|---|---|---|---|
| **BeisnerDASHBOARD** | Oberfläche von BeisnerINSIDE: Menü nach Rollen, Kacheln, Favoriten, Schnellstart | 2.2 als HTML-Datei, **3.0 = dieses Repository** | Kern – alles andere hängt sich hier ein |
| **BeisnerPAPERSTOCK** | Papierdatenbank: Suche in der Lager-Excel (Gattung, Grammatur, Format, Großhändler, Datenblatt) | Version 11, Intranet-Paket | zuerst als Link, später eigenes Modul mit Bestellvorschlag |
| **BeisnerPAPERPRICES** | Papierpreise: Basispreise mehrerer Lieferanten, Fakturapreis je 100 kg | 2.4, Basispreise ab 16.10.2026, Mengen in Bogen, Gewichtsrechner, Dashboard-Kachel mit Schnellsuche | zuerst als Link/Kachel, Optik und Suche wie PAPERSTOCK |
| **BeisnerCRM** | Mini-CRM für den Vertrieb: Kunden, Kampagnen, Recherche, Import | 2.1 in Claude | Kundendaten **nur aus LECTOR**, später Modul hier |
| **BeisnerTIME** | Anbindung der Zeiterfassung TiMaS | Recherche und Rechtekonzept fertig | Phase 3: Anwesenheit, Tageszettel, Terminals |
| **BeisnerPROMPT** | Werkbank für KI-Prompts | läuft, im Dashboard verlinkt | bleibt verlinktes Werkzeug |
| **BeisnerSOCIALMEDIA** | Texte für LinkedIn, Facebook, Instagram – nur Copy-Paste, kein direktes Posten | läuft | verlinktes Werkzeug |
| **BeisnerNEWS** | Branchen-News kompakt: morgens, mittags, gegen 16 Uhr | Idee: print.de, Deutscher Drucker, EUWID, drupa, Papierhersteller, Wettbewerber 70×100 | geplante Kachel/Modul |
| **Prinect-Anbindung** | Auftrags- und Maschinenstatus aus Heidelberg Prinect | Fragen an Heidelberg offen | zuerst Link auf die Lese-Ansicht, später Prinect API |

Nicht Teil von BeisnerINSIDE: **BeisnerCALENDAR** (Prüfung von Kalendarien) – eigenes Werkzeug.

Schreibweisen: `BeisnerINSIDE`, `BEISNER DRUCK` (Firmenname immer in Versalien), Teilprojekte wie oben. Nicht mehr verwenden: „BEISNER Toolbox“, „BEISNER Insight“.

---

## 3. Systemlandschaft und Regeln für Anbindungen

Jede Anbindung bekommt einen eigenen Ordner `app/Integrations/<System>/` mit einem **reinen Lese-Client** und einen eigenen Abschnitt in [docs/integrationen.md](docs/integrationen.md). Zugangsdaten nur in `.env`.

### LECTOR (MIS, Hersteller CAI)
- Kalkulation, Angebote, Aufträge, Kunden, Material. Gilt als geschlossenes System, Exporte sind rudimentär – bessere Vertriebsauswertungen sind der größte Hebel.
- **Zugang:** Nur-Lesen-Zugriff auf die SQL-Datenbank (**Microsoft SQL Server**), mit CSB eingerichtet. In Laravel als eigene Verbindung `lector` (siehe `docs/integrationen.md`), nie über die Standardverbindung.
- **Bevorzugt LECTORs eigene BI-Sichten lesen** (`BI_KUNDEN`, `BI_UMSATZ`, `BI_VORGANG`, `BI_VORGANGPOS`) statt Rohtabellen. Struktur und gesperrte Felder: `docs/lector-schema/erkenntnisse.md`, Zuordnung: `mapping.md`.
- Bank-, Kredit-, Geburtstags-, Kennwort- und Provisionsfelder **nie** abfragen.
- `ECRM*`-Tabellen ignorieren: Altlast einer Versuchslandschaft von EFI, nie aktivierbar.
- Nur `SELECT`. Abfragen sparsam und zwischengespeichert (Cache), damit LECTOR nicht ausgebremst wird.
- **Kundendaten im CRM kommen ausschließlich aus LECTOR.** Interessenten werden in LECTOR angelegt, nicht in BeisnerINSIDE. Nichts wird zurückgeschrieben.

### TiMaS (Zeiterfassung, Version 1.142.6)
- REST-Schnittstelle ist ein kostenpflichtiges Zusatzmodul – Lizenz noch offen.
- Zugriff nur über einen **Zwischendienst mit Freigabeliste** (nur erlaubte Abfragen). Bankdaten und Lohndaten bleiben gesperrt.
- TiMaS liefert alle Mitarbeitenden – **wer wen sieht, entscheidet BeisnerINSIDE**:
  Mitarbeitende → nur eigene Daten · Abteilungsleitung → eigene Gruppe · Geschäftsleitung → Kennzahlen gesammelt · Personal/Lohn → alles.
- Abwesenheitsgründe neutral anzeigen („abwesend“), nie Krankheitsgründe.
- Vorher: HTTPS für TiMaS (CSB).

### Heidelberg Prinect (Server `PTR`)
- Cockpit 1916.3. Geräte: Suprasetter, LinoCV, LinoCV-2, SM52-4L, XL106-5L, XL106-6L, XL106-8-PL. Weiterverarbeitung hängt nicht an Prinect.
- **Kein Zugriff auf die Prinect-Datenbank.** Nur offizielle Wege: Prinect API (Benutzergruppe `PrinectAPIUsers`) – erst nach Antwort von Heidelberg.
- LECTOR → Prinect läuft per JDF-Stufe 1. **Ausbau ist bewusst zurückgestellt** (zu teuer, LECTOR ist der Engpass). Nicht vorschlagen.
- Bis dahin: Kachel verlinkt die lizenzierte Lese-Ansicht des Cockpits.

### Microsoft 365
- Alle Mitarbeitenden haben Microsoft 365 (Apps for Business), Postfächer in Exchange Online.
- Anmeldung an BeisnerINSIDE künftig über **Microsoft Entra ID** (Plan: [docs/microsoft-login.md](docs/microsoft-login.md)).
- Es gibt **keine Abteilungsgruppen** in Microsoft 365 – Rollen werden in BeisnerINSIDE vergeben (später ggf. aus TiMaS-Abteilungen).
- Mails aus BeisnerINSIDE (z. B. Bestellvorschläge) nur über Exchange Online, nie automatisch an Lieferanten ohne menschliche Freigabe.

### Fileserver
- Papier-Lagerliste (Excel) und Papierpreise liegen auf dem Server-Laufwerk. Pfade nur in `.env`.

---

## 4. Technik und Architektur

| | |
|---|---|
| Framework | Laravel 13, PHP 8.3+ (im Container 8.4) |
| Oberfläche | Blade-Vorlagen, CSS in `public/css/beisner.css`, wenig JavaScript in `public/js/beisner.js`. **Kein** npm, Vite, Tailwind oder Frontend-Framework ohne Rückfrage |
| Datenbank | PostgreSQL 17 im Betrieb, SQLite lokal und in Tests |
| Betrieb | Debian 13 als VMware-VM bei BEISNER DRUCK, Docker Compose, Caddy, betreut von CSB, gesichert über die allgemeinen Backups |
| Code-Ablage | privates GitHub-Repository, Prüfung per GitHub Actions |

### Ordnung im Code
- Werkzeuge (Kacheln) sind Datensätze in `modules`, Bereiche in `config/beisner.php`.
- Neue fachliche Funktionen bekommen eigene Controller unter `app/Http/Controllers/<Bereich>/` und Vorlagen unter `resources/views/<bereich>/`.
- Fachlogik nicht in Controller und Views, sondern in Klassen unter `app/Support/` bzw. `app/Integrations/`.
- Neue Tabellen nur über Migrationen. **Migrationen, die auf dem Server gelaufen sind, nie mehr ändern** – stattdessen eine neue Migration.
- Symbole: `config/beisner-icons.php` (SVG-Pfade, 24×24, Linienstärke 1,7).

### Rechte
- Rollen in Tabelle `roles`, Freigaben je Werkzeug in `module_role`. Administration (`full_access`) sieht alles.
- Gates in `AppServiceProvider`: `admin`, `use-module`. Neue Rechte als eigenes Gate, nicht verstreut als `if`.
- Seiten eines Werkzeugs liegen unter `/werkzeuge/{key}/…` und werden mit `can:use-module` geschützt.

---

## 5. Datenschutz und Sicherheit

- Deutscher Datenschutz (DSGVO, BDSG) hat Vorrang vor Komfort. Kein Betriebsrat, aber **Mitarbeitende werden offen informiert**, bevor Funktionen mit ihren Daten starten.
- Datenschutzbeauftragter: externe Kanzlei, Kontakt über Sabine Frommann. **Vor dem ersten echten Datensatz** muss das Vorgehen abgestimmt sein.
- Zeit- und Leistungsdaten nie für versteckte Leistungskontrolle aufbereiten. Auswertungen über Personen nur, wenn ausdrücklich beauftragt und freigegeben.
- Protokolle (`audit_logs`, Laravel-Logs) ohne Inhalte aus Fremdsystemen; Aufbewahrung Protokoll 2 Jahre.
- KI: Claude läuft derzeit im Pro-Tarif. **Echte Kunden- oder Mitarbeiterdaten nicht in Claude**, bevor auf Team/Enterprise gewechselt und mit dem DSB abgestimmt ist. KI-Kompetenz der Nutzenden: Art. 4 EU-KI-Verordnung.
- Sicherheit: HTTPS, Sitzungen 8 Stunden, CSRF-Schutz bleibt an, Eingaben validieren, Links auf Desktop-Apps nur mit erlaubtem Protokoll (kein `javascript:`).
- Abhängigkeiten: `composer audit` muss sauber sein.

---

## 6. Gestaltung

- Aussehen aus BeisnerINSIDE 2.2: dunkle Menüleiste links, helle Arbeitsfläche, Blau `#3b5bdb` als Akzent, Dunkelmodus folgt dem System.
- Schriften Inter, Inter Tight, IBM Plex Mono – **lokal** in `public/fonts`.
- **App-Symbole:** jedes eigene Teilprojekt hat ein einheitliches Symbol (`public/icons/beisner-<name>.svg`, klein `-symbol.svg`): abgerundetes Quadrat, Farbverlauf, oben BEISNER, Mitte Liniensymbol, unten ein kurzes Wort in Versalien. Neue Teilprojekte bekommen ihr Symbol über `resources/app-icons/gen.py`.
- Logo `public/images/beisner-druck-logo.png`. Fußzeile: „© BEISNER DRUCK GmbH & Co. KG · Fortschritt und Leidenschaft seit 1924.“
- Sprache der Oberfläche: Deutsch, Anrede **du**, kurz und sachlich. Keine Anglizismen, wo es ein gutes deutsches Wort gibt.
- Leere Zustände erklären, was zu tun ist („Verknüpfung folgt“, „Noch keine Favoriten“).

---

## 7. Arbeitsweise

1. **Verstehen:** betroffene Dateien lesen, Aufgabe in 2–3 Sätzen zusammenfassen, bei Unklarheit fragen.
2. **Branch:** `feature/<kurz>`, `fix/<kurz>`, `docs/<kurz>`.
3. **Kleine Schritte**, Commit-Nachrichten auf Deutsch im Imperativ („Papierpreise-Kachel ergänzen“).
4. **Test** für jede neue Funktion in `tests/Feature/` – vor allem: Wer darf, wer darf nicht?
5. **Version und Änderungsliste** in `config/beisner.php` pflegen, wenn Mitarbeitende etwas merken.
6. **Doku** nachziehen: README, `docs/`, diese Datei, wenn sich Regeln ändern. Entscheidungen in [docs/entscheidungen.md](docs/entscheidungen.md).
7. **Pull Request** mit der Vorlage (`.github/pull_request_template.md`).

### Fertig ist eine Aufgabe, wenn
- [ ] `php artisan test` grün und `composer audit` ohne Befund
- [ ] Rechte serverseitig geprüft, Test für „darf nicht“ vorhanden
- [ ] Nur Testdaten, keine Zugangsdaten im Code
- [ ] Änderungen am Datenbestand protokolliert
- [ ] Oberfläche auf Deutsch, auf dem Handy benutzbar
- [ ] Doku und Änderungsliste aktuell
- [ ] PR-Beschreibung in einfacher Sprache: Was ändert sich für die Mitarbeitenden?

---

## 8. Specs, Baupläne, Testdaten

- **Vor jeder Funktion die Spec lesen** (`docs/specs/NN-*.md`). Die Spec ist maßgeblich; bei Widerspruch zur eigenen Idee: fragen.
- Regeln heißen R1, R2 … – im Code als Kommentar referenzieren (`// Spec 04 R2`).
- Jedes Prüfkriterium der Spec wird ein Test.
- Baupläne in `drafts/` mit Blueprint erzeugen, danach an CLAUDE.md anpassen. Blueprint ist als Dev-Paket freigegeben.
- Entwicklung und Tests mit `database/demo/` (`php artisan db:seed --class=DemoSeeder`). Die Testdaten nicht durch echte ersetzen.
- Aufgabenreihenfolge: `docs/aufgaben.md`. Freigegebene Pakete: `laravel-shift/blueprint` (dev), `laravel/socialite`, `socialiteproviders/microsoft-azure`.

## 9. Nicht tun

- Schreibend auf LECTOR, TiMaS oder Prinect zugreifen – auch nicht „nur zum Testen“.
- Die Testanmeldung (`BEISNER_TEST_LOGIN`) auf dem Server aktivieren.
- Neue Pakete (`composer require`) oder externe Dienste ohne Rückfrage – außer den in Abschnitt 8 freigegebenen.
- Tests, Protokollierung, CSRF oder Rechteprüfungen abschalten, um schneller fertig zu werden.
- Den JDF-Ausbau LECTOR ↔ Prinect, ein großes CRM-System oder automatische Bestellungen ohne Freigabe vorschlagen – diese Fragen sind entschieden.
- Bestehende Migrationen ändern, die schon auf dem Server liefen.

---

## 10. Begriffe

| Begriff | Bedeutung |
|---|---|
| MIS | Management-Informationssystem der Druckerei – hier LECTOR |
| JDF / JMF | Austauschformat der Druckbranche zwischen MIS und Workflow |
| VM | virtueller Server auf dem VMware-Host |
| Migration | Bauplan-Schritt für eine Datenbanktabelle |
| Gate | zentrale Rechte-Regel in Laravel |
| Seeder | Skript, das Startdaten einspielt |
| PR | Pull Request – Änderungsvorschlag, den Ole freigibt |
| Spec | Beschreibung einer Funktion in `docs/specs/` |
| Blueprint | Laravel-Werkzeug, das aus einer YAML-Datei Code erzeugt |
| Spiegel-Tabelle | lokale Kopie ausgewählter LECTOR-Daten, nur vom Abgleich beschrieben |
| Einzelrecht | Recht für eine Person, unabhängig von ihrer Rolle |
