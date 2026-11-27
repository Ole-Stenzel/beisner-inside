# Zuordnung LECTOR → BeisnerINSIDE

Wird ausgefüllt, sobald `lector_spalten.csv` vorliegt. Danach entsteht daraus `app/Integrations/Lector/Mapping.php`.

## Kunden → `lector_customers`
| BeisnerINSIDE | Bedeutung | LECTOR Tabelle.Spalte | Bemerkung |
|---|---|---|---|
| lector_id | eindeutiger Schlüssel | | |
| number | Kundennummer | | |
| name | Firmenname | | ggf. Name1 + Name2 |
| zip / city / country | PLZ, Ort, Land | | |
| industry | Branche | | falls vorhanden |
| rep_code | Vertreter | | Kürzel oder Nummer? |
| status | aktiv / gesperrt / Interessent | | Interessentendatenbank getrennt? |
| lector_updated_at | letzte Änderung | | für schnellen Abgleich |

## Ansprechpartner → `lector_contacts`
| BeisnerINSIDE | Bedeutung | LECTOR Tabelle.Spalte | Bemerkung |
|---|---|---|---|
| lector_id | Schlüssel | | |
| lector_customer_id | gehört zu Kunde | | |
| salutation, title, first_name, last_name | Anrede, Titel, Vorname, Name | | |
| position, department | Funktion, Abteilung | | |
| phone, mobile, email | Kontakt | | |
| active | aktiv | | |

## Umsätze → `lector_revenues` (Monatssummen)
| BeisnerINSIDE | Bedeutung | LECTOR Tabelle.Spalte | Bemerkung |
|---|---|---|---|
| Kunde | | | |
| Datum | Rechnungs- oder Auftragsdatum? | | Vorschlag: Rechnungsdatum |
| revenue_net | Netto-Betrag | | Gutschriften abziehen |
| order_count | Anzahl Aufträge | | |
| rep_code | Vertreter zum Zeitpunkt | | |

## Später (Bestellvorschlag)
| Bedeutung | LECTOR Tabelle.Spalte |
|---|---|
| offene Aufträge mit Papierbedarf | |
| Materialnummer / Papiersorte | |
