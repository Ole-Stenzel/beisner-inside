#!/usr/bin/env bash
# Legt die Aufgaben aus docs/aufgaben.md als GitHub-Issues an.
# Voraussetzung: GitHub CLI (gh) installiert und angemeldet, im Repository-Ordner ausführen.
set -euo pipefail

gh label create "phase-1" --color 3b5bdb --force >/dev/null
gh label create "phase-2" --color 1f8a4c --force >/dev/null
gh label create "einstieg" --color a86a00 --force >/dev/null
gh label create "konzept" --color 777777 --force >/dev/null

anlegen () { # Titel, Labels, Spec
  gh issue create --title "$1" --label "$2" \
    --body "Beschreibung: $3

Auftrag für Claude Code und Prüfkriterien: siehe docs/aufgaben.md und $3.

Fertig, wenn die Prüfliste der Pull-Request-Vorlage erfüllt ist und Ole freigegeben hat."
}

anlegen "A0 Grundgerüst prüfen und lauffähig machen"     "phase-1,einstieg" "README.md"
anlegen "A1 Auf den Debian-Server bringen"               "phase-1"          "docs/server.md"
anlegen "A2 Einzelrechte je Person"                       "phase-1"          "docs/specs/00-einzelrechte.md"
anlegen "A3 Mitteilungen"                                 "phase-1,einstieg" "docs/specs/01-mitteilungen.md"
anlegen "A4 Kacheln mit Schnellsuche (Papier, Prinect)"   "phase-1,einstieg" "docs/specs/02-kacheln.md"
anlegen "A5 Microsoft-Anmeldung"                          "phase-1"          "docs/specs/03-microsoft-login.md"
anlegen "A6 LECTOR-Spiegel und Abgleich"                  "phase-2"          "docs/specs/04-vertriebsauswertungen.md"
anlegen "A7 Vertriebsauswertungen"                        "phase-2"          "docs/specs/04-vertriebsauswertungen.md"
anlegen "A8 BeisnerCRM als Modul"                         "phase-2"          "docs/specs/05-crm.md"
anlegen "A9 BeisnerNEWS – Konzept"                        "phase-2,konzept"  "docs/specs/07-news.md"
anlegen "A10 Bestellvorschlag Papier – Konzept"           "phase-2,konzept"  "docs/specs/06-bestellvorschlag.md"

echo "Fertig: 11 Issues angelegt."
