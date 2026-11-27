# Datenschutz in BeisnerINSIDE

Kurz: **Testdaten, bis alles abgestimmt ist. Danach nur so viele Daten wie nötig, nur für die, die sie brauchen, und nachvollziehbar.**

## Zuständigkeiten
- Datenschutzbeauftragter: externe Kanzlei. Kontakt über **Sabine Frommann**.
- Kein Betriebsrat. Die Belegschaft wird trotzdem **offen informiert**, bevor Funktionen mit ihren Daten starten.

## Stufen
| Stufe | Daten | Voraussetzung |
|---|---|---|
| Entwicklung | nur Testdaten | – |
| Testbetrieb | Benutzer mit Name und E-Mail | Abstimmung mit DSB, Verzeichnis der Verarbeitungstätigkeiten |
| Kunden- und Umsatzdaten (LECTOR) | Lesezugriff, Anzeige nach Rolle | wie oben + Rollen geprüft |
| Mitarbeiterdaten (TiMaS) | Anwesenheit, Zeiten | wie oben + Information der Belegschaft, Rollenmodell aus `integrationen.md` |
| KI mit echten Daten | z. B. BeisnerCRM in Claude | Wechsel auf Claude Team/Enterprise, AV-Vertrag, Abstimmung mit DSB |

## Grundsätze
- **Datensparsamkeit:** nur Felder abfragen, die eine Funktion braucht.
- **Zweckbindung:** Zeitdaten nicht für versteckte Leistungskontrolle.
- **Gesundheitsdaten:** Krankheitsgründe nie anzeigen oder speichern.
- **Aufbewahrung:** Protokoll 2 Jahre (automatisch gelöscht), Sitzungen 8 Stunden.
- **Ort:** alles auf dem eigenen Server in Buchholz; keine externen Schriften, CDNs oder Tracker.
- **Auskunft und Löschung:** Benutzer lassen sich deaktivieren und löschen; Protokolleinträge bleiben ohne Namen erhalten.

## Für das Verzeichnis der Verarbeitungstätigkeiten (Entwurf)
- Zweck: interne Plattform für Werkzeugzugang, Vertriebsauswertung, Zeitübersicht
- Betroffene: Beschäftigte, Ansprechpartner bei Kunden
- Datenkategorien: Name, E-Mail, Rolle, Anmeldezeitpunkt; später Kunden-/Umsatzdaten, Anwesenheit
- Empfänger: intern nach Rolle; Auftragsverarbeiter: CSB (Betrieb), ggf. Anthropic (KI)
- Löschfristen: siehe oben
- Technische Maßnahmen: HTTPS, Rechte serverseitig, Protokoll, Backup, Zugriff nur im Firmennetz/VPN
