# 05 – BeisnerCRM als Modul

| | |
|---|---|
| Teilprojekt | BeisnerCRM |
| Phase | 2 (mit Testdaten sofort) |
| Bauplan | `drafts/05-crm.yaml` |
| Status | Entwurf 27.11.2026 – Feldliste: [../crm-felder.md](../crm-felder.md) |

## Ziel
Ein schlankes CRM statt verstreuter Excel-Listen: Kundenblatt mit allem Wichtigen, Besuchsberichte, Wiedervorlagen und ein kleines Kampagnenmanagement für Postaussendungen (BEEINDRUCKEND, Weihnachtskarte, Lackmailing). **Kein großes CRM-System.**

## Quelle in LECTOR (Stand 01.12.2026)
- Ansprechpartner: Sicht `ANSPRECHPARTNER_KUNDEN` (mit `HAUPTANSPRECHPARTNER`), Status aktiv über `ANSPRECHPARTNER.DEACTIVATED`; **nie** `GEBURTSTAG` oder Webshop-Zugangsdaten.
- Interessenten: eigene Tabelle `INTERESSENTEN` – werden mitgelesen (`lector_prospects`), damit neue Interessenten nach ≤ 15 Minuten im CRM stehen.
- LECTOR hat ein eigenes Kontaktprotokoll (`INFOKONTAKTE` mit Wiedervorlage) – prüfen, ob genutzt. Die `ECRM*`-Tabellen werden **ignoriert** (Altlast, nie aktivierbar). Falls ja, im Kundenblatt **lesend** anzeigen; Besuchsberichte bleiben in BeisnerINSIDE.

## Grundprinzip
- **Kunden und Ansprechpartner kommen aus LECTOR** (Spiegel aus 04). Neue Interessenten werden **in LECTOR** angelegt und erscheinen nach dem nächsten Abgleich (≤ 15 Minuten).
- BeisnerCRM ergänzt nur, was LECTOR nicht hat: Einstufung, Akquise-Status, Werbeeinwilligungen, Besuchsberichte, Kampagnen.
- Nichts wird nach LECTOR zurückgeschrieben.

## Wer darf was
| | Kundenblatt | Besuchsbericht | Kampagnen |
|---|---|---|---|
| Vertrieb | eigene Kunden (wie 04) | eigene anlegen/ändern | sehen, an denen eigene Kunden beteiligt sind |
| `vertrieb.alle_kunden` | alle | alle lesen | – |
| `crm.kampagnen` | – | – | anlegen, Zielgruppe wählen, Rücklauf pflegen, exportieren |
| Geschäftsführung/Administration | alle | alle lesen | alle |

## Daten
**lector_contacts** (Spiegel aus LECTOR): `lector_id, lector_customer_id, salutation, title, first_name, last_name, position, department, phone, mobile, email, active`

**crm_profiles** (1:1 zu lector_customers, nur in BeisnerCRM)
| Feld | Typ | Bedeutung |
|---|---|---|
| category | enum A,B,C | Einstufung (Vorschlag aus ABC-Analyse, manuell änderbar) |
| stage | enum `bestandskunde, akquise, marktplatz, ruhend, gesperrt` | Akquise-Status (ersetzt Reiter der Excel-Listen) |
| owner_id | → users | betreuende Person |
| follow_up_at | date | Wiedervorlage |
| consent_post / consent_email / consent_phone | boolean | Werbeeinwilligung |
| consent_source, consent_at | string, date | woher und wann (z. B. „Fax 2019“) |
| blocked_reason | string | bei „gesperrt“ |
| note | text | Freitext |

**visit_reports** (Besuchsberichte und Kontakte)
| Feld | Typ | Bedeutung |
|---|---|---|
| lector_customer_id | → lector_customers | |
| contact_id | → lector_contacts, optional | |
| user_id | → users | wer |
| happened_at | datetime | wann |
| kind | enum `besuch, telefonat, mail, messe, video` | Art |
| subject | string | Thema |
| body | text | Inhalt |
| next_step | string | nächster Schritt |
| follow_up_at | date | Wiedervorlage (setzt auch crm_profiles.follow_up_at) |

**campaigns**: `name, kind (post, mailing, messe, sonstiges), status (planung, versendet, abgeschlossen), planned_at, sent_at, description, user_id`

**campaign_targets**: `campaign_id, lector_customer_id, contact_id, status (geplant, versendet, reaktion, auftrag, abgemeldet), responded_at, note`

## Seiten
| Adresse | Inhalt |
|---|---|
| `/crm` | Meine Wiedervorlagen (heute/überfällig), letzte Berichte, Kunden ohne Kontakt seit 6 Monaten |
| `/crm/kunden/{nr}` | Kundenblatt: Stammdaten (LECTOR, nur lesen), Profil (bearbeitbar), Ansprechpartner, Umsatz (aus 04), Berichte, Kampagnen |
| `/crm/berichte/neu?kunde=` | Besuchsbericht anlegen, auch vom Handy |
| `/crm/kampagnen` | Liste, anlegen (nur `crm.kampagnen`) |
| `/crm/kampagnen/{id}` | Zielgruppe per Filter (Kategorie, Status, Ort, Einwilligung Post, Umsatz), Adressliste als Excel/CSV für Lettershop, Rücklauf pflegen |

## Regeln
- R1 Zielgruppe einer Kampagne enthält **nur** Kunden mit passender Einwilligung und nicht `gesperrt`.
- R2 Export der Adressliste nur mit `crm.kampagnen`, wird protokolliert.
- R3 Besuchsberichte darf nur der Verfasser ändern (Administration ausgenommen); Löschen nur Administration.
- R4 Wird ein Kunde in LECTOR gesperrt, setzt der Sync `stage = gesperrt` und nimmt ihn aus offenen Kampagnen.
- R5 Kategorie-Vorschlag aus ABC-Analyse überschreibt **keine** manuelle Einstufung.

## Altlisten ablösen (einmalig)
Die Excel-Listen „Neukundenakquise“ (Reiter je Mitarbeiter, Marktplatz, Friedhof, Gesperrte Adressen, Adresspool) und „Marketing-Kundenliste“ (u. a. NUR LACKMAILING, Gelöschte, Legitimierungen via Fax, alte_Reste_ohne_AP):
1. In die Standardspalten aus [../crm-felder.md](../crm-felder.md) bringen.
2. Abgleich mit LECTOR-Kundenstamm (Name + PLZ, Kundennummer wo vorhanden).
3. Treffer → Profil (Status, Einwilligung) übernehmen. Kein Treffer → Liste „in LECTOR anlegen?“ zur manuellen Prüfung. Auswahl nach Aufträgen der letzten 5–6 Jahre.
4. Erst nach Datenschutz-Abstimmung mit echten Daten.

## Prüfkriterien
- [ ] Vertrieb sieht nur eigene Kunden
- [ ] Ohne `crm.kampagnen` kein Zugriff auf Kampagnen-Anlage und Export
- [ ] Kunde ohne Post-Einwilligung landet nicht in der Zielgruppe
- [ ] Gesperrter Kunde fällt aus offener Kampagne
- [ ] Fremder Besuchsbericht nicht änderbar

## Nicht Teil dieser Funktion
E-Mail-Newsletter (gibt es nicht mehr), Angebote/Aufträge (bleiben in LECTOR), Outlook-Verknüpfung (eigene Spec, folgt).

## Offene Fragen
- Screenshot LECTOR-Kundenanlage (kommt nächste Woche) → Feldabgleich
- Kundenpodcasts/Briefings: Platz im Kundenblatt später
