# Testdaten-Welt

**Alle Daten sind erfunden.** Kundennummern beginnen mit 9, LECTOR-Schlüssel mit `T`, E-Mails enden auf `@beispiel.test`. Ähnlichkeiten mit echten Firmen sind Zufall.

| Datei | Inhalt |
|---|---|
| `lector_customers.csv` | 150 Kunden, 4 Vertreter (V1–V4), verschiedene Branchen und Orte |
| `lector_revenues.csv` | Monatsumsätze 2021 bis November 2026 |
| `lector_contacts.csv` | 1–3 Ansprechpartner je Kunde |
| `crm_profiles.csv` | Akquise-Status, Werbeeinwilligungen, 5 gesperrte Kunden |
| `visit_reports.csv` | 30 Besuchsberichte von „Beispiel Vertrieb“ (V1) |
| `campaigns.csv`, `campaign_targets.csv` | Weihnachtskarte 2026 (versendet), Lackmailing Frühjahr 2027 (Planung) |
| `announcements.csv` | 3 Mitteilungen, eine nur für die Produktion (Spalte `roles`) |

## Eingebaute Muster – damit Auswertungen etwas zu zeigen haben
| Muster | Anzahl | Erwartung |
|---|---|---|
| stabil | 70 | gleichbleibend |
| wachsend | 25 | +12 % pro Jahr |
| Rückgang | 20 | 2026 rund −40 % → Warnliste |
| eingeschlafen | 15 | letzter Auftrag Juni 2025 → Warnliste |
| neu | 12 | erster Auftrag ab März 2026 → Neukunden |
| Saison | 8 | Schwerpunkt Sep–Nov (Kalendergeschäft) |

Laden: `php artisan db:seed --class=DemoSeeder` (nach dem Bau der Module).
Die Dateien sind fest, damit Tests stabile Zahlen haben.
