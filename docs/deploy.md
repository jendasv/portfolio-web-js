# Produkční nasazení — Contabo

Web běží na jednom VPS u Contaba (Cloud VPS 4: 4 vCPU, 8 GB RAM, 100 GB SSD, region EU, Ubuntu 24.04,
Auto Backup) v Docker Compose. Nasazuje se automaticky z GitHubu: po pushi do `main` proběhnou testy,
sestaví se produkční image, otestují se (smoke test) a teprve pak se nasadí.

```
push main ─▶ php (Pint, PHPStan, Pest) + assets ─▶ build (image → ghcr.io) ─▶ smoke ─▶ deploy (SSH)
```

| Soubor | K čemu |
|---|---|
| `.github/workflows/ci.yml` | CI/CD pipeline |
| `compose.prod.yaml` | produkční stack: caddy, app, queue (Horizon), scheduler, db, redis |
| `docker/caddy/` | webserver: HTTPS (Let's Encrypt), statické soubory, FastCGI do PHP |
| `docker/php/Dockerfile` (target `prod`) | image aplikace |
| `.env.production.example` | šablona `.env` na serveru |
| `deploy/setup-server.sh` | jednorázové nastavení nového serveru |
| `deploy/deploy.sh` | nasazení na serveru (volá ho CI, ručně pro rollback) |
| `deploy/smoke-test.sh` | smoke test produkčního image v CI |
| `deploy/push-content.sh` | jednorázový přenos obsahu z lokálu na produkci |

Na serveru: `/srv/portfolio/` = `compose.prod.yaml`, `deploy.sh`, `.env`, `storage/` (uploady, soukromé
soubory, zálohy aplikace; v kontejneru `storage/app`).

---

## 1. Jednorázové nastavení

### 1.1 Klíče SSH
- **Tvůj klíč** (`~/.ssh/id_ed25519.pub`) zadej při objednávce u Contaba — skončí u uživatele `root`.
  Nemáš-li ho: `ssh-keygen -t ed25519`.
- **Klíč pro GitHub Actions** (bez hesla, používá ho jen CI):
  ```bash
  ssh-keygen -t ed25519 -N "" -C github-actions -f ~/.ssh/portfolio-deploy
  ```

### 1.2 Server
1. Po dokončení objednávky přijde e-mail s IP adresou. V Contabo panelu (my.contabo.com) uzavři
   **Auftragsverarbeitungsvertrag (AVV)** — potřebný pro Datenschutz.
2. Z kořene repa spusť nastavení serveru (jednou, jako root):
   ```bash
   ssh root@<IP> 'bash -s' -- "$(cat ~/.ssh/portfolio-deploy.pub)" < deploy/setup-server.sh
   ```
   Nainstaluje Docker, firewall (ufw: 22, 80, 443), fail2ban a automatické bezpečnostní aktualizace, vytvoří
   uživatele `deploy` (tvůj klíč + klíč CI) a `/srv/portfolio`. Pak vypne přihlášení roota a heslem.
   Když jsi při objednávce klíč nezadal, přidej ho jako 2. argument: `… -- "<CI klíč>" "$(cat ~/.ssh/id_ed25519.pub)"`.
3. Ověř: `ssh deploy@<IP>` → `docker version`. Od teď se přihlašuješ jen jako `deploy`.

### 1.3 Doména a DNS (u registrátora)

Doména: **js-entwicklung.at** (kanonická adresa bez `www`, `www.` přesměruje Caddy).

| Záznam | Hodnota |
|---|---|
| `A` `@` a `A` `www` | IPv4 serveru |
| `AAAA` `@` a `AAAA` `www` | IPv6 serveru — **jen pokud funguje** (viz níže) |
| `CAA` `@` | `0 issue "letsencrypt.org"` (volitelné) |
| SPF / DKIM / DMARC | podle e-mailového poskytovatele (aby maily z formuláře nepadaly do spamu) |

IPv6: na serveru `ip -6 addr show scope global` musí ukázat adresu a z venku musí odpovídat
(`curl -6 http://[<IPv6>]` po prvním deployi). Nefunkční `AAAA` záznam rozbije web návštěvníkům s IPv6 —
v pochybnostech ho vynech, stačí `A`.

Certifikát si Caddy vyžádá sám při prvním startu — DNS už musí ukazovat na server.

### 1.4 GitHub
Repozitář `jendasv/portfolio-web-js` (veřejný) → Settings:
- **Environments → New environment `production`**:
  - Deployment branches: **Selected branches → `main`** (secrets nedostane nic jiného),
  - Secrets: `SSH_PRIVATE_KEY` = obsah `~/.ssh/portfolio-deploy`,
    `SSH_KNOWN_HOSTS` = výstup `ssh-keyscan -t ed25519 <IP>`,
  - Variables: `DEPLOY_HOST` = IP serveru, `APP_DOMAIN` = `js-entwicklung.at`.
- **Actions → General → Fork pull request workflows**: „Require approval for all outside collaborators“.
- Logy Actions jsou u veřejného repa veřejné — do workflow nikdy nepřidávej výpis `.env` ani secrets.

### 1.5 Server: přístup k image a `.env`
Image jsou v GitHub Container Registry (`ghcr.io/jendasv/portfolio-web-js/app` a `…/caddy`). Po prvním běhu
pipeline je buď:
- **zveřejni** (obsahují jen veřejný kód): GitHub → profil → Packages → `app` / `caddy` → Package settings →
  Change visibility → Public. Pak server nepotřebuje žádné přihlášení. **Doporučeno.**
- nebo nech privátní a na serveru se přihlas tokenem (Developer settings → Personal access tokens (classic),
  scope jen `read:packages`): `echo "<TOKEN>" | docker login ghcr.io -u jendasv --password-stdin`.

První pipeline se na kroku deploy zastaví, dokud na serveru není `.env`. Vytvoř ho:

```bash
ssh deploy@<IP>
cd /srv/portfolio
nano .env            # obsah z .env.production.example, vyplnit [PLACEHOLDERY]
chmod 600 .env
```

- `APP_KEY`: lokálně `make artisan cmd="key:generate --show"`. **Nikdy ho neměň** a ulož si ho i mimo server.
- `DB_PASSWORD`, `BACKUP_ARCHIVE_PASSWORD`: `openssl rand -hex 24`. Heslo k zálohám ulož do správce hesel —
  bez něj zálohu neobnovíš.
- `REGISTRY_IMAGE=ghcr.io/jendasv/portfolio-web-js`, `STORAGE_PATH=/srv/portfolio/storage`.
- SMTP údaje a `MAIL_FROM_ADDRESS` od e-mailového poskytovatele, `BACKUP_NOTIFICATION_EMAIL` = tvůj e-mail.
  Placeholdery `[…]` v e-mailových proměnných shodí start aplikace — musí být vyplněné.

### 1.6 První nasazení
Push do `main` (nebo Actions → CI → Run workflow / Re-run failed jobs). Po úspěšném deployi:

```bash
ssh deploy@<IP>
artisan db:seed --class=AccessSeeder --force    # role a oprávnění
artisan app:create-admin
```

Obsah pak buď přeneseš z lokálu (1.6.1), nebo seedneš ukázkový (`artisan db:seed --class=ContentSeeder --force`)
a upravíš v adminu. Nakonec `https://js-entwicklung.at/admin` → přihlásit, nastavit MFA.

#### 1.6.1 Přenos obsahu z lokálu (jednorázově)
Lokálně (běžící `make up`), z kořene repa:

```bash
deploy/push-content.sh deploy@<IP>
```

Přenese tabulky `projects`, `case_studies`, `references`, `faqs`, `media`, `settings` a soubory
`storage/app/public` + `storage/app/private` (screenshoty, fotky, CV). Obsah na produkci **nahradí** (ptá se na
potvrzení). Nepřenáší uživatele (MFA je šifrované lokálním `APP_KEY`), role, zprávy z formuláře ani logy.

Jakmile začneš upravovat obsah v produkčním adminu, je zdrojem pravdy produkce — skript už znovu nespouštěj.

### 1.7 Zálohy
Dvě vrstvy:
1. **Aplikace** denně v 01:30 (`backup:run`): dump databáze + `storage/app`, zašifrované
   `BACKUP_ARCHIVE_PASSWORD`, do `/srv/portfolio/storage/backups`. Přehled v adminu (System → Backups),
   e-mail při problému na `BACKUP_NOTIFICATION_EMAIL`.
2. **Contabo Auto Backup** denně zálohuje celý server mimo něj (10 verzí, obnova v panelu jedním klikem) —
   tím jsou mimo server i archivy z bodu 1.

Pro obnovu jednotlivých dat použij archiv aplikace (konzistentní dump DB), Auto Backup pro obnovu celého serveru.

### 1.8 Monitoring
UptimeRobot / Better Stack (free) na `https://js-entwicklung.at/up`. Health přehled je v adminu (System → Health).

---

## 2. Běžný provoz

Na serveru (`ssh deploy@<IP>`) jsou zkratky `dc` = `docker compose -f /srv/portfolio/compose.prod.yaml`
a `artisan` = `dc exec app php artisan`.

| Co | Jak |
|---|---|
| Nasadit | push / merge do `main` |
| Stav | `dc ps` |
| Logy | `dc logs -f --tail=100 app queue scheduler` |
| Artisan / Tinker | `artisan …`, `artisan tinker` |
| Shell v kontejneru | `dc exec app sh` |
| Databáze | `dc exec db psql -U portfolio portfolio` |
| Změna `.env` | upravit a `cd /srv/portfolio && dc up -d` (samotný `restart` env nenačte) |
| Rollback | `sh /srv/portfolio/deploy.sh <starší-commit-sha>` (image se tagují plným SHA commitu) |

### PhpStorm
- **SSH terminál:** Settings → Tools → SSH Configurations → `deploy@<IP>`, port 22, Authentication: Key pair,
  klíč `~/.ssh/id_ed25519` (z Windows: `\\wsl$\<distro>\home\<user>\.ssh\id_ed25519`). Pak Tools → Start SSH Session.
- **Databáze:** Database → + → PostgreSQL; Host `localhost`, Port `5432`, DB a uživatel `portfolio`, heslo
  `DB_PASSWORD` z `.env` na serveru; záložka SSH/SSL → Use SSH tunnel → výše uvedená SSH konfigurace.
  Postgres poslouchá jen na `127.0.0.1` serveru — z internetu dostupný není. Pozor, je to produkce:
  zapni v data source „Read-only“, upravuj obsah v adminu.

Kontejnery jsou neměnné — ruční změny souborů uvnitř se při dalším deployi ztratí. Data jsou jen v databázi
a v `/srv/portfolio/storage`.
Migrace se při rollbacku nevracejí — měj je zpětně kompatibilní, případně `migrate:rollback` ručně.
Při deployi je pár sekund výpadek (restart PHP); health check v CI na to čeká.

## 3. Obnova ze zálohy aplikace
1. Archiv je v `/srv/portfolio/storage/backups/<APP_NAME>/` (nebo stáhnout z adminu, System → Backups).
   Rozbalit: `7z x archiv.zip` (heslo `BACKUP_ARCHIVE_PASSWORD`).
2. Soubory: obsah archivu → `/srv/portfolio/storage/` (`sudo chown -R 1000:1000 /srv/portfolio/storage`).
3. Databáze:
   ```bash
   gunzip -c db-dumps/database.sql.gz | dc exec -T db psql -U portfolio portfolio
   ```

## 4. Lokální test produkčního stacku

```bash
cp .env.production.example .env.prod.local   # vyplnit: APP_KEY, DB_PASSWORD, platné e-maily,
                                             # APP_DOMAIN=localhost, APP_URL=https://localhost:8443,
                                             # REGISTRY_IMAGE=portfolio, IMAGE_TAG=local,
                                             # STORAGE_PATH=./storage-prod, HTTP_PORT=8180, HTTPS_PORT=8443,
                                             # DB_TUNNEL_PORT=15432
export ENV_FILE=.env.prod.local
DC="docker compose -p portfolio-prodtest -f compose.prod.yaml --env-file .env.prod.local"
$DC build && $DC run --rm app php artisan migrate --force && $DC up -d
curl -k https://localhost:8443/de
$DC down
```
