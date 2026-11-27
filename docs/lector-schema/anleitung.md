# LECTOR-Aufbau auslesen – Anleitung für CSB

**Zweck:** Für die Vertriebsauswertungen und BeisnerCRM müssen wir wissen, in welchen LECTOR-Tabellen Kunden, Ansprechpartner, Vertreter und Umsätze stehen. Dafür brauchen wir **nur die Struktur**, keine Inhalte.

## Was die Abfragen liefern
1. `lector_spalten.csv` – Tabellen- und Spaltennamen mit Datentyp
2. `lector_schluessel.csv` – wie die Tabellen zusammenhängen
3. `lector_zeilen.csv` – nur die **Anzahl** Zeilen je Tabelle

Es werden **keine Kundendaten, Namen oder Beträge** ausgelesen.

## So geht's
1. Mit dem bestehenden **Nur-Lesen-Benutzer** an der LECTOR-Datenbank anmelden (z. B. SQL Server Management Studio).
2. `abfrage-sqlserver.sql` öffnen, die drei Abfragen nacheinander ausführen.
3. Ergebnis jeweils per Rechtsklick → „Ergebnisse speichern unter…“ als CSV ablegen.
4. Die drei Dateien an Ole.

**Andere Datenbank?**
- MySQL/MariaDB/PostgreSQL: Abfragen 1 und 2 funktionieren genauso (INFORMATION_SCHEMA). Für 3: MySQL `SELECT table_name, table_rows FROM information_schema.tables WHERE table_schema = DATABASE();`, PostgreSQL `SELECT relname, n_live_tup FROM pg_stat_user_tables;`

## Danach
Claude ordnet die Felder in [mapping-vorlage.md](mapping-vorlage.md) zu. Unklare Felder klären wir mit dem Screenshot der Kundenanlage in LECTOR und ggf. mit CAI.
