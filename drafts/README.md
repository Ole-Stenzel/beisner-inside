# Baupläne für Laravel (Blueprint)

Jede Datei beschreibt ein Modul in wenigen Zeilen YAML. Das Werkzeug **Blueprint** erzeugt daraus Tabellen (Migrationen), Modelle, Controller, Formularprüfungen, Seitenvorlagen und Tests.

## Ablauf je Modul
```bash
composer require -W --dev laravel-shift/blueprint   # einmalig, nur Entwicklung
php artisan blueprint:build drafts/01-mitteilungen.yaml
php artisan test
```
Danach mit Claude Code die erzeugten Dateien an unsere Regeln anpassen:
> „Lies CLAUDE.md und docs/specs/01-mitteilungen.md. Passe die von Blueprint erzeugten Dateien an: Rechte über Gates, Protokoll über Audit::log, Layout layouts.app, deutsche Texte. Schreibe die Prüfkriterien der Spec als Tests.“

## Wichtig
- Blueprint ist ein **Startgerüst**, kein fertiger Code. Maßgeblich ist immer die Spec in `docs/specs/`.
- Reihenfolge einhalten: `00` vor `01` und `05`, `04` vor `05`.
- Spiegel-Tabellen aus LECTOR (`04`) bekommen **keine** Controller zum Bearbeiten – sie werden nur vom Abgleich beschrieben.
- Nach `blueprint:build` die Datei `.blueprint` nicht committen (steht in `.gitignore`).
