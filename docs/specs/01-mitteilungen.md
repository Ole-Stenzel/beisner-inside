# 01 – Mitteilungen

| | |
|---|---|
| Teilprojekt | BeisnerDASHBOARD |
| Phase | 1 |
| Bauplan | `drafts/01-mitteilungen.yaml` |
| Status | Entwurf 27.11.2026 |

## Ziel
Geschäftsleitung und Verantwortliche informieren alle oder einzelne Rollen an **einer** Stelle: Wartungsfenster, Termine, Änderungen im Ablauf. Statt Aushang und Rundmail sieht jede Person beim Öffnen von BeisnerINSIDE, was neu ist.

## Wer darf was
| | lesen | schreiben | ändern/löschen |
|---|---|---|---|
| alle | Mitteilungen für ihre Rolle | – | – |
| Einzelrecht `mitteilungen.schreiben` | alle | ja | eigene |
| Administration | alle | ja | alle |

## Daten
**announcements**
| Feld | Typ | Pflicht | Bedeutung |
|---|---|---|---|
| title | string 150 | ja | Überschrift |
| body | text | ja | Inhalt, einfache Formatierung (Absätze, fett, Liste, Link) |
| category | enum `allgemein, produktion, vertrieb, personal, it` | ja | Farbe/Symbol |
| pinned | boolean | – | oben anheften |
| publish_at | datetime | ja | ab wann sichtbar (Standard: jetzt) |
| expires_at | datetime | – | bis wann sichtbar |
| user_id | → users | ja | Verfasser |

**announcement_role** – Zielgruppe. Keine Einträge = **alle**.

**announcement_reads** – `announcement_id`, `user_id`, `read_at`. Nur für die Markierung „neu“ beim Lesenden.

## Seiten
| Adresse | Inhalt |
|---|---|
| `/mitteilungen` | Liste: angeheftete oben, dann neueste; ungelesene markiert |
| `/mitteilungen/{id}` | Einzelansicht, markiert als gelesen |
| `/mitteilungen/neu`, `/mitteilungen/{id}/bearbeiten` | Formular (nur mit Recht) |
| Startseite, Baustein „Mitteilungen“ | die 3 neuesten sichtbaren, Anzahl ungelesener |
| Menüpunkt „Mitteilungen“ | Punkt mit Anzahl ungelesener |

## Regeln
- R1 Sichtbar ist eine Mitteilung, wenn `publish_at ≤ jetzt`, (`expires_at` leer oder > jetzt) und Zielgruppe leer oder eigene Rolle enthalten.
- R2 Inhalt wird beim Speichern bereinigt (nur erlaubte Formatierung, kein HTML/Skript).
- R3 **Datenschutz:** Wer was gelesen hat, wird **nicht** ausgewertet oder angezeigt – die Lesemarke dient nur der eigenen „neu“-Anzeige.
- R4 Anlegen, Ändern, Löschen wird protokolliert.

## Prüfkriterien
- [ ] Person ohne Recht sieht kein „Neue Mitteilung“ und bekommt 403 auf `/mitteilungen/neu`
- [ ] Mitteilung nur für „Produktion“ ist für Vertrieb unsichtbar
- [ ] Abgelaufene und zukünftige Mitteilungen sind unsichtbar
- [ ] `<script>` im Inhalt wird entfernt
- [ ] Zähler „ungelesen“ sinkt nach dem Öffnen

## Nicht Teil dieser Funktion
E-Mail-Versand, Kommentare, Lesebestätigungen.
