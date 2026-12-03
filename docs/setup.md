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

Přihlášení do adminu: `make init` se na konci zeptá na první admin účet. Další (nebo po `make fresh`) přes `make artisan cmd="app:create-admin"`. Výchozí údaje neexistují.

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

V adminu: **Website → Photos** (`/admin/manage-photos`). Každé místo na webu má kartu s náhledem, nahráním
fotky (ořez je zamčený na správný poměr stran) a alt textem v EN / DE / CS.

- Po uložení úloha ve frontě (`BuildPhotoVariantsJob`) vytvoří AVIF / WebP / JPEG v 1× a 2× šířce.
  Přegenerují se jen fotky, jejichž soubor se změnil. Do té doby (pár sekund) se ukazuje předchozí fotka.
- Avatar se ořízne z portrétu, pokud nenahraješ vlastní.
- Odebráním souboru se místo vrátí na výchozí fotku.
- Originály jsou na privátním disku (`storage/app/private/photos/sources`), varianty na veřejném
  (`storage/app/public/photos`). Nejsou v gitu — patří do zálohy.

Výchozí fotky (když nic nahráno není) jsou v `resources/images/` a generuje je
`make artisan cmd="images:build"` do `public/images/`. Šířky, poměry stran a bod zaostření avataru
jsou v `config/images.php`.

Screenshoty projektů se nahrávají v adminu u projektu, varianty vytvoří medialibrary ve frontě.

## 7. Časté problémy

| Problém | Řešení |
|---|---|
| `Permission denied` ve `storage/` | `UID`/`GID` v `.env` nastav na výstup `id -u` / `id -g`, pak `make build` |
| Port 8080 / 5432 / 5173 obsazený | změň mapování portů v `compose.yaml` (a `APP_URL`) |
| Vite HMR nereaguje na změny | ve `vite.config.js` zapnout `server.watch.usePolling: true` |
| Styly se nenačtou | běží `node` kontejner? `make logs` → hledej chybu SASS |
| E-mail nedorazí | běží `queue` kontejner? zkontroluj Mailpit |
