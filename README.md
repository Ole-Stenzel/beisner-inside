# BeisnerINSIDE

Die interne Plattform der **BEISNER DRUCK GmbH & Co. KG**: ein Dashboard, über das alle Mitarbeitenden ihre Werkzeuge erreichen – gefiltert nach ihrer Rolle.

Dieses Repository enthält die **Server-Version 3.0**, gebaut mit [Laravel](https://laravel.com). Sie übernimmt Aussehen und Funktionen der Browser-Version 2.2 und ergänzt, was nur ein Server leisten kann:

| | Version 2.2 (HTML-Datei) | Version 3.0 (Laravel, dieses Repository) |
|---|---|---|
| Rechte | blenden Kacheln im Menü aus | werden bei **jedem Aufruf auf dem Server geprüft** |
| Einstellungen | je Browser gespeichert | **zentral in der Datenbank**, für alle gleich |
| Favoriten | je Browser | je Benutzerkonto, auf jedem Rechner |
| Änderungen | nicht nachvollziehbar | **Protokoll**: wer hat wann was geändert |
| Anmeldung | keine | Testanmeldung, später **Microsoft-Konto** |

> **Stand:** Entwicklungsversion mit Testdaten. Die Microsoft-Anmeldung folgt nach Abstimmung mit CSB (siehe [docs/microsoft-login.md](docs/microsoft-login.md)).

---

## Was ist was? – Rundgang durch die Ordner

Laravel gibt eine feste Ordnung vor. Wer sie einmal kennt, findet sich in jedem Laravel-Projekt zurecht.

| Ordner / Datei | Was steckt drin | Vergleich aus dem Druckhaus |
|---|---|---|
| `routes/web.php` | **Alle Adressen** der Plattform und wer sie aufrufen darf | Der Laufzettel: welcher Auftrag wohin geht |
| `app/Http/Controllers/` | **Die Abläufe**: was passiert, wenn eine Seite aufgerufen oder ein Formular abgeschickt wird | Die Arbeitsvorbereitung |
| `app/Models/` | **Die Dinge**, mit denen gearbeitet wird: Benutzer, Rolle, Werkzeug, Protokolleintrag | Die Stammdaten im MIS |
| `resources/views/` | **Das Aussehen** der Seiten (Blade-Vorlagen = HTML mit Platzhaltern) | Das Layout / die Druckvorlage |
| `public/` | Was der Browser direkt lädt: CSS, Schriften, Logo | Das fertige Druckprodukt |
| `database/migrations/` | **Aufbau der Datenbank-Tabellen**, Schritt für Schritt | Der Bauplan des Lagers |
| `database/seeders/` | **Startdaten**: Werkzeuge, Rollen und Testbenutzer aus Version 2.2 | Die Erstbestückung |
| `config/beisner.php` | Version, Bereiche, Bausteine, Schalter für die Anmeldung | Die Maschineneinstellungen |
| `tests/` | **Prüfroutinen**: laufen automatisch bei jeder Änderung | Der Andruck vor dem Fortdruck |
| `.env` | Geheime Zugangsdaten des Servers – **liegt nie in GitHub** | Der Tresor |
| `docker-compose.yml`, `Dockerfile`, `docker/` | Wie die Plattform auf dem Debian-Server läuft | Die Aufstellung der Maschine |
| `CLAUDE.md` | Arbeitsregeln für Claude beim Programmieren | Die Arbeitsanweisung |
| `vendor/` | Laravel selbst und weitere Bibliotheken – entsteht mit `composer install`, liegt nicht in GitHub | Zugekaufte Komponenten |

**Ein Beispiel, wie alles zusammenspielt:** Jemand aus der Produktion klickt im Menü auf „LECTOR“.
1. `routes/web.php` kennt die Adresse `/werkzeuge/lector` und verlangt: angemeldet **und** Recht `use-module`.
2. Die Regel `use-module` steht in `app/Providers/AppServiceProvider.php` und fragt das Modell `User`: Darf seine Rolle dieses Werkzeug?
3. Nein → Fehlerseite „403 – Kein Zugriff“. Ja → `ModuleController` lädt die Daten und zeigt `resources/views/pages/module.blade.php`.

---

## Ausprobieren auf dem eigenen Rechner

**Am einfachsten unter Windows: [Laravel Herd](https://herd.laravel.com/windows)** (kostenlos). Herd bringt PHP und Composer mit.

1. Herd installieren und starten.
2. Dieses Repository in den Herd-Ordner legen (Standard: `%USERPROFILE%\Herd`), z. B. als `beisner-inside`.
3. Im Ordner eine Eingabeaufforderung öffnen und einmalig ausführen:
   ```
   composer run setup
   ```
   Das installiert Laravel, legt die Einstellungsdatei `.env` und eine Test-Datenbank an und spielt die Startdaten ein.
4. Im Browser öffnen: **http://beisner-inside.test**
5. Auf der Anmeldeseite einen Testbenutzer anklicken – z. B. „Beispiel Produktion“ – und schauen, was diese Rolle sieht.

Ohne Herd geht es mit PHP 8.3+ und Composer genauso; Schritt 4 ist dann `php artisan serve` und die Adresse **http://localhost:8000**.

**Prüfroutinen laufen lassen:** `composer test`

**Alles auf Anfang:** `php artisan migrate:fresh --seed`

---

## Auf dem Server (Debian 13, VMware, CSB)

Kurzfassung – Details in [docs/server.md](docs/server.md):

```bash
git clone <repository> beisner-inside && cd beisner-inside
cp .env.example .env        # Werte für den Server eintragen, BEISNER_TEST_LOGIN=false
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
```

---

## Wie Änderungen entstehen

1. Aufgabe wird als **Issue** in GitHub festgehalten.
2. Claude arbeitet auf einem eigenen **Branch** und nur mit Testdaten (Regeln: `CLAUDE.md`).
3. GitHub prüft automatisch: Tests und bekannte Sicherheitslücken (`.github/workflows/tests.yml`).
4. **Ole prüft den Pull Request und gibt frei.** Erst dann landet die Änderung in `main`.
5. CSB spielt die freigegebene Version auf den Server: erst Test-VM, dann Betrieb.

---

## Nächste Schritte

- [ ] Gespräch mit CSB auswerten: VM, Docker, HTTPS, Backup
- [ ] Microsoft-Anmeldung einbauen ([docs/microsoft-login.md](docs/microsoft-login.md))
- [ ] Links für BeisnerPAPERSTOCK und BeisnerPAPERPRICES eintragen, sobald sie auf dem Fileserver liegen
- [ ] Mitteilungen als eigene Funktion (Geschäftsleitung schreibt, alle lesen)
- [ ] Datenschutz-Abstimmung mit Sabine Frommann und der Kanzlei, **bevor** echte Mitarbeiterdaten eingetragen werden

© BEISNER DRUCK GmbH & Co. KG · Fortschritt und Leidenschaft seit 1924.
