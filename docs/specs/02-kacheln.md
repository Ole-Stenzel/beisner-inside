# 02 – Kacheln: Papierlager, Papierpreise, Prinect

| | |
|---|---|
| Teilprojekt | BeisnerDASHBOARD, BeisnerPAPERSTOCK, BeisnerPAPERPRICES, Prinect |
| Phase | 1 |
| Bauplan | keiner nötig – Datenpflege + kleine Erweiterung |
| Status | Entwurf 27.11.2026 |

## Ziel
Die drei Werkzeuge sofort aus BeisnerINSIDE erreichbar machen – ohne Programmierung an den Werkzeugen selbst.

## Umsetzung
1. **Papierlager** (`papier`): Web-Link auf die Papierlager-Seite im Firmennetz (Pfad/Adresse von CSB).
2. **Papierpreise** (`papierpreise`): Web-Link auf `Papierpreise.html`. Zusätzlich eine **Schnellsuche direkt in der Kachel**: Suchfeld + Menge + Einheit → öffnet `Papierpreise.html?q=…&menge=…&einheit=bogen` (**Bogen zuerst**, kg ist selten). Parameter laut Anleitung: `q, menge, einheit (kg, t, bogen, pal), g, format, lieferant, tab`.
3. **Prinect Workflow** (`prinect`): Link auf die Lese-Ansicht des Prinect Cockpits (Adresse/Start von PTR klären). Freigabe nur für Rollen Produktion, Arbeitsvorbereitung/Vorstufe, Geschäftsführung.

## Technik
- Neues Feld `modules.quick_search` (json, optional): Beschreibung der Schnellsuche (Feldnamen, Einheiten). Die Kachel zeigt dann ein kleines Formular, das per GET auf `url` mit den Parametern springt.
- Werte über die Verwaltung pflegbar; Seeder-Werte nur als Platzhalter.

## Prüfkriterien
- [ ] Kachel Papierpreise mit Schnellsuche erzeugt die richtige Adresse
- [ ] Produktion sieht Prinect, Vertrieb nicht (sofern so freigegeben)

## Offene Fragen
- Endgültige Adressen der beiden Papier-Werkzeuge auf dem Fileserver bzw. dem kleinen Papierlager-Server (Port 8080)
- Startadresse der Prinect-Lese-Ansicht
