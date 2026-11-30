# Deployment auf netcup – zumbalu.caryssa.at

Nach der einmaligen Einrichtung reicht **ein Befehl** (in der Git Bash), um den aktuellen Stand online zu stellen:

```bash
./deploy.sh
```

Das Skript prüft den Git-Stand und führt Tests, Pint und Larastan aus. Dann baut es lokal ein Release
(`git archive` + Composer ohne Dev-Pakete + `npm run build`), lädt es per `scp` hoch und schaltet es per `ssh` scharf:
Migrationen, Event-Cache und ein atomarer Wechsel des Symlinks `app`.
Auf dem Server werden **weder git noch Composer noch Node** gebraucht – nur PHP ≥ 8.2 und eine Shell.
Deployt wird immer der letzte Commit (`HEAD`), nie der Arbeitsordner.

> **Kein Seeder in Produktion:** `DatabaseSeeder` legt nur das lokale Demo-Konto „Lena“ an und wird beim Deployment nie ausgeführt.

Benötigt werden lokal `git`, `php`, `composer`, `npm`, `ssh`, `scp` und `tar`.

---

## Einmalige Einrichtung

### 1. Lokal

```bash
cp .deploy.env.example .deploy.env
```

In `.deploy.env` die SSH-Daten eintragen (`DEPLOY_USER`, `DEPLOY_HOST`, optional `DEPLOY_PHP`). Die Datei steht in `.gitignore`.
Mit SSH-Schlüssel fragt das Deployment nicht ständig nach dem Passwort (`ssh-keygen -t ed25519`, Public Key in Plesk eintragen).

Vor `--setup` in der lokalen `.env` die **`LEGAL_*`**-Angaben und (für „Passwort vergessen“) die **`MAIL_*`**-Daten
des netcup-Postfachs eintragen – sie werden in die Server-`.env` übernommen.

### 2. netcup / Plesk (Subdomain `zumbalu.caryssa.at`)

1. **PHP 8.3** einstellen und `open_basedir` auf `{WEBSPACEROOT}{/}{:}{TMP}{/}` setzen – sonst liefert jede Seite einen 500-Fehler.
2. **Dokumentstamm:** `zumbalu.caryssa.at/app/public`
3. **SSL:** Let's-Encrypt-Zertifikat aktivieren und „HTTP → HTTPS umleiten“ einschalten (der Service Worker der PWA braucht HTTPS).
4. **Postfach** für „Passwort vergessen“ (Absender = Postfach, z. B. `admin@caryssa.at`).

### 3. Server vorbereiten

```bash
./deploy.sh --setup
```

Legt `~/zumbalu.caryssa.at/zumbalu-app/` an (`releases/`, `shared/storage/`, `shared/database/database.sqlite`, `shared/.env`).
Die `.env` entsteht aus `.env.production.example` mit frischem `APP_KEY`; `MAIL_*` und `LEGAL_*` werden aus der lokalen `.env`
übernommen (Platzhalter in `[…]` nicht). Danach `shared/.env` prüfen.
Der Befehl kann gefahrlos mehrfach laufen, eine vorhandene `.env` bleibt unverändert.

### 4. Erstes Deployment und erstes Konto

```bash
./deploy.sh
```

Beim ersten Mal wird der von Plesk angelegte Ordner `zumbalu.caryssa.at/app` zur Seite geschoben (`app.plesk-<datum>`)
und durch den Symlink auf das erste Release ersetzt.

Es gibt keine öffentliche Registrierung. Konten per SSH anlegen:

```bash
ssh <DEPLOY_USER>@<DEPLOY_HOST>
cd ~/zumbalu.caryssa.at/app
/usr/local/php83/bin/php artisan zumbalu:create-user "Admin" admin@caryssa.at     # fragt das Passwort ab
```

Das Passwort danach in der App unter **Konto → Passwort ändern** jederzeit ersetzen.

---

## Alltag

| Was | Wie |
| --- | --- |
| Neue Version online stellen | Änderungen committen, dann `./deploy.sh` |
| Nur den Build prüfen | `./deploy.sh --build-only` (lädt nichts hoch) |
| Notfall ohne Tests | `./deploy.sh --skip-tests` |
| Logs | `~/zumbalu.caryssa.at/zumbalu-app/shared/storage/logs/laravel-*.log`, PHP-Fehler in `/logs/zumbalu.caryssa.at/error_log` |
| Backup | `shared/database/database.sqlite` herunterladen |
| Rollback | `cd ~/zumbalu.caryssa.at && ls zumbalu-app/releases`, dann `ln -sfn zumbalu-app/releases/<älteres-release> app` (Migrationen werden nicht zurückgedreht) |

## Struktur auf dem Server

```
~/zumbalu.caryssa.at/
├── app -> zumbalu-app/releases/20261130-230000-abc1234    ← Dokumentstamm: app/public
└── zumbalu-app/
    ├── releases/                                        ← die letzten 5 Releases
    ├── shared/
    │   ├── .env
    │   ├── database/database.sqlite                     ← SQLite (bleibt bei jedem Release)
    │   └── storage/                                     ← Logs, Sessions, Caches
    └── uploads/                                         ← temporär während des Deployments
```

## Fehlersuche

- **„Kein PHP >= 8.2 gefunden“:** Pfad aus Plesk (z. B. `/usr/local/php83/bin/php`) als `DEPLOY_PHP` in `.deploy.env` eintragen.
- **500-Fehler:** `/logs/zumbalu.caryssa.at/error_log` und `shared/storage/logs` prüfen. Bei „open_basedir restriction“ Schritt 2.1 nachholen; sonst `APP_KEY` in `shared/.env` kontrollieren.
- **Chroot-Shell:** Die SSH-Shell sieht andere absolute Pfade als der Webserver. Deshalb sind alle Links relativ und es gibt kein `config:cache`, `view:cache` oder `route:cache`.
- **Passwort-Mails kommen nicht an:** `MAIL_*` in `shared/.env` prüfen; Absender muss das Postfach sein.
- **Migration schlägt fehl:** Das alte Release bleibt aktiv, der Wartungsmodus wird beendet. Fehler beheben, committen, erneut deployen.
