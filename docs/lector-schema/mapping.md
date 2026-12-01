# Zuordnung LECTOR → BeisnerINSIDE (Entwurf 01.12.2026)

Grundlage: [erkenntnisse.md](erkenntnisse.md). Wird in `app/Integrations/Lector/Mapping.php` umgesetzt (Aufgabe A6). Alle Abfragen nur `SELECT`, gefiltert auf den eigenen Mandanten.

## Kunden → `lector_customers` (alle 15 Minuten, geänderte seit letztem Lauf)
| BeisnerINSIDE | Quelle | Bemerkung |
|---|---|---|
| lector_id | `BI_KUNDEN.ID` | |
| number | `BI_KUNDEN.KundenNr` | |
| name | `BI_KUNDEN.Name` | |
| zip, city | `BI_KUNDEN.ADR_Plz`, `ADR_Ort` | |
| country | `BI_KUNDEN.LandKurz` | |
| industry | `BI_KUNDEN.Branche` | |
| group | `BI_KUNDEN.Gruppe` | neues Feld |
| rep_code | `BI_KUNDEN.VertreterID` → `VERTRETER.NUMMER` | Kürzel/Nummer prüfen |
| lector_updated_at | `KUNDEN.LASTUPDATED` | für Teilabgleich |

## Umsätze → `lector_revenues` (nachts, Monatssummen)
`SELECT KundenID, Jahr, Monat, SUM(Netto) AS revenue_net, COUNT(DISTINCT VorgangID) AS order_count FROM BI_UMSATZ WHERE Jahr >= 2022 GROUP BY KundenID, Jahr, Monat`
| BeisnerINSIDE | Quelle |
|---|---|
| lector_customer_id | `BI_UMSATZ.KundenID` |
| year, month | `Jahr`, `Monat` |
| revenue_net | `SUM(Netto)` – Stornos raus, Gutschriften negativ (macht die Sicht) |
| order_count | `COUNT(DISTINCT VorgangID)` |
| rep_code | über `VorgangID` → `BI_VORGANG.HauptProvisionsEmpfaengerID` (Vertreter 3) |

## Ansprechpartner → `lector_contacts` (alle 15 Minuten)
| BeisnerINSIDE | Quelle |
|---|---|
| lector_id | `ANSPRECHPARTNER_KUNDEN.ID` |
| lector_customer_id | `ANSPRECHPARTNER_KUNDEN.KundenId` |
| salutation, title, first_name, last_name | `ANREDE`, `TITEL`, `VORNAME`, `NAME` |
| department | `ABTEILUNG` |
| position | `ANSPRECHPARTNER.POSITION` |
| phone, mobile, email | `TELEFON`, `MOBILTEL`, `EMAIL` |
| is_main (neu) | `HAUPTANSPRECHPARTNER` |
| active | `NOT ANSPRECHPARTNER.DEACTIVATED` |
**Nicht:** `GEBURTSTAG`, `ws_*`.

## Neu: Aufträge/Angebote → `lector_orders` (nachts, für Angebotsquote und Produktgruppen)
| BeisnerINSIDE | Quelle |
|---|---|
| lector_id | `BI_VORGANG.ID` |
| lector_customer_id | `BI_VORGANG.KundenID` |
| created_on | `BI_VORGANG.Datum` |
| ordered_on | `BI_VORGANG.Auftrag_Datum` (leer = nur Anfrage/Angebot) |
| rep_code | `HauptProvisionsEmpfaengerID` → Vertreter |
| clerk | `Sachbearbeiter` |
| volume | `AuftragVolumen` |
| status | `GesamtStatus` |
| product_group | aus `BI_VORGANGPOS.DruckProdukGruppe` (Hauptposition) |

## Neu: Interessenten → `lector_prospects` (alle 15 Minuten, für BeisnerCRM)
`INTERESSENTEN`: `ID`, `NAME`, `AORT`, `BrancheID`, `VERTRETERID`, `SachbearbeiterID`, `CREATED`, `LASTUPDATED`.

## Schlüssel (täglich)
`VERTRETER` (`ID`, `NAME`, `NUMMER`), `BRANCHEN`, `KUNDENGRUPPEN`, Schlüsselliste `PRODUKTGRUPPEN`, `VGSTATUSLISTE`.
