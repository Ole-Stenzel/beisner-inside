# App-Symbole erzeugen

`python3 gen.py` erzeugt aus `gen.py` (Symbole, Farben, Wörter) die SVG-Dateien – Schrift wird in Pfade umgewandelt, damit die Symbole überall gleich aussehen.
Benötigt: Python 3 mit `fonttools`. PNG/ICO entstehen aus den SVGs (z. B. per Browser-Screenshot oder Inkscape).

Neues Teilprojekt: in `APPS` eine Zeile ergänzen (Schlüssel, Wort ≤ 8 Buchstaben, Name, zwei Farben) und in `G` ein Liniensymbol (24er-Raster). Fertige Dateien nach `public/icons/` kopieren.
Gestaltungsregeln: siehe LIESMICH im Symbol-Paket bzw. CLAUDE.md, Abschnitt Gestaltung.
