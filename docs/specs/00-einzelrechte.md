# 00 – Einzelrechte je Person

| | |
|---|---|
| Teilprojekt | BeisnerDASHBOARD (Grundlage) |
| Phase | 1 |
| Bauplan | `drafts/00-einzelrechte.yaml` |
| Status | Entwurf 27.11.2026 |

## Ziel
Manche Dinge hängen nicht an der Rolle, sondern an einzelnen Personen: Nur zwei Personen dürfen für den Firmen-Account auf LinkedIn schreiben, nur ausgewählte Personen dürfen Kampagnen anlegen. Dafür gibt es neben den Rollen **Einzelrechte**, die die Administration Personen zuweist.

## Wer darf was
| | sehen | vergeben |
|---|---|---|
| Administration | alle Einzelrechte | ja |
| alle anderen | eigene Einzelrechte (Profil) | nein |

## Daten
**permissions** – feste Liste, per Seeder gepflegt
| Feld | Typ | Bedeutung |
|---|---|---|
| key | string, eindeutig | z. B. `mitteilungen.schreiben` |
| name | string | Anzeigename |
| description | string | Erklärung in einem Satz |

**permission_user** – Zuordnung Person ↔ Einzelrecht (`permission_id`, `user_id`, `granted_by`, `created_at`)

**Startliste**
| key | Name | Für |
|---|---|---|
| `mitteilungen.schreiben` | Mitteilungen schreiben | interne Mitteilungen im Dashboard |
| `socialmedia.firmenkonto` | Firmen-Account Social Media | Texte für den BEISNER-DRUCK-Account (höchstens 2 Personen) |
| `crm.kampagnen` | Kampagnen verwalten | Kampagnen anlegen und auswerten |
| `vertrieb.alle_kunden` | Alle Vertriebszahlen | Umsätze aller Vertreter statt nur der eigenen |

## Seiten
| Adresse | Inhalt |
|---|---|
| `/verwaltung/rechte` | neuer Abschnitt „Einzelrechte“: Tabelle Personen × Einzelrechte mit Häkchen |

## Regeln
- R1 Administration hat alle Einzelrechte automatisch.
- R2 Prüfung zentral: `Gate::define('recht', fn ($user, string $key) => …)`, Nutzung `@can('recht', 'crm.kampagnen')` bzw. `->can('recht,crm.kampagnen')`.
- R3 `socialmedia.firmenkonto` darf höchstens **2 Personen** gleichzeitig zugewiesen sein; beim dritten Häkchen Fehlermeldung.
- R4 Jede Vergabe und jeder Entzug wird protokolliert (`einzelrecht.vergeben`, `einzelrecht.entzogen`).
- R5 Deaktivierte Benutzer haben keine Einzelrechte wirksam.

## Prüfkriterien
- [ ] Person ohne Einzelrecht bekommt 403 auf eine damit geschützte Seite
- [ ] Administration kommt immer durch
- [ ] Drittes Häkchen bei `socialmedia.firmenkonto` wird abgelehnt
- [ ] Vergabe steht im Protokoll

## Offene Fragen
- Wer sind die zwei Personen für den Firmen-Account?
