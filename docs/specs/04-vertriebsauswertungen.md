# 04 – Vertriebsauswertungen aus LECTOR

| | |
|---|---|
| Teilprojekt | BeisnerINSIDE / Vertrieb |
| Phase | 2 (Entwicklung mit Testdaten sofort möglich) |
| Bauplan | `drafts/04-lector-spiegel.yaml` |
| Status | Entwurf, ergänzt 01.12.2026 – Zuordnung: [../lector-schema/mapping.md](../lector-schema/mapping.md) |

## Ziel
LECTOR liefert nur einfache Exporte. Der Vertrieb und die Geschäftsführung bekommen auf Knopfdruck: Wer kauft mehr, wer weniger, wer gar nicht mehr – je Kunde, Vertreter und Zeitraum. **Der größte Hebel des Projekts.**

## Grundprinzip: lesen, spiegeln, auswerten
```
LECTOR (SQL, nur lesen) ──► lector:sync (alle 15 Min. Kunden, nachts Umsätze) ──► Spiegel-Tabellen in BeisnerINSIDE ──► Auswertungen
```
- Auswertungen fragen **nie direkt** LECTOR ab, sondern die Spiegel-Tabellen – schnell und ohne LECTOR zu belasten.
- Nur die Felder, die gebraucht werden. Umsätze **verdichtet je Kunde und Monat**, keine einzelnen Rechnungen.
- Die Übersetzung LECTOR-Feld → Spiegel-Feld steht an **einer** Stelle: `app/Integrations/Lector/Mapping.php` (Vorlage: `docs/lector-schema/`).

## Quelle in LECTOR (Stand 01.12.2026)
- Kunden aus `BI_KUNDEN`, Umsätze aus `BI_UMSATZ` (Stornos raus, Gutschriften negativ), Aufträge aus `BI_VORGANG`, Positionen aus `BI_VORGANGPOS`.
- Daten ab 2022. Vertreter: Kundenstamm (`VERTRETERID`) für die Kundensicht, **Vertreter 3** (Hauptprovisionsempfänger) für die Leistung je Vertreter – **Entscheidung offen**.
- Zusätzlich möglich und gewünscht: **Angebot → Auftrag** (Quote je Vertreter/Kunde, aus `BI_KUNDEN_STATISTIK` bzw. `BI_VORGANG`) und **Umsatz je Produktgruppe** (`PRODUKTGRUPPEN`, 30 Gruppen).

## Wer darf was
| | sieht |
|---|---|
| Geschäftsführung, Administration | alles |
| Einzelrecht `vertrieb.alle_kunden` | alles |
| Rolle Vertrieb | **nur eigene Kunden** (Vertreterkennung des Benutzers) |
| andere Rollen | nichts |

## Daten
**lector_customers** (Spiegel, nur durch Sync beschrieben)
| Feld | Typ | Bedeutung |
|---|---|---|
| lector_id | string, eindeutig | Schlüssel in LECTOR |
| number | string | Kundennummer |
| name | string | Firmenname |
| zip, city, country | string | Ort |
| industry | string, optional | Branche |
| rep_code | string | Vertreterkennung |
| status | string | aktiv / gesperrt / Interessent (wie LECTOR) |
| first_order_at, last_order_at | date | erster/letzter Auftrag |
| lector_updated_at | datetime | Änderungszeit in LECTOR |
| synced_at | datetime | letzter Abgleich |

**lector_revenues** (Spiegel, Monatssummen)
| Feld | Typ | Bedeutung |
|---|---|---|
| lector_customer_id | → lector_customers | |
| year, month | int | Zeitraum |
| revenue_net | decimal 12,2 | Netto-Umsatz in € |
| order_count | int | Anzahl Aufträge |
| rep_code | string | Vertreter zum Zeitpunkt |

**users.rep_code** – Vertreterkennung, in der Verwaltung pflegbar.

## Seiten
| Adresse | Inhalt |
|---|---|
| `/vertrieb` | Übersicht: Umsatz lfd. Jahr vs. Vorjahr gleicher Zeitraum, Top 10 Kunden, Anzahl Neukunden, Warnliste |
| `/vertrieb/kunden` | Tabelle aller Kunden: Umsatz Jahr, Vorjahr, Veränderung %, letzter Auftrag; Suche, Filter (Vertreter, Ort, Branche, Status), Sortierung |
| `/vertrieb/kunden/{nr}` | Kundenblatt: Umsatz je Jahr (Balken), je Monat (12 Monate), Kennzahlen; später Besuchsberichte aus 05 |
| `/vertrieb/warnliste` | **Rückgang** (> 20 % unter Vorjahr), **eingeschlafen** (kein Auftrag seit 12 Monaten, vorher Kunde), **neu** (erster Auftrag in 12 Monaten) |
| `/vertrieb/abc` | ABC-Analyse: A = Kunden mit 80 % des Umsatzes, B = nächste 15 %, C = Rest |
| `/vertrieb/vertreter` | Umsatz je Vertreter (nur mit Recht) |
| `/vertrieb/angebote` | Anfragen/Angebote vs. Aufträge, Quote je Vertreter und Monat |
| `/vertrieb/produktgruppen` | Umsatz und Aufträge je Produktgruppe, Jahr vs. Vorjahr |
| Export | jede Tabelle als Excel/CSV (nur, was man sehen darf) |

## Regeln
- R1 Vergleiche immer **gleicher Zeitraum** (Jan bis aktueller Monat vs. Vorjahr Jan bis aktueller Monat).
- R2 Vertrieb sieht nur Kunden mit eigenem `rep_code` – auch im Export, auch über die Adresse.
- R3 Sync schreibt nur Spiegel-Tabellen; ein Fehler im Sync lässt die alten Daten stehen und meldet sich im Protokoll und auf der Seite („Stand: …“).
- R4 Jede Seite zeigt „Datenstand LECTOR: <Zeitpunkt>“.
- R5 Beträge deutsch formatiert (1.234,56 €), Prozente mit einer Nachkommastelle.
- R6 Export wird protokolliert (wer, welche Liste, Anzahl Zeilen).

## Prüfkriterien (mit Testdaten aus `database/demo/`)
- [ ] Vertrieb V2 sieht keine Kunden von V1 – auch nicht per Adresse oder Export
- [ ] Warnliste enthält einen Kunden mit −30 % und keinen mit −10 %
- [ ] ABC-Summe = 100 %
- [ ] Zeitraumvergleich bei Stichtag 15.03. vergleicht Jan–Mär mit Jan–Mär Vorjahr
- [ ] Sync-Fehler → alte Daten bleiben, Hinweis erscheint

## Nicht Teil dieser Funktion
Deckungsbeiträge, Kalkulationsdaten, einzelne Rechnungen, Schreiben in LECTOR.

## Offene Fragen
- Vertreter-Zuordnung: Kundenstamm oder Vertreter 3? (siehe `docs/lector-schema/erkenntnisse.md`)
- Eigene `MANDANTID`, weitere Mandanten?
- Umsatz = fakturiert netto aus `BI_UMSATZ` (Vorschlag); Auftragseingang zusätzlich aus `BI_VORGANG.AuftragVolumen`?
