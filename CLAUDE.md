# CLAUDE.md — Portfolio Jan Svoboda

Osobní web a prezentace živnosti (Einzelunternehmer, Klagenfurt, AT) PHP Full-Stack vývojáře.
Veřejný web ve třech jazycích (DE / EN / CS) + administrace ve Filamentu.

Tento soubor jsou **trvalá pravidla projektu**. Postup práce je v `PLAN.md`, rozhodnutí a kontext
v `docs/decisions.md`, vizuální podklady v `docs/design/`.

---

## Jak pracovat

- Pracuj **po fázích podle `PLAN.md`**. Na začátku session si přečti `PLAN.md` a pokračuj první
  nedokončenou fází. Po dokončení fáze zaškrtni body, shrň změny a **zastav se** — další fázi
  začni až po potvrzení.
- Před větší změnou (nový balíček, změna struktury, migrace) napiš krátký plán a počkej na souhlas.
- Nic nemaž a nepřepisuj mimo zadání. Právní texty (Impressum, Datenschutz) měň jen na výslovný pokyn.
- Když narazíš na nejasnost v designu nebo obsahu, nevymýšlej — zapiš ji do `docs/TODO-content.md`
  a pokračuj s placeholderem.
- Kód, komentáře, názvy, commity a PR **anglicky**. Komunikace se mnou česky.
- Commity malé a tematické, styl Conventional Commits (`feat:`, `fix:`, `refactor:`, `chore:`, `docs:`).
  Necommituj `.env`, klíče ani hesla.

## Stack

| Vrstva | Volba |
|---|---|
| PHP | 8.5 (FPM, Alpine). Pokud některý balíček 8.5 nepodporuje, použij 8.4 a zapiš to do `docs/decisions.md`. |
| Framework | Laravel 13 |
| Admin | Filament 5 (Livewire 4) na `/admin` |
| DB | PostgreSQL 17 |
| Cache / fronty / session | Redis |
| Frontend veřejného webu | Blade + Vite + SASS (`sass-embedded`), Alpine.js z Livewire |
| Interaktivita | Livewire 4 (kontaktní formulář, „načíst další projekty“) + Alpine (dropdown jazyků, FAQ) |
| Testy | Pest |
| Statická analýza / styl | Larastan (PHPStan) level 8, Laravel Pint |
| Lokální prostředí | Docker Compose (viz `docker/` a `Makefile`) |

Verze ověř při instalaci (`composer show`, packagist) a zafixuj je v `composer.json` / `package.json`.

## Příkazy

Vše běží v Dockeru, na hostu stačí Docker a `make`.

```bash
make init          # první spuštění: .env, build, composer install, klíč, migrace + seed
make up            # spustí kontejnery (app, web, db, redis, queue = Horizon, scheduler, mailpit, node)
make down
make build         # rebuild images (po změně Dockerfile, UID/GID, XDEBUG)
make logs
make sh            # shell v PHP kontejneru
make artisan cmd="migrate"
make composer cmd="require vendor/package"
make npm cmd="run dev"
make test          # Pest
make stan          # PHPStan level 8
make pint          # Pint (fix)
make fresh         # migrate:fresh --seed
```

URL: web `http://localhost:8080`, admin `http://localhost:8080/admin`, Mailpit `http://localhost:8025`,
Vite HMR `http://localhost:5173`.

## Architektura a konvence PHP

- `declare(strict_types=1);` ve všech PHP souborech. Typy všude (parametry, návratové hodnoty, properties).
- Tenké kontrolery. Logika do `app/Actions` (jedna veřejná metoda `handle()`) nebo `app/Services`.
  Vstupy z formulářů přes Form Requests / Livewire validaci, mezi vrstvami DTO (`readonly` třídy).
- Enumy pro stavy a výčty (`AvailabilityStatus`, `ContactTopic`, `Locale`).
- Eloquent: `$fillable` (ne `$guarded = []`), casty jako metoda `casts()`, žádné N+1 (eager loading),
  `Model::shouldBeStrict()` v ne-produkčním prostředí.
- Překládaný obsah v DB: `spatie/laravel-translatable` (JSON sloupce). Viz sekce Jazyky.
- Nastavení (dostupnost, kontaktní údaje, CV): `spatie/laravel-settings` + Filament settings stránky.
- Média (screenshoty projektů): `spatie/laravel-medialibrary` s konverzemi do WebP/AVIF.
- Fronty: e-maily vždy přes queue (`ShouldQueue`). Scheduler pro pruning a sitemapu.
- Žádná logika v Blade šablonách kromě prezentační. Opakované kusy UI jako Blade komponenty
  (`resources/views/components/…`).

## Frontend a SASS — pravidla

Design je v `docs/design/pages/*.dc.html`. Má **inline styly** — ty se do kódu **nepřenášejí**.
Úkolem je převést je na **BEM třídy v SASS** podle tokenů v `docs/design/tokens.md`.

- **Žádné inline styly** v Blade (výjimka: dynamická hodnota, např. `style="--progress: 40%"`).
- **Žádný Tailwind na veřejném webu.** Filament používá vlastní Tailwind interně — to se nemíchá.
  Veřejný web má vlastní Vite entry `resources/scss/app.scss` + `resources/js/app.js`.
- Pojmenování BEM: `.block`, `.block__element`, `.block--modifier`. Stavy `.is-open`, `.is-active`.
- Hodnoty jen z tokenů. Barvy, typografie, rozestupy, rádiusy, stíny jsou v `abstracts/_tokens.scss`
  jako SASS mapy a zároveň se generují do CSS custom properties na `:root` (`--color-accent` …).
  V komponentách používej custom properties nebo SASS funkce (`space(4)`, `color(accent)`),
  nikdy natvrdo hex ani px mimo tokeny.
- Moderní SASS: `@use` / `@forward`, žádné `@import`.
- Mobile-first, breakpointy přes mixin `@include mq(md)`. Layout pomocí flex/grid + `gap`.
- Přístupnost: kontrast min. 4.5:1, viditelný `:focus-visible`, dotykové cíle min. 44 px,
  `prefers-reduced-motion` respektovat, skip link, sémantické prvky (`button`, `a`, `label`).

Struktura:

```
resources/scss/
├── app.scss                 # jen @use jednotlivých vrstev
├── abstracts/               # nic negeneruje CSS
│   ├── _tokens.scss         # mapy: colors, fonts, font-sizes, spacing, radii, shadows, breakpoints
│   ├── _functions.scss      # color(), space(), radius(), rem()
│   ├── _mixins.scss         # mq(), focus-ring(), visually-hidden(), container()
│   └── _index.scss          # @forward
├── base/
│   ├── _root.scss           # :root custom properties z tokenů
│   ├── _reset.scss
│   ├── _fonts.scss          # @fontsource importy (self-hosted)
│   └── _typography.scss     # h1–h6, p, a, code, .eyebrow, .lead
├── layout/
│   ├── _container.scss
│   ├── _section.scss
│   ├── _header.scss
│   └── _footer.scss
├── components/
│   ├── _button.scss         # .btn, .btn--primary, .btn--ghost, .btn--link
│   ├── _badge.scss          # .availability-badge (+ --available/--limited/--booked), .tag, .chip
│   ├── _card.scss           # .card, .card--interactive
│   ├── _project-tile.scss   # .project-tile (+ stretched link)
│   ├── _timeline.scss
│   ├── _code-window.scss
│   ├── _lang-switch.scss
│   ├── _form.scss           # .field, .field__label, .field__input, .field__error, .checkbox
│   ├── _faq.scss
│   ├── _quote.scss
│   ├── _media.scss          # .media (img wrapper, poměry stran), .avatar
│   └── _steps.scss
└── pages/
    ├── _home.scss
    ├── _services.scss
    ├── _experience.scss
    ├── _case-study.scss
    ├── _legal.scss
    └── _error.scss
```

## Fonty a externí zdroje (GDPR)

- Fonty **self-hosted** přes npm balíčky `@fontsource-variable/inter`,
  `@fontsource-variable/space-grotesk`, `@fontsource-variable/jetbrains-mono` (subsety latin + latin-ext
  kvůli češtině a němčině). **Nikdy** Google Fonts CDN — design (`.dc.html`) je načítá z Googlu jen
  jako náhled, to se nepřebírá.
- Žádné externí skripty, CDN, analytika, embedy, tracking pixely. Ikony jako inline SVG Blade komponenta
  `<x-icon name="…"/>`.
- Cookies: jen technicky nutné (session, CSRF). Volba jazyka v URL, ne v cookie. Žádná cookie lišta
  není potřeba — **dokud se nepřidá něco, co ji vyžaduje** (pak nejdřív se mnou).

## Jazyky

- Locales: `de`, `en`, `cs`. Prefix v URL: `/de/…`, `/en/…`, `/cs/…`. Slugy jsou ve všech jazycích stejné
  (anglicky).
- `/` přesměruje podle `Accept-Language` na podporovaný jazyk, jinak na `de`.
  Zdrojový jazyk textů je `en` (`fallback_locale`).
- Texty UI a statických stránek: `lang/{locale}/*.php` (rozdělené po stránkách: `home.php`,
  `services.php`, …). Obsah z DB přes `spatie/laravel-translatable`.
- Každá stránka má `<html lang>`, `hreflang` alternates (+ `x-default` → `de`) a `canonical`.
- **Impressum a Datenschutz jsou jen německy** (závazné znění). V EN/CS verzi webu se zobrazí německý
  obsah s `lang="de"` na obsahovém kontejneru a krátkou poznámkou v daném jazyce, že platí německé znění.
- Překlady DE a CS navrhuješ ty; označ je v `docs/TODO-content.md` k revizi (zejména němčinu).

## Obrázky

- Komponenta `<x-picture>` generuje `<picture>` se zdroji AVIF + WebP + JPEG fallback, `width`/`height`,
  `loading="lazy"` (kromě hero: `fetchpriority="high"`), povinný `alt`.
- Fotky webu (portrét, při práci, …) se nahrávají v adminu (Website → Photos, `PhotoSettings`) i s alt texty;
  varianty (1× a 2× šířky) vytváří `BuildPhotoVariantsJob` jen pro změněné soubory. Bez nahrané fotky se
  použije výchozí z `resources/images/`, kterou zpracuje `php artisan images:build`. Presety v `config/images.php`.
- Do repozitáře necommituj originály větší než 2 MB — jen zpracované výstupy a zdroj v rozumné velikosti.

## Bezpečnost

- Kontaktní formulář: validace, honeypot (`spatie/laravel-honeypot`), rate limit (5 / hod / IP),
  žádný automatický e-mail odesílateli (nechceme posílat spam na cizí adresy).
- Neukládej IP adresy do DB. Zprávy se mažou po 12 měsících (`Prunable`).
- Admin: jediný uživatel, MFA ve Filamentu zapnuté, silné heslo, žádná registrace.
- Bezpečnostní hlavičky v middleware (CSP nejdřív `Report-Only`, ověř požadavky Livewire/Alpine),
  `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`. HSTS jen v produkci.
- Tajemství jen v `.env`. `.env.example` udržuj aktuální.

## Kvalita

- Před koncem každé fáze: `make pint`, `make stan` (0 chyb), `make test` (zelené).
- Testy (Pest) minimálně: routy všech stránek ve 3 jazycích vrací 200, přesměrování `/`, 404 stránka,
  kontaktní formulář (validace, honeypot, rate limit, uložení, zařazení mailu do fronty),
  „načíst další“ projekty, Filament resource stránky dostupné jen přihlášenému.
- Nepřidávej závislost, kterou jde nahradit pár řádky kódu.

## Co nedělat

- Nepřebírej inline styly ani `{{ }}` šablonovou syntaxi z `.dc.html` souborů — jsou jen reference.
- Nenačítej nic z Google (fonty, mapy, analytics).
- Neměň texty Impressum/Datenschutz bez pokynu (jen doplň placeholdery, když ti je dám).
- Neřeš produkční nasazení — fáze 12 v `PLAN.md` je zatím jen poznámka.

## Základ ze starteru

Projekt vznikl z repozitáře `jendasv/Laravel-filament-starter` (sdílená historie, remote `starter`).
Starter už obsahuje: Docker prostředí, Filament panel s loginem, MFA, resetem hesla a profilem, role a oprávnění,
zámek účtu po opakovaných pokusech, bezpečnostní hlavičky + CSP, log přihlášení, audit log, nastavení,
health kontroly, Horizon a zálohy. Podrobnosti v `README.md`.

- **Admin:** žádný uživatel se neseeduje a nejsou výchozí přihlašovací údaje. Admin se vytváří jen přes
  `make artisan cmd="app:create-admin"` (`make init` se na něj zeptá na konci). Lokálně je `ADMIN_MFA_REQUIRED=false`.
- **Oprávnění pro nové resources:** přidat do `config/access.php`, `permissions:sync`, policy dědí
  z `App\Policies\ResourcePolicy` (logy z `ReadOnlyResourcePolicy`). Panel má `strictAuthorization()`.
- **Fronty** běží přes Horizon (`queue` kontejner), plánované úlohy jsou v `routes/console.php`.
- **Testy** běží proti PostgreSQL databázi `testing`, ne SQLite.
- **Oddělení změn:**
  - Obecné úpravy (auth, Docker, bezpečnost, logy, …) patří do starteru. Do portfolia se přenesou
    přes `git pull starter main`.
  - Věci jen pro tento web se dělají jen tady. Kód webu dávej do vlastních souborů, aby merge ze starteru
    nekonfliktoval.
  - Obecná oprava nalezená tady = samostatný commit, který se pak `git cherry-pick`ne do starteru.
