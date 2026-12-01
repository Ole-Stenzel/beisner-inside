# Entscheidungen

Was entschieden ist, mit Grund. Neue Entscheidungen oben anfügen. Claude schlägt Entschiedenes nicht erneut vor.

| Datum | Entscheidung | Grund |
|---|---|---|
| 27.11.2026 | Server: **Debian 13 als VMware-VM**, betreut von CSB, gesichert über die allgemeinen Backups; bereit bis 3.12.2026 | VMware läuft für alle Server; CSB setzt Debian 13 selbst ein und spielt Updates ein |
| 27.11.2026 | **Laravel** für Dashboard und Grundstruktur | verbreitet, gut dokumentiert, Rechte, Datenbank und Anmeldung eingebaut |
| 27.11.2026 | **Kein Ausbau der JDF-Stufe** LECTOR ↔ Prinect | zu teuer und aufwändig, LECTOR ist der Engpass |
| 27.11.2026 | Prinect nur über **Lese-Ansicht**, später **Prinect API**; kein Datenbankzugriff | Support und Update-Sicherheit |
| 27.11.2026 | Externer Entwickler arbeitet mit; eigener GitHub-Zugang | gemeinsame Entwicklung ab Dezember |
| 26.11.2026 | **BeisnerCRM** statt großem CRM-System; Kunden nur aus LECTOR, Interessenten in LECTOR | eine Datenquelle, keine doppelte Pflege |
| 26.11.2026 | **TiMaS nur lesen**, Sichtbarkeit nach Rolle in BeisnerINSIDE | Mitarbeiterdaten schützen |
| 26.11.2026 | Rollen in BeisnerINSIDE, nicht aus Microsoft-Gruppen | keine Abteilungsgruppen in Microsoft 365 |
| 26.11.2026 | **Claude Pro** zunächst, Wechsel auf Team bei echten Daten | Kosten erst bei Bedarf |
| 26.11.2026 | **Datenschutzbeauftragter** erst vor echten Daten einbinden | bis dahin nur Testumgebung |
| 26.11.2026 | **Anmeldung über Microsoft 365** mit Zwei-Faktor | alle haben ein Konto, kein weiteres Passwort |
| 26.11.2026 | Code in **GitHub**, jede Änderung per Pull Request, Ole gibt frei | Nachvollziehbarkeit, Vier-Augen-Prinzip |
| 26.11.2026 | Bestellungen **nie automatisch**, immer nach Freigabe | bewusste Entscheidung bleibt beim Menschen |
| 01.12.2026 | **eCRM-Tabellen in LECTOR ignorieren** | Versuchslandschaft von EFI, nie umgesetzt und nie aktivierbar |
