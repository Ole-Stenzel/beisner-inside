# Betrieb auf dem Server

## Rahmen (Stand 27.11.2026)
- **VM** auf dem VMware der BEISNER DRUCK, betreut von **CSB**
- **Debian 13**, Updates durch CSB
- **Docker** aus dem offiziellen Docker-Paketlager (nicht `docker.io` aus Debian)
- Richtwerte: 4 Kerne, 16 GB RAM, 200 GB SSD; dazu eine kleine **Test-VM**
- Nur im Firmennetz erreichbar, von außen nur über VPN
- Firewall auf dem Server mit iptables (Docker ist nicht mit reinen nft-Regeln kompatibel)

## Bestandteile (docker-compose.yml)
| Dienst | Aufgabe |
|---|---|
| `web` | Caddy – Webserver, HTTPS |
| `app` | BeisnerINSIDE (Laravel, PHP 8.4) |
| `scheduler` | Wiederkehrende Aufgaben, z. B. altes Protokoll löschen |
| `db` | PostgreSQL 17 – die Datenbank |

## Ersteinrichtung
```bash
git clone <repository> /opt/beisner-inside && cd /opt/beisner-inside
cp .env.example .env
# In .env: APP_ENV=production, APP_DEBUG=false, APP_URL, DB_CONNECTION=pgsql + DB_*, BEISNER_TEST_LOGIN=false
docker compose up -d --build
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force   # nur beim allerersten Mal
```

## HTTPS im Firmennetz
In `.env` z. B. `SITE_ADDRESS=inside.beisner.local`. Caddy erzeugt dann ein eigenes Zertifikat. Damit die Browser es ohne Warnung akzeptieren, verteilt CSB das Caddy-Stammzertifikat per Gruppenrichtlinie – oder nutzt ein vorhandenes internes Zertifikat. Dafür in `docker/Caddyfile` `tls internal` bzw. die Zertifikatsdateien eintragen.

## Update einspielen
```bash
cd /opt/beisner-inside
git pull
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

## Backup
- Täglich: VM-Sicherung durch CSB **und** Datenbank-Abzug:
  `docker compose exec -T db pg_dump -U beisner_inside beisner_inside > backup.sql`
- Kopie außer Haus, unveränderbar
- Einmal pro Quartal: Wiederherstellung auf der Test-VM ausprobieren und protokollieren
