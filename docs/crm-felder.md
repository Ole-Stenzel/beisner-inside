# BeisnerCRM – Standardfelder für die Kundenlisten

Diese Spalten sind übliche CRM-Standardfelder für B2B. Sie dienen zwei Zwecken:
1. **Jetzt:** die bestehenden Excel-Listen („Neukundenakquise“, „Marketing-Kundenliste“) in eine einheitliche Form bringen – Vorlage: [crm-vorlage.csv](crm-vorlage.csv) (öffnet in Excel).
2. **Später:** Abgleich mit LECTOR und Übernahme ins CRM. Was LECTOR schon hat, kommt aus LECTOR; der Rest wird CRM-Profil.

Spalte „Quelle später“: **L** = kommt aus LECTOR · **C** = wird in BeisnerCRM gepflegt.

| Nr | Spalte | Beispiel / erlaubte Werte | Pflicht | Quelle später |
|---|---|---|---|---|
| 1 | Kundennummer LECTOR | 12345 – leer, wenn (noch) kein Kunde | – | L |
| 2 | Firma | Muster GmbH | ja | L |
| 3 | Firma Zusatz | Abteilung Marketing | – | L |
| 4 | Straße | Musterweg 1 | ja (Post) | L |
| 5 | PLZ | 21244 | ja (Post) | L |
| 6 | Ort | Buchholz in der Nordheide | ja (Post) | L |
| 7 | Land | DE | – | L |
| 8 | Telefon Zentrale | | – | L |
| 9 | Website | | – | L |
| 10 | Branche | Verlage, Industrie, Handel, Non-Profit, Agenturen, Tourismus, Lebensmittel, Bildung, Gesundheit, Immobilien, Sonstige | – | L/C |
| 11 | Anrede | Frau / Herr / Divers / leer | – | L |
| 12 | Titel | Dr. | – | L |
| 13 | Vorname | | – | L |
| 14 | Nachname | | ja, wenn Person | L |
| 15 | Position | Geschäftsführung, Marketing, Einkauf … | – | L |
| 16 | E-Mail | | – | L |
| 17 | Telefon direkt | | – | L |
| 18 | Mobil | | – | L |
| 19 | Status | **Bestandskunde · Akquise · Marktplatz · Ruhend · Gesperrt** | ja | C |
| 20 | Kategorie | A / B / C | – | C |
| 21 | Betreuer | Kürzel des Vertreters | ja | L/C |
| 22 | Quelle | Messe, Empfehlung, Recherche, Bestand, Website … | – | C |
| 23 | Erstkontakt am | TT.MM.JJJJ | – | C |
| 24 | Letzter Kontakt am | TT.MM.JJJJ | – | C |
| 25 | Nächster Schritt | Freitext kurz | – | C |
| 26 | Wiedervorlage am | TT.MM.JJJJ | – | C |
| 27 | Einwilligung Post | ja / nein | ja | C |
| 28 | Einwilligung E-Mail | ja / nein | – | C |
| 29 | Einwilligung Telefon | ja / nein | – | C |
| 30 | Einwilligung Herkunft | Fax 2019, Messe 2024, Bestandskunde … | wenn ja | C |
| 31 | Einwilligung am | TT.MM.JJJJ | wenn ja | C |
| 32 | Aussendungen | BEEINDRUCKEND, Weihnachtskarte, Lackmailing (mehrere mit Komma) | – | C |
| 33 | Sperrgrund | z. B. „wünscht keine Werbung“ | wenn gesperrt | C |
| 34 | Bemerkung | Freitext | – | C |
| 35 | Ursprung Liste/Reiter | z. B. „Neukundenakquise / Marktplatz“ | ja beim Umbau | – |

## So werden die alten Reiter übersetzt
| Alte Liste / Reiter | Status | weitere Spalten |
|---|---|---|
| Neukundenakquise / Reiter je Mitarbeiter | Akquise | Betreuer = Mitarbeiter |
| Neukundenakquise / Marktplatz | Marktplatz | Betreuer leer |
| Neukundenakquise / Friedhof | Ruhend | Bemerkung: Grund, wenn bekannt |
| Neukundenakquise / Gesperrte Adressen | Gesperrt | Sperrgrund |
| Neukundenakquise / Adresspool | Marktplatz | Quelle = Adresspool |
| Marketing-Kundenliste / NUR LACKMAILING | (Status je nach Kunde) | Aussendungen = Lackmailing |
| Marketing-Kundenliste / Gelöschte | Gesperrt | Sperrgrund = gelöscht |
| Marketing-Kundenliste / Legitimierungen via Fax | (Status je nach Kunde) | Einwilligung Post = ja, Herkunft = Fax, Datum |
| Marketing-Kundenliste / alte_Reste_ohne_AP | (Status je nach Kunde) | Nachname leer, Bemerkung „ohne Ansprechpartner“ |

**Hinweise**
- Eine Zeile = ein Ansprechpartner. Firmen mit mehreren Ansprechpartnern stehen mehrfach (gleiche Firmendaten).
- Datum immer als TT.MM.JJJJ, ja/nein klein geschrieben – das erleichtert den automatischen Abgleich.
- Ergänzungen aus der LECTOR-Kundenanlage (Screenshot) werden nachgetragen.
