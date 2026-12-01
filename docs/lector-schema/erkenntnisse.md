# LECTOR – Erkenntnisse aus den Strukturabfragen (Stand 01.12.2026)

Quelle: Abfragen von Ole mit dem Nur-Lesen-Zugang (Dateien `Abfrage1`, `Abfrage2`, `A3`–`A5` im Ordner `LECTOR`). Ausgewertet wurden **Struktur, Schlüssellisten und Zählungen** – keine Kundeninhalte. Umsatzsummen aus `A3` werden hier bewusst **nicht** wiedergegeben.

## 1. Die Datenbank
| | |
|---|---|
| System | **Microsoft SQL Server** (Schema `dbo`, Funktionen `IsNull`, `DateName`) → Laravel-Treiber `sqlsrv`, im Container Microsoft-ODBC-Treiber + `pdo_sqlsrv` |
| Umfang | **734 Tabellen, 460 Sichten (Views), 21.027 Spalten** |
| Beziehungen | nur **38 deklarierte Fremdschlüssel** (fast nur Kalkulation `KALBB_*`) – alles andere über Namenskonvention `…ID` → Joins selbst festlegen |
| Mandant | Spalte `MANDANTID` in Kunden, Vorgängen, Belegen → immer auf den eigenen Mandanten filtern |

## 2. Fertige Auswertungs-Sichten von LECTOR nutzen
LECTOR bringt eigene **BI-Sichten** mit. Sie sind die bevorzugte Lesequelle – stabiler als Rohtabellen und schon mit LECTORs eigener Logik (Stornos raus, Gutschriften negativ).

| Sicht | Inhalt | Für |
|---|---|---|
| `BI_KUNDEN` | Kunde mit Nr., Gruppe, Mandant, Adresse, PLZ-Gebiete, **Vertreter**, **Branche**, Land | Kundenspiegel (Spec 04/05) |
| `BI_UMSATZ` | Belege je Kunde: Datum, Jahr/Monat/Quartal, Netto/Brutto/Steuer, Status, Vorgang – **Stornos ausgeschlossen, Gutschriften negativ** | Umsatzspiegel (Spec 04) |
| `BI_VORGANG` | Vorgang/Auftrag mit Sachbearbeiter, **Hauptprovisionsempfänger (= Vertreter 3)**, Auftragsdatum, Volumen, Liefer- und Rechnungsstatus | Aufträge, Angebotsquote |
| `BI_VORGANGPOS` | Positionen: Produkttyp, **Druckproduktgruppe**, Auflage, Umfang, Format, **Material**, Erlöse | Produktgruppen, Papierbedarf (Spec 06) |
| `BI_KUNDEN_STATISTIK` | je Kunde und Jahr: Anfragen, Aufträge, Differenz, Rechnungen, Mahnungen, Umsatz | **Angebot → Auftrag**-Quote |
| `STATISTIK_KUNDEN_UMSATZVERAENDERUNG` (+ `_LETZTEN5JAHRE`) | Umsatz, Vorjahr, Änderung in % je Kunde | Warnliste (Gegenprobe) |
| `STATISTIK_KUNDEN_AKTIVITAET`, `…_UMSAETZE_JAHRESSTATISTIK` | Kundenaktivität, Jahresumsätze | Kundenblatt |
| `REPORTS_PRODUKTGRUPPEN_STATISTIK` | Umsatz nach Produktgruppe | Produktgruppen-Auswertung |

## 3. Umsatz richtig zählen
- Tabelle `RWREAUSG` (Rechnungsausgang), Datum `BELEGDATUM`, Betrag `NETTOBETRAG`.
- **Belegart:** `A` = Rechnung (Faktor +1), `G` = Gutschrift (Faktor −1), `E` (Faktor +1, im Zeitraum nicht vorhanden).
- **Status:** `BE` bezahlt · `OP` offen · `OP/TZ` teilgezahlt · `BG` Gutschrift bezahlt · `OG` / `OG/TZ` Gutschrift offen · **`ST` storniert → immer ausschließen**.
- Regel für BeisnerINSIDE: **Umsatz = Summe Netto aus `BI_UMSATZ`** (enthält bereits beide Regeln). Daten ab 2022 vorhanden.

## 4. Vertreter – welche Zuordnung gilt?
| Feld | Bedeutung | Befüllt (Aufträge 2022–2026) |
|---|---|---|
| `KUNDEN.VERTRETERID` | Vertreter im Kundenstamm | fast immer |
| `VGBASE.VERTRETERID3` | **Hauptprovisionsempfänger** des Vorgangs (so nennt es LECTOR in `BI_VORGANG`) | rund **98 %** |
| `VGBASE.VERTRETERID2` | zweiter Provisionsempfänger | rund 3 % |
| `VGBASE.VERTRETERID1` | dritter Provisionsempfänger | praktisch nie |
| `VGBASE.SACHBEARBEITERID` | Innendienst (`SECBENUTZER`) | immer |

Vertreter 3 und Kunden-Vertreter stimmen **zunehmend überein: rund 70 % (2022) bis rund 93 % (2026)**.
**Vorschlag:** Kundensicht (wer betreut?) nach `KUNDEN.VERTRETERID`; Leistung je Vertreter (wer hat verkauft?) nach `VERTRETERID3` des Vorgangs, Rechnung → Vorgang über `RWREAUSG.VORGANGID`. **Entscheidung durch Ole/GF offen.**

## 5. Kunden, Ansprechpartner, Interessenten, Kontakte
| Tabelle/Sicht | Inhalt | Hinweis |
|---|---|---|
| `KUNDEN` (141 Spalten) | Stamm: Name, Adresse, KDNR, DEBNR, Vertreter, Branche, Gruppe, `CREATED`, `LASTUPDATED` | `LASTUPDATED` für schnellen Abgleich |
| `ANSPRECHPARTNER` (+ Sicht `ANSPRECHPARTNER_KUNDEN`) | Personen zu Kunden, Interessenten, Lieferanten über `ORG`/`ORGID`; `HAUPTANSPRECHPARTNER`, `POSITION`, `DEACTIVATED` | nur Kunden-/Interessenten-Ansprechpartner spiegeln |
| `INTERESSENTEN` (+ `LCINTERESSENTEN`) | eigene Tabelle mit Vertreter, Branche, Sachbearbeiter | **hier legt der Vertrieb Interessenten an** – BeisnerCRM liest sie mit |
| `INFOKONTAKTE` (+ Arten, Betreff, Status) | Kontaktprotokoll in LECTOR mit `WIEDERVORLAGETERMIN`, Bezug zu Vorgang | prüfen, ob genutzt; BeisnerCRM kann es **lesen**, Besuchsberichte bleiben in BeisnerINSIDE |
| `ECRM*` (16 Tabellen) | Versuchslandschaft von EFI (früherer Eigentümer von LECTOR), nie umgesetzt, nie aktivierbar | **ignorieren** – nicht lesen, nicht spiegeln (geklärt 01.12.2026) |
| `BRANCHEN`, `KUNDENGRUPPEN`, `VERTRETER` | Schlüssel | in Spiegel übernehmen |

## 6. Schlüssellisten (A4)
| Liste | Einträge | Beispiele / Nutzen |
|---|---|---|
| `PRODUKTGRUPPEN` | 30 | Plakate, Digital Broschur, Einzelblatt, Blocks … → **Produktgruppen-Auswertung** |
| `PRODPHASEN` | 10 | Vorstufe, Druckvorstufe, Druck, Verarbeitung, Endverarbeitung, Verpackung, Versand → Tageszettel, Planung |
| `VGSTATUSLISTE` | 24 | offen, zurückgestellt, abgeschlossen, (teil)geschrieben, (teil)bestellt, (teil)geliefert |
| `VGPRODUKTTYPEN` | 11 | Druckprodukt, Material, Fremdkosten, Text … |
| `ERLOESGRUPPEN` | 14 | Erlöse 19 %, 7 %, EU, Ausland … |
| `SACHKONTEN` | 138 | Buchhaltung – **nicht** spiegeln |

## 7. Niemals lesen oder spiegeln
- `KUNDEN`: `BANKVERBINDUNG`, `KONTONUMMER`, `BANKLEITZAHL`, `KREDITLIMIT`, `ZAHLUNGSMORAL`, `MAHNUNGEN`
- `ANSPRECHPARTNER`: `GEBURTSTAG`, `ws_LoginPass`, `ws_pin`, `ws_Login`
- `SECBENUTZER.KENNWORT`, `VERTRETER`-Bankdaten, alle `PERSONAL*`-Tabellen
- `PROVBUCHUNGEN` / `PROVSYS_*` (Provisionen) – höchstens später, nur Geschäftsführung, nach Freigabe
- Mahnungen (`STATISTIK_KUNDEN_MAHNUNGEN`) – nicht für den Vertrieb

## 8. Offene Fragen
1. Vertreter-Zuordnung für Leistungsauswertungen: Kunden-Vertreter oder Vertreter 3? (Abschnitt 4)
2. Welche `MANDANTID` ist BEISNER DRUCK – gibt es weitere Mandanten?
3. Werden `INFOKONTAKTE` genutzt? (eCRM: geklärt – Altlast, ignorieren)
4. Welche Anfragen zählen als Angebot (`VGBASE.TYPID = 1`)? Gegenprobe mit einem bekannten Kunden.
5. Ab wann sollen Umsätze gelten (Daten ab 2022)?
