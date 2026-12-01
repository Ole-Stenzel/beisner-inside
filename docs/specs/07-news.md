# 07 – BeisnerNEWS (Skizze)

| | |
|---|---|
| Teilprojekt | BeisnerNEWS |
| Phase | 2 |
| Status | Skizze 27.11.2026 |

## Ziel
Ein kurzer Branchenüberblick im Dashboard: morgens zum Einstieg, Aktualisierung mittags und gegen 16 Uhr. Themen: Wettbewerbe, Branchenerkenntnisse, Personalwechsel bei Lieferanten (Heidelberg, Canon, Digitaldruckhersteller), Papierpreise (Sappi, UPM, Fedrigoni u. a.).

## Quellen
- **Hauptquellen: print.de und Deutscher Drucker.**
- Außerdem: **EUWID** (Papier- und Zellstoffmarkt), **drupa**, Papierhersteller (Sappi, UPM, Fedrigoni, Burgo u. a.).
- **Beobachtung:** Wettbewerber und Druckereien aus den Druck&Medien Awards – nur Betriebe im Format 70×100 (Bogenoffset); Display- und Siebdruckbetriebe sind nicht relevant.
- Weitere Quellen nach Freigabe durch Ole.
- Das Instagram-Konto von BEISNER DRUCK bekommt **keine** Verbindung zu BeisnerNEWS.

## Darstellung
- Kleines Plugin auf der Startseite: **News-Slider mit Wischgeste** (wie in der n-tv-App), **5–8 verlinkte Meldungen** zum Anklicken.

## Technik (Vorschlag)
- Nur **öffentliche Newsfeeds (RSS)** oder Seiten, deren Nutzung erlaubt ist; Nutzungsbedingungen je Quelle prüfen.
- Abruf dreimal täglich (Laravel Scheduler: 7:00, 12:00, 16:00).
- Anzeige: Überschrift, Quelle, Datum, **Link zum Original**. Zusammenfassungen nur kurz und in eigenen Worten (KI, nach Freigabe) – keine Artikel übernehmen.
- Filter nach Themen per Schlagwortliste, pflegbar in der Verwaltung.

## Offene Fragen
- Bieten print.de und Deutscher Drucker RSS-Feeds? Gibt es Abo-Inhalte?
- KI-Zusammenfassung ja/nein (Kosten, Datenschutz unkritisch, aber Urheberrecht beachten)
