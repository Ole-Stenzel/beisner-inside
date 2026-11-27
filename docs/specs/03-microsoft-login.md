# 03 – Microsoft-Anmeldung

| | |
|---|---|
| Teilprojekt | BeisnerDASHBOARD |
| Phase | 1 |
| Bauplan | – (Pakete `laravel/socialite`, `socialiteproviders/microsoft-azure`) |
| Status | wartet auf App-Registrierung durch CSB |

Ausführlicher Plan: [../microsoft-login.md](../microsoft-login.md).

## Regeln
- R1 Benutzer wird über `entra_oid` erkannt, beim ersten Mal über die E-Mail verknüpft.
- R2 Unbekanntes Konto wird angelegt **ohne Rolle** und sieht nur „Noch keine Werkzeuge freigegeben“.
- R3 Deaktivierte Benutzer werden abgewiesen.
- R4 Name und E-Mail werden bei jeder Anmeldung aus Microsoft aktualisiert, Rolle und Einzelrechte nie.
- R5 Anmeldung und Fehlversuch werden protokolliert (ohne Token).
- R6 Mit `BEISNER_MICROSOFT_LOGIN=true` verschwindet die Testanmeldung, auch wenn `BEISNER_TEST_LOGIN` versehentlich an ist.

## Prüfkriterien
- [ ] Neues Konto → keine Rolle, keine Werkzeuge
- [ ] Deaktiviertes Konto → abgewiesen
- [ ] Rolle bleibt nach erneuter Anmeldung erhalten
- [ ] Testanmeldung nicht erreichbar, wenn Microsoft-Login aktiv
