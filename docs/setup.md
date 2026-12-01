# Setup — návod pro Jana

Jak z tohoto balíčku udělat běžící projekt v PhpStormu s Claude Code.

## 1. Co nainstalovat

| Nástroj | Proč |
|---|---|
| Docker Desktop (nebo Docker Engine + Compose v2) | celé prostředí běží v kontejnerech |
| `make` | zkratky příkazů (na Windows přes WSL2) |
| Git | verzování |
| PhpStorm | editor |
| Claude Code (CLI) | implementace podle `PLAN.md` |

PHP, Composer ani Node na hostu **nejsou potřeba** — všechno je v kontejnerech.

> Windows: projekt měj uvnitř WSL2 (např. `~/projects/portfolio`), ne na `C:\`. Docker je pak výrazně rychlejší.

## 2. Založení repozitáře

Projekt stojí na obecném starteru `jendasv/Laravel-filament-starter` a sdílí s ním historii:

```bash
git init -b main && git add CLAUDE.md PLAN.md docs && git commit -m "docs: project brief"
git remote add starter git@github.com:jendasv/Laravel-filament-starter.git
git fetch starter && git merge starter/main --allow-unrelated-histories
make init
```

Aktualizace ze starteru: `git pull starter main`. Vlastní remote (GitHub/GitLab) přidej jako `origin`.

Lokální přihlášení do adminu: `admin@example.com` / `password` (ze seederu, změň v `.env` přes `SUPER_ADMIN_*`).

## 3. Spuštění Claude Code

V adresáři projektu spusť `claude` a jako první zprávu pošli:

```
Přečti si CLAUDE.md, PLAN.md, docs/decisions.md a docs/design/README.md.
Pak začni fází 1 z PLAN.md. Před instalací napiš krátký plán, co vytvoříš.
Po dokončení fáze se zastav a shrň změny.
```

Po každé fázi:

1. projdi změny v PhpStormu (Git → Local Changes),
2. pusť `make test` a podívej se na web,
3. commitni,
4. napiš Claude Code „Pokračuj fází N.“

Když chceš něco opravit, piš konkrétně (stránka, sekce, co je špatně). Trvalá pravidla doplňuj do
`CLAUDE.md`, ať je Claude Code zná i v dalších sessions.

## 4. PhpStorm

Až po fázi 1 (kdy existuje `compose.yaml`):

- **PHP interpreter:** Settings → PHP → CLI Interpreter → `+` → *From Docker, Vagrant…* →
  Docker Compose, služba `app`. Lifecycle: *Connect to existing container*.
- **Path mapping:** `<projekt>` → `/var/www/html` (nebo podle `compose.yaml`).
- **Composer:** Settings → PHP → Composer → *Remote interpreter*.
- **Xdebug:** v `.env` / `compose.yaml` zapnout `XDEBUG=1`, rebuild (`make build`), v PhpStormu
  Settings → PHP → Servers: name `localhost`, host `localhost`, port `8080`, path mapping jako výše.
  Pak „Start Listening for PHP Debug Connections“.
- **Quality tools:** Settings → PHP → Quality Tools → PHPStan a Laravel Pint — přes stejný Docker interpreter,
  config `phpstan.neon` / `pint.json`.
- **Databáze:** Database → `+` → PostgreSQL, host `localhost`, port `5432`, údaje z `.env`.
- **Pluginy:** Laravel Idea (placený, doporučený), případně „Laravel“ a „Blade“ (v novějších verzích PhpStormu
  už vestavěné), `.env files support`.
- **SCSS:** File Watchers **nezapínat** — SASS kompiluje Vite (`make up` spouští i `node` kontejner).

## 5. Adresy při vývoji

| Co | URL |
|---|---|
| Web | http://localhost:8080 (přesměruje na `/de`) |
| Admin | http://localhost:8080/admin |
| Mailpit (zachycené e-maily) | http://localhost:8025 |
| Styleguide komponent | http://localhost:8080/_styleguide |

## 6. Jak vyměnit fotky

1. Nafoť podle doporučení v `PLAN.md` (fáze 8) — min. rozměry jsou tam v tabulce.
2. Ulož soubor se **stejným názvem** do `resources/images/` (např. `photo-portrait.jpg`).
3. `make artisan cmd="images:build"`.
4. Uprav alt text v `lang/*/media.php`, pokud se změnil obsah fotky.
5. Commitni.

Screenshoty projektů se nahrávají v adminu u projektu.

## 7. Časté problémy

| Problém | Řešení |
|---|---|
| `Permission denied` ve `storage/` | `UID`/`GID` v `.env` nastav na výstup `id -u` / `id -g`, pak `make build` |
| Port 8080 / 5432 / 5173 obsazený | změň mapování portů v `compose.yaml` (a `APP_URL`) |
| Vite HMR nereaguje na změny | ve `vite.config.js` zapnout `server.watch.usePolling: true` |
| Styly se nenačtou | běží `node` kontejner? `make logs` → hledej chybu SASS |
| E-mail nedorazí | běží `queue` kontejner? zkontroluj Mailpit |

## Jak vyměnit fotky

1. Nahraj novou fotku **se stejným názvem** do `resources/images/` (např. `photo-portrait.jpg`).
   Zdroj v rozumné velikosti (do 2 MB), poměr stran viz tabulka v `PLAN.md`, fáze 8 — ořez řeší příkaz.
2. Spusť `make artisan cmd="images:build"` (jen změněné soubory; `--force` přegeneruje vše,
   `images:build portrait` jen jednu předvolbu). Výstupy AVIF / WebP / JPEG v 1× a 2× šířce jdou do `public/images/`.
3. Alt texty jsou v `lang/{de,en,cs}/images.php`.
4. Commitni zdroj i vygenerované soubory.

Předvolby (šířky, poměry stran, bod zaostření avataru) jsou v `config/images.php`.
Screenshoty projektů se nahrávají v adminu (Projects → Screenshot), varianty vytvoří medialibrary ve frontě.
