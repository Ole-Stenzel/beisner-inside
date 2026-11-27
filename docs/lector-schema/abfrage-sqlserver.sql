/* ===================================================================
   BeisnerINSIDE – Aufbau der LECTOR-Datenbank auslesen
   Liefert NUR Namen und Typen von Tabellen und Spalten, KEINE Inhalte.
   Ausführen mit dem Nur-Lesen-Benutzer, Ergebnis jeweils als CSV speichern.
   Für Microsoft SQL Server. (MySQL/MariaDB/PostgreSQL: siehe anleitung.md)
   =================================================================== */

/* 1) Spalten aller Tabellen und Sichten  ->  lector_spalten.csv */
SELECT
    c.TABLE_SCHEMA            AS schema_name,
    c.TABLE_NAME              AS tabelle,
    t.TABLE_TYPE              AS art,
    c.ORDINAL_POSITION        AS position,
    c.COLUMN_NAME             AS spalte,
    c.DATA_TYPE               AS datentyp,
    c.CHARACTER_MAXIMUM_LENGTH AS laenge,
    c.IS_NULLABLE             AS darf_leer_sein
FROM INFORMATION_SCHEMA.COLUMNS c
JOIN INFORMATION_SCHEMA.TABLES  t
  ON t.TABLE_SCHEMA = c.TABLE_SCHEMA AND t.TABLE_NAME = c.TABLE_NAME
ORDER BY c.TABLE_SCHEMA, c.TABLE_NAME, c.ORDINAL_POSITION;

/* 2) Primär- und Fremdschlüssel (wie hängen Tabellen zusammen)  ->  lector_schluessel.csv */
SELECT
    tc.TABLE_NAME      AS tabelle,
    tc.CONSTRAINT_TYPE AS schluessel_art,
    kcu.COLUMN_NAME    AS spalte,
    ccu.TABLE_NAME     AS verweist_auf_tabelle,
    ccu.COLUMN_NAME    AS verweist_auf_spalte
FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS tc
JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE kcu
  ON kcu.CONSTRAINT_NAME = tc.CONSTRAINT_NAME AND kcu.TABLE_SCHEMA = tc.TABLE_SCHEMA
LEFT JOIN INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS rc
  ON rc.CONSTRAINT_NAME = tc.CONSTRAINT_NAME
LEFT JOIN INFORMATION_SCHEMA.CONSTRAINT_COLUMN_USAGE ccu
  ON ccu.CONSTRAINT_NAME = rc.UNIQUE_CONSTRAINT_NAME
WHERE tc.CONSTRAINT_TYPE IN ('PRIMARY KEY', 'FOREIGN KEY')
ORDER BY tc.TABLE_NAME, tc.CONSTRAINT_TYPE;

/* 3) Anzahl Zeilen je Tabelle (nur Zahlen) – zeigt, wo die wichtigen Daten liegen  ->  lector_zeilen.csv */
SELECT
    s.name AS schema_name,
    t.name AS tabelle,
    SUM(p.rows) AS zeilen
FROM sys.tables t
JOIN sys.schemas s    ON s.schema_id = t.schema_id
JOIN sys.partitions p ON p.object_id = t.object_id AND p.index_id IN (0, 1)
GROUP BY s.name, t.name
ORDER BY zeilen DESC;
