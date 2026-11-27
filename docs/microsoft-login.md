# Microsoft-Anmeldung (Entra ID) – Plan

**Status:** vorbereitet, wird nach Abstimmung mit CSB umgesetzt.

## Ziel
Alle melden sich mit ihrem vorhandenen Microsoft-365-Konto an, mit zweitem Faktor am Handy. Kein eigenes Passwort für BeisnerINSIDE.

## Was CSB / die Microsoft-365-Verwaltung einrichtet
1. **App-Registrierung** in Microsoft Entra ID: Name „BeisnerINSIDE“, nur Konten aus dem eigenen Verzeichnis (Single Tenant).
2. **Umleitungs-Adresse:** `https://<interner-name>/anmelden/microsoft/callback`
3. **Geheimer Clientschlüssel** erzeugen (Ablaufdatum notieren!).
4. Werte an Ole übergeben – nur für die `.env` auf dem Server:
   `MICROSOFT_TENANT_ID`, `MICROSOFT_CLIENT_ID`, `MICROSOFT_CLIENT_SECRET`
5. Prüfen, dass die **Sicherheitsstandards** (Zwei-Faktor) im Microsoft-365-Konto aktiv sind.

## Was im Code passiert
1. Paket `laravel/socialite` und `socialiteproviders/microsoft-azure` installieren.
2. Zwei Adressen in `routes/web.php`: `/anmelden/microsoft` (Weiterleitung zu Microsoft) und `/anmelden/microsoft/callback` (Rückkehr).
3. Beim ersten Anmelden: Benutzer über die Entra-Kennung (`entra_oid`) bzw. E-Mail finden. Unbekannte Konten bekommen **keine Rolle** und sehen nichts, bis die Administration eine Rolle vergibt.
4. `BEISNER_MICROSOFT_LOGIN=true`, `BEISNER_TEST_LOGIN=false`.
5. Tests für: unbekanntes Konto, deaktiviertes Konto, Rollen bleiben erhalten.

## Offene Fragen an CSB
- Interner Name und Zertifikat für die Umleitungs-Adresse
- Wer verwaltet den geheimen Schlüssel und erneuert ihn vor Ablauf?
