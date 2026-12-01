# 06 – Bestellvorschlag Papier (Skizze)

| | |
|---|---|
| Teilprojekt | BeisnerPAPERSTOCK + BeisnerPAPERPRICES |
| Phase | 2 |
| Status | Skizze – Details nach 04/05 |

## Ziel
Aus Bestand, Mindestmenge und offenen Aufträgen einen **Vorschlag** machen, mit günstigstem Lieferanten. **Bestellt wird nie automatisch.**

## Ablauf
1. Lager-Excel lesen (nur lesen, Pfad aus `.env`), Mindestmengen je Sorte in BeisnerINSIDE pflegen.
2. Bedarf aus offenen LECTOR-Aufträgen (Material) addieren.
3. Unterdeckung → Vorschlag mit Menge; Preis aus Papierpreisen (Basispreis + Zuschläge, Fakturapreis je 100 kg).
4. Mensch prüft, ändert, gibt frei → Mailentwurf in Outlook an den Großhändler (kein automatischer Versand).
5. Alles protokolliert.

## Quelle in LECTOR
`BI_VORGANGPOS` hat je Position **Material**, Auflage, Format, Umfang und Produktionsstatus – Grundlage für den Papierbedarf offener Aufträge. Kalkulation: `KALBB_PAPIER`.

## Offene Fragen
- Mindestmengen: wer pflegt?
- Wo stehen Materialbedarfe in LECTOR?
