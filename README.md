# BeisnerINSIDE

**Die interne Plattform der BEISNER DRUCK GmbH & Co. KG.**
Ein Dashboard, über das alle Mitarbeitenden ihre Werkzeuge erreichen – gefiltert nach ihrer Rolle. Schritt für Schritt kommen eigene Funktionen dazu, die Daten aus LECTOR, TiMaS und Prinect übersichtlich zeigen.

> **Stand 27.11.2026:** Entwicklungsversion 3.0 mit Testdaten. Der Server (Debian 13 auf VMware) steht ab 3.12.2026 bereit. Die Microsoft-Anmeldung folgt.

**Inhalt:** [Warum](#warum-beisnerinside) · [Projektrahmen](#projektrahmen) · [Wer macht was](#wer-macht-was) · [Aufbau](#so-ist-beisnerinside-aufgebaut) · [Fahrplan](#fahrplan) · [Ordner](#was-ist-was--rundgang-durch-die-ordner) · [Ausprobieren](#ausprobieren-auf-dem-eigenen-rechner) · [Server](#auf-dem-server) · [Arbeitsweise](#wie-änderungen-entstehen) · [Weitere Doku](#weitere-dokumentation)

---

## Warum BeisnerINSIDE?

- **Ein Einstieg für alles:** statt Lesezeichen, Desktop-Symbolen und Excel-Listen eine Startseite je Rolle.
- **Bessere Zahlen für den Vertrieb:** LECTOR liefert nur einfache Exporte. Mit dem Nur-Lesen-Zugang entstehen echte Auswertungen – der größte Hebel des Projekts.
- **Weniger Handarbeit:** Papierbestand, Papierpreise und Bestellvorschlag greifen ineinander; Zeiten und Aufträge werden sichtbar, wo man sie braucht.
- **Sauber und sicher:** Daten bleiben im Haus, Rechte werden zentral vergeben, jede Änderung ist nachvollziehbar.

---

## Projektrahmen

BeisnerINSIDE ist das Dach über mehreren Teilprojekten. Einige laufen schon als eigenständige Werkzeuge und werden hier nach und nach eingebunden.

| Teilprojekt | Wofür | Stand | Wie es in BeisnerINSIDE ankommt |
|---|---|---|---|
| **BeisnerDASHBOARD** | Startseite, Menü nach Rollen, Favoriten, Schnellstart | 2.2 im Browser · **3.0 = dieses Repository** | Kern der Plattform |
| **BeisnerPAPERSTOCK** | Papierlager durchsuchen: Gattung, Grammatur, Format, Großhändler, Datenblatt | Version 11, Paket fürs Firmennetz | Link, später Modul mit Bestellvorschlag |
| **BeisnerPAPERPRICES** | Einkaufspreise für Papier, Fakturapreis je 100 kg | 2.4 · Basispreise ab 16.10.2026, Gewichtsrechner | Kachel mit Schnellsuche |
| **BeisnerCRM** | Mini-CRM: Kunden, Kampagnen, Recherche vor Terminen | 2.1 | Kunden nur aus LECTOR, später eigenes Modul |
| **BeisnerTIME** | Zeiterfassung TiMaS anbinden | Konzept fertig, Lizenz offen | Anwesenheit, Tageszettel Vorstufe, Terminals Buchbinderei |
| **BeisnerPROMPT** | Werkbank für gute KI-Prompts | läuft | verlinkt unter KI-Werkzeuge |
| **BeisnerSOCIALMEDIA** | Texte für LinkedIn, Facebook, Instagram | läuft | verlinkt unter Kommunikation |
| **BeisnerNEWS** | Branchen-News kompakt, dreimal am Tag | Idee | geplante Kachel |
| **Prinect** | Auftrags- und Maschinenstatus aus Heidelberg Prinect | Fragen an Heidelberg offen | Link auf Lese-Ansicht, später Prinect API |

Bewusst **nicht** geplant: ein großes CRM-System, der Ausbau der JDF-Anbindung LECTOR ↔ Prinect, automatische Bestellungen ohne menschliche Freigabe.

---

## Wer macht was

| Wer | Aufgabe |
|---|---|
| **Ole** (Jan-Ole Stenzel, Vertriebsleitung, Prokura) | Auftraggeber, legt Prioritäten fest, **gibt jede Änderung frei** |
| **Externer Entwickler** | programmiert mit Ole zusammen, prüft Technik und Sicherheit |
| **Claude** | schreibt Code und Doku nach den Regeln in [CLAUDE.md](CLAUDE.md) |
| **Geschäftsführung** (Hauke und Helge BEISNER) | gibt Phasen und Budget frei |
| **Sabine Frommann** (Prokura) | Abstimmung mit der Datenschutz-Kanzlei |
| **CSB** | Server, Netz, Backup, Microsoft 365 |
| **CAI** (LECTOR), **P&S / m.e.g.** (TiMaS), **Heidelberg** (Prinect) | Hersteller der angebundenen Systeme |

---

## So ist BeisnerINSIDE aufgebaut

```
  Browser im Firmennetz  ──HTTPS──►  Debian-13-VM (VMware, CSB, gesichert)
                                      ┌───────────────────────────────────┐
                                      │  Caddy (Webserver, HTTPS)          │
                                      │  BeisnerINSIDE (Laravel, PHP)      │
                                      │  PostgreSQL (Rollen, Rechte, …)    │
                                      └──────────────┬────────────────────┘
                                                     │ nur lesen
                     ┌───────────────────┬───────────┴─────────┬────────────────────┐
                     ▼                   ▼                     ▼                    ▼
               LECTOR (SQL)        TiMaS (REST)          Prinect (PTR)        Fileserver
               Kunden, Umsätze     Anwesenheit           Auftragsstatus       Papier-Excel
                                                                              
  Anmeldung: Microsoft 365 (Entra ID, Zwei-Faktor)        Code: privates GitHub-Repository
```

Grundsätze: **nur lesen** aus den Fremdsystemen · **Rechte auf dem Server** · **Daten bleiben im Haus** · **jede Änderung protokolliert**.

---

## Fahrplan

| Phase | Zeitraum | Inhalt | Ergebnis |
|---|---|---|---|
| 0 · Klären | Nov – Dez 2026 | Server steht (3.12.), TiMaS-Lizenz und HTTPS, Fragen an Heidelberg | Zielbild |
| 1 · Fundament | Dez 2026 – Mär 2027 | Laravel-Version auf den Server, Microsoft-Login, Rollen, Papier-Werkzeuge verlinkt | Server-Version live |
| 2 · Daten | Apr – Jun 2027 | Vertriebsauswertungen aus LECTOR, BeisnerCRM mit LECTOR, Bestellvorschlag Papier | Daten angebunden |
| 3 · Zeiten | ab Jul 2027 | BeisnerTIME: Anwesenheit, Tageszettel Vorstufe, Terminals Buchbinderei, Schichtplan | Zeiten angebunden |

Die Zeiträume sind Schätzungen neben dem Tagesgeschäft.

---

## Was ist was? – Rundgang durch die Ordner

Laravel gibt eine feste Ordnung vor. Wer sie einmal kennt, findet sich in jedem Laravel-Projekt zurecht.

| Ordner / Datei | Was steckt drin | Vergleich aus dem Druckhaus |
|---|---|---|
| `routes/web.php` | **Alle Adressen** und wer sie aufrufen darf | Der Laufzettel |
| `app/Http/Controllers/` | **Die Abläufe** hinter jeder Seite und jedem Formular | Die Arbeitsvorbereitung |
| `app/Models/` | **Die Dinge**: Benutzer, Rolle, Werkzeug, Protokolleintrag | Die Stammdaten |
| `app/Support/` | Hilfsbausteine: Protokoll, persönliches Dashboard | Die Werkzeugkiste |
| `app/Integrations/` | *(folgt)* Lese-Anbindungen an LECTOR, TiMaS, Prinect | Die Schnittstellen zur Nachbarabteilung |
| `resources/views/` | **Das Aussehen** der Seiten (Blade = HTML mit Platzhaltern) | Die Druckvorlage |
| `public/` | CSS, Schriften, Logo – lädt der Browser direkt | Das fertige Produkt |
| `database/migrations/` | **Aufbau der Datenbank-Tabellen**, Schritt für Schritt | Der Bauplan des Lagers |
| `database/seeders/` | **Startdaten** aus Version 2.2 und Testbenutzer | Die Erstbestückung |
| `config/beisner.php` | Version, Bereiche, Bausteine, Schalter | Die Maschineneinstellungen |
| `tests/` | **Prüfroutinen** – laufen bei jeder Änderung | Der Andruck |
| `docs/specs/`, `drafts/` | **Beschreibungen und Baupläne** der nächsten Module | Die Auftragstasche |
| `.env` | Geheime Zugangsdaten – **nie in GitHub** | Der Tresor |
| `docker-compose.yml`, `Dockerfile`, `docker/` | Betrieb auf dem Server | Die Aufstellung der Maschine |
| `CLAUDE.md` | Arbeitsregeln für Claude | Die Arbeitsanweisung |
| `docs/` | Hintergründe: Anbindungen, Datenschutz, Entscheidungen, Server | Das Handbuch |
| `vendor/` | Laravel und weitere Bibliotheken – entsteht mit `composer install` | Zugekaufte Komponenten |

**Beispiel:** Jemand aus der Produktion klickt im Menü auf „LECTOR“.
1. `routes/web.php` kennt `/werkzeuge/lector` und verlangt: angemeldet **und** Recht `use-module`.
2. Die Regel steht in `app/Providers/AppServiceProvider.php` und fragt: Darf die Rolle dieses Werkzeug?
3. Nein → „Kein Zugriff“. Ja → `ModuleController` zeigt `resources/views/pages/module.blade.php`.

---

## Ausprobieren auf dem eigenen Rechner

**Windows, am einfachsten mit [Laravel Herd](https://herd.laravel.com/windows)** (kostenlos, bringt PHP und Composer mit):

1. Herd installieren und starten.
2. Repository in den Herd-Ordner legen (Standard `%USERPROFILE%\Herd`), Ordnername `beisner-inside`.
3. Im Ordner einmalig: `composer run setup`
4. Browser: **http://beisner-inside.test**
5. Testbenutzer anklicken, z. B. „Beispiel Produktion“, und vergleichen, was jede Rolle sieht.

Ohne Herd: PHP 8.3+ und Composer installieren, dann `composer run setup` und `php artisan serve` → **http://localhost:8000**.

| Befehl | Wirkung |
|---|---|
| `composer test` | alle Prüfroutinen ausführen |
| `php artisan migrate:fresh --seed` | Datenbank auf Anfang setzen |
| `php artisan route:list` | alle Adressen anzeigen |

---

## Auf dem Server

Debian 13 als VMware-VM bei BEISNER DRUCK, eingerichtet und gesichert von CSB. Einrichtung, HTTPS, Updates und Backup: **[docs/server.md](docs/server.md)**.

---

## Wie Änderungen entstehen

```
Idee/Aufgabe ──► Issue in GitHub ──► Branch ──► Code + Test ──► Pull Request ──► automatische Prüfung ──► Ole gibt frei ──► main ──► Test-VM ──► Betrieb
```

1. Jede Aufgabe ist ein **Issue** in GitHub mit kurzer Beschreibung: Was soll für wen besser werden?
2. Gearbeitet wird auf einem **Branch**, nur mit Testdaten.
3. GitHub prüft automatisch Tests und bekannte Sicherheitslücken.
4. **Ole prüft und gibt frei.** Die PR-Vorlage fragt die wichtigen Punkte ab.
5. Freigegebene Versionen kommen erst auf die Testumgebung, dann in den Betrieb.

**GitHub-Zugang:** Das Repository gehört BEISNER DRUCK. Empfehlung: eine GitHub-Organisation „beisner-druck“ mit Ole als Eigentümer, der Entwickler als Mitglied. So bleibt der Code beim Unternehmen, auch wenn sich Zuständigkeiten ändern.

---

## Weitere Dokumentation

| Dokument | Inhalt |
|---|---|
| [CLAUDE.md](CLAUDE.md) | Arbeitsregeln, Projektrahmen, Definition „fertig“ |
| [docs/integrationen.md](docs/integrationen.md) | LECTOR, TiMaS, Prinect, Microsoft 365, Fileserver – was geht, was nicht |
| [docs/datenschutz.md](docs/datenschutz.md) | Datenschutz-Fahrplan, Rollen, Aufbewahrung |
| [docs/entscheidungen.md](docs/entscheidungen.md) | Getroffene Entscheidungen mit Begründung |
| [docs/server.md](docs/server.md) | Betrieb, HTTPS, Updates, Backup |
| [docs/microsoft-login.md](docs/microsoft-login.md) | Plan für die Microsoft-Anmeldung |
| [docs/einstieg-entwicklung.md](docs/einstieg-entwicklung.md) | Erster Tag für neue Mitwirkende |
| [docs/aufgaben.md](docs/aufgaben.md) | **Aufgabenliste A0–A10 mit fertigen Aufträgen für Claude Code** |
| [docs/specs/](docs/specs/) | Beschreibung jeder Funktion: Ziel, Rechte, Daten, Seiten, Regeln, Prüfkriterien |
| [drafts/](drafts/) | Baupläne im Blueprint-Format – Laravel erzeugt daraus das Grundgerüst eines Moduls |
| [database/demo/](database/demo/) | Testdaten-Welt: 150 erfundene Kunden mit Umsätzen 2021–2026 |
| [docs/lector-schema/](docs/lector-schema/) | Abfrage für CSB: nur Aufbau der LECTOR-Datenbank, keine Inhalte |
| [docs/crm-felder.md](docs/crm-felder.md) | Standardspalten für die Kundenlisten, Vorlage `crm-vorlage.csv` |

© BEISNER DRUCK GmbH & Co. KG · Fortschritt und Leidenschaft seit 1924.
