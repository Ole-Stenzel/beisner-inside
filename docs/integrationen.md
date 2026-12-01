# Anbindungen an die Hausysteme

Grundsatz für alle: **BeisnerINSIDE liest nur.** Jede Anbindung bekommt einen eigenen Ordner `app/Integrations/<System>/`, einen Lese-Client, Tests mit Beispieldaten und einen Abschnitt hier.

| System | Hersteller / Betreuung | Weg | Stand | Phase |
|---|---|---|---|---|
| LECTOR | CAI (alphagraph team GmbH, Köln) | SQL, Nur-Lesen-Benutzer | Zugang mit CSB eingerichtet | 2 |
| TiMaS | P&S, Betreuung m.e.g. | REST-API über Zwischendienst | Lizenz offen | 3 |
| Prinect | Heidelberg | Prinect API, Lese-Benutzer | Fragen an Heidelberg offen | 2–3 |
| Microsoft 365 | Microsoft, Verwaltung CSB | Entra ID (Anmeldung), Exchange Online (Mail) | App-Registrierung offen | 1 |
| Fileserver | CSB | Netzwerkpfad | Pfade festlegen | 1 |

---

## LECTOR

**Wofür:** Kundenstamm für BeisnerCRM, Umsätze und Kennzahlen für die Vertriebsauswertungen, offene Aufträge für den Papier-Bestellvorschlag.

**Zugang:** Eigene Datenbankverbindung `lector` in `config/database.php`, Werte in `.env`. Der Datenbankbenutzer hat nur Leserechte (CSB). **Microsoft SQL Server** – Treiber `sqlsrv`.

**Erkenntnisse aus der Struktur (01.12.2026):** [lector-schema/erkenntnisse.md](lector-schema/erkenntnisse.md) · Zuordnung: [lector-schema/mapping.md](lector-schema/mapping.md)
- 734 Tabellen, 460 Sichten, kaum deklarierte Fremdschlüssel.
- **Fertige BI-Sichten nutzen:** `BI_KUNDEN`, `BI_UMSATZ`, `BI_VORGANG`, `BI_VORGANGPOS`, `BI_KUNDEN_STATISTIK`.
- Umsatz: `BI_UMSATZ` (Stornos raus, Gutschriften negativ). Vertreter: Kundenstamm oder Vertreter 3 des Vorgangs – Entscheidung offen.
- Gesperrte Felder (Bank, Kreditlimit, Geburtstag, Kennwörter, Provisionen): siehe Erkenntnisse, Abschnitt 7.

**Regeln**
- Nur `SELECT`. Kein Schreiben, keine gespeicherten Prozeduren, die etwas verändern.
- Abfragen bündeln und zwischenspeichern (Cache, z. B. 5–15 Minuten), damit LECTOR nicht langsamer wird.
- Kunden kommen **nur** aus LECTOR. Interessenten werden in LECTOR angelegt, nicht in BeisnerINSIDE.
- Tabellen- und Feldnamen von LECTOR an **einer** Stelle übersetzen (`app/Integrations/Lector/`), nicht im ganzen Code verteilen – bei Updates von LECTOR muss nur dort angepasst werden.

**Offen**
- Zugangsdaten (Server, Datenbank, Benutzer) für die VM von CSB; im Docker-Image Microsoft-ODBC-Treiber und `pdo_sqlsrv` ergänzen (Aufgabe A6).
- Offene Fachfragen: [lector-schema/erkenntnisse.md](lector-schema/erkenntnisse.md), Abschnitt 8.
- Verträgt LECTOR ständige Leseabfragen? (Frage an CSB) – deshalb Spiegel-Tabellen statt Live-Abfragen.

**BeisnerCRM:** Die bisherigen Excel-Listen (Neukundenakquise, Marketing-Kundenliste) werden mit dem LECTOR-Kundenstamm abgeglichen; Auswahl nach Bestellungen der letzten 5–6 Jahre, mit manueller Endprüfung. Kampagnen nur für Personen, die in der Rechtevergabe freigegeben sind.

---

## TiMaS (BeisnerTIME)

**Wofür:** Anwesenheit je Abteilung, eigene Kontoübersicht, später Tageszettel Druckvorstufe, Terminals Buchbinderei, Schichtplan.

**Weg:** TiMaS-REST-API (kostenpflichtiges Zusatzmodul) → **Zwischendienst** in BeisnerINSIDE, der nur Abfragen aus einer Freigabeliste durchlässt.

**Regeln**
- Technischer TiMaS-Benutzer nur mit Leserechten (falls TiMaS das erlaubt).
- Bank- und Lohndaten nie abfragen.
- Abwesenheitsgrund neutral („abwesend“), keine Krankheitsgründe.
- Sichtbarkeit entscheidet BeisnerINSIDE:

| Rolle | sieht |
|---|---|
| Mitarbeitende | nur eigene Daten |
| Abteilungsleitung | eigene Abteilung |
| Geschäftsleitung | Kennzahlen gesammelt |
| Personal / Lohn | alles |

- Die Abteilungen aus TiMaS können später die fehlenden Microsoft-365-Gruppen ersetzen.

**Vorher erledigen:** TiMaS auf HTTPS (CSB), Lizenz und Preis der Schnittstelle bei P&S/m.e.g. klären, Update auf aktuelle Version prüfen. Recherche und Rechtekonzept: Dokument „TiMaS-Anbindung an BeisnerINSIDE“.

---

## Heidelberg Prinect

**Server:** `PTR` (Haupt- und Lizenzserver), Prinect Cockpit 1916.3, Server 1804.0.

**Geräte:** Vorstufe: Suprasetter · Druck: LinoCV, LinoCV-2, SM52-4L, XL106-5L, XL106-6L, XL106-8-PL. Die Weiterverarbeitung ist nicht an Prinect angebunden.

**LECTOR → Prinect:** JDF-Stufe 1 („nur Auftragsbeschreibung“) über Hotfolder `\\ptr\PTConfig\Connector\JDFImport` und JMF. Löschen per JMF ist abgeschaltet. **Ein Ausbau ist zurückgestellt** – zu teuer und aufwändig, LECTOR ist der Engpass.

**Weg für BeisnerINSIDE**
1. Jetzt: Kachel „Prinect Workflow“ verlinkt die lizenzierte **Lese-Ansicht des Cockpits** (Gruppen PrepressViewers, PressViewers, PostpressViewers).
2. Später: **Prinect API** mit eigenem technischen Benutzer in der Gruppe `PrinectAPIUsers`, nur lesen – nach Antwort von Heidelberg.

**Nicht:** direkter Zugriff auf die Prinect-Datenbank (SQL Server), Schreiben in Hotfolder, JMF-Nachrichten, die etwas auslösen.

**Fragenkatalog an Heidelberg**
- Braucht die Prinect API eine eigene Lizenz?
- Lässt sich ein technischer Benutzer auf reines Lesen beschränken?
- Welche Daten liefert sie (Auftragsstatus, Freigaben, Plattenausgabe, Maschinenstatus)? Dokumentation?
- Welche Daten überträgt Cloud Sync / ICS Portal an Heidelberg? Vertrag zur Auftragsverarbeitung?
- Wie viele Plätze hat die Lese-Ansicht, geht sie im Browser?
- Softwarestand und Wartungsvertrag, Ansprechpartner für Schnittstellen.

---

## Microsoft 365

- Anmeldung über Entra ID mit Zwei-Faktor: Plan in [microsoft-login.md](microsoft-login.md).
- Keine Abteilungsgruppen vorhanden – Rollen vergibt BeisnerINSIDE.
- Mailversand (z. B. Bestellvorschläge) über Exchange Online, immer nach menschlicher Freigabe.

## Fileserver

- Papier-Lagerliste (Excel) und Papierpreise liegen auf dem Server-Laufwerk; die HTML-Werkzeuge laufen von dort.
- Pfade nur in `.env`. BeisnerINSIDE liest die Excel später direkt (nur lesen), statt Kopien zu pflegen.
