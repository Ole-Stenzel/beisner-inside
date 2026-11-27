# Erster Tag: Einstieg für Mitwirkende

1. **Lesen (30 Minuten):** [README.md](../README.md) → [CLAUDE.md](../CLAUDE.md) → [entscheidungen.md](entscheidungen.md) → [integrationen.md](integrationen.md).
2. **Lokal starten:** Laravel Herd oder PHP 8.3+ mit Composer, dann `composer run setup`, `php artisan serve`.
3. **Durchklicken:** mit den drei Testbenutzern anmelden und vergleichen, was jede Rolle sieht. Als „Jan-Ole Stenzel“ unter *Benutzer & Rechte* ein Recht ändern und im *Protokoll* nachsehen.
4. **Tests laufen lassen:** `composer test` – alles muss grün sein.
5. **Aufgaben** stehen in [aufgaben.md](aufgaben.md) – mit A0 beginnen. `scripts/issues-anlegen.sh` legt sie als GitHub-Issues an.

## Mit Claude arbeiten
- Claude Code im Projektordner starten; Claude liest `CLAUDE.md` automatisch.
- Aufgaben klein schneiden: „Kachel X ergänzen und Test dafür schreiben“ statt „CRM bauen“.
- Vorschläge von Claude prüfen, bevor sie committed werden – besonders bei Rechten, Datenbank und Anbindungen.

## Zugänge
| Was | Wer richtet ein |
|---|---|
| GitHub-Repository (privat, Eigentum BEISNER DRUCK) | Entwickler mit Ole |
| VM (SSH/VPN) | CSB |
| `.env` auf dem Server | Ole / CSB – nie per Mail oder Chat verschicken |
| LECTOR-, TiMaS-, Prinect-Zugänge | erst, wenn die jeweilige Phase startet |

## Offene erste Aufgaben (Vorschlag)
- [ ] Kachel „Prinect Workflow“ auf die Lese-Ansicht des Cockpits verlinken
- [ ] Kacheln für BeisnerPAPERSTOCK und BeisnerPAPERPRICES (mit Schnellsuche-Parametern `?q=…&menge=…`)
- [ ] Mitteilungen als Funktion: Administration schreibt, alle lesen
- [ ] Microsoft-Anmeldung nach [microsoft-login.md](microsoft-login.md)
- [ ] `app/Integrations/Lector/` mit Lese-Client und Beispieldaten für Tests
- [ ] Kachel BeisnerNEWS (Konzept mit Ole klären)
