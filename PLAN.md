# PLAN.md — implementace portfolia

Postup po fázích. Každá fáze končí **kritérii dokončení** — po jejich splnění Claude Code fázi zaškrtne,
shrne změny a zastaví se. Jan zkontroluje, commitne a pustí další fázi.

Pravidla viz `CLAUDE.md`, kontext viz `docs/decisions.md`, design viz `docs/design/`.

Stav: `[ ]` nezačato · `[~]` rozpracováno · `[x]` hotovo

---

## Fáze 0 — Příprava (dělá Jan, ne Claude Code)

- [ ] Nainstalovat Docker Desktop (nebo Docker Engine + Compose v2), `make`, Git, PhpStorm, Claude Code.
- [ ] Vytvořit prázdný adresář projektu, nakopírovat do něj tento balíček (`CLAUDE.md`, `PLAN.md`, `docs/`).
- [ ] `git init`, první commit „docs: project brief“.
- [ ] Postup v `docs/setup.md`.

---

## Fáze 1 — Docker prostředí a kostra Laravelu

**Cíl:** `make up` spustí kompletní lokální prostředí a na `http://localhost:8080` běží čistý Laravel.

- [ ] Nainstalovat Laravel 13 do kořene repozitáře **bez přepsání** `CLAUDE.md`, `PLAN.md`, `docs/`
      (vytvořit v dočasném adresáři přes kontejner s Composerem a přesunout).
- [ ] `docker/php/Dockerfile` — multi-stage:
  - `base`: `php:8.5-fpm-alpine`, rozšíření `pdo_pgsql`, `pgsql`, `intl`, `zip`, `bcmath`, `exif`, `pcntl`,
    `opcache`, `gd` (s podporou **jpeg, webp, avif**, freetype), `redis` (PECL). Uživatel s `UID`/`GID`
    z build argumentů (aby soubory v projektu nepatřily rootovi).
  - `dev`: Composer, volitelně Xdebug (`ARG XDEBUG=0`), `php.ini` pro vývoj.
  - `prod`: zatím jen kostra s TODO (řeší fáze 12).
- [ ] `docker/nginx/default.conf` — Laravel `public/`, `client_max_body_size 20m`, gzip.
- [ ] `compose.yaml` se službami:

  | Služba | Image / příkaz | Port |
  |---|---|---|
  | `app` | PHP-FPM (`dev` target) | — |
  | `web` | `nginx:alpine` | `8080:80` |
  | `db` | `postgres:17-alpine`, pojmenovaný volume | `5432` |
  | `redis` | `redis:7-alpine` | — |
  | `queue` | stejný image jako `app`, `php artisan queue:work --tries=3` | — |
  | `scheduler` | stejný image, `php artisan schedule:work` | — |
  | `mailpit` | `axllent/mailpit` | `8025` (UI), `1025` (SMTP) |
  | `node` | `node:22-alpine`, `npm run dev -- --host` | `5173` |

- [ ] `Makefile` s cíli z `CLAUDE.md` (`up`, `down`, `build`, `sh`, `artisan`, `composer`, `npm`, `test`, `stan`,
      `pint`, `fresh`, `logs`).
- [ ] `.env.example`: `DB_CONNECTION=pgsql`, `DB_HOST=db`, `REDIS_HOST=redis`, `QUEUE_CONNECTION=redis`,
      `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `MAIL_HOST=mailpit`, `MAIL_PORT=1025`,
      `APP_URL=http://localhost:8080`, `APP_LOCALE=de`, `APP_FALLBACK_LOCALE=en`.
- [ ] Nástroje: Pest, Larastan (level 8, `phpstan.neon`), Pint (`pint.json`, preset `laravel` + `declare_strict_types`).
- [ ] `.editorconfig`, `.gitignore` (vč. `node_modules`, `public/build`, `.env`, `storage/*.key`).

**Hotovo, když:** `make up` → Laravel na :8080, Mailpit na :8025, `make test`, `make stan`, `make pint`
projdou, `make fresh` proběhne proti PostgreSQL.

---

## Fáze 2 — Frontend základ (Vite, SASS, fonty, layout)

**Cíl:** design systém v SASS a společný layout (hlavička, patička) podle návrhu.

- [ ] Vite: entry `resources/scss/app.scss` + `resources/js/app.js` (veřejný web). `server.host = 0.0.0.0`,
      `hmr.host = localhost`, port 5173. Pokud HMR v Dockeru nereaguje, zapnout `watch.usePolling`.
- [ ] `npm i -D sass-embedded` a fonty `@fontsource-variable/inter`, `@fontsource-variable/space-grotesk`,
      `@fontsource-variable/jetbrains-mono` (latin + latin-ext). Ověřit v DevTools, že se nic nenačítá z Googlu.
- [ ] SASS struktura podle `CLAUDE.md`. `abstracts/_tokens.scss` přesně podle `docs/design/tokens.md`.
      Tokeny → CSS custom properties v `base/_root.scss`.
- [ ] Mixiny `mq()`, `focus-ring()`, `visually-hidden()`, `container()`; funkce `color()`, `space()`, `rem()`.
- [ ] Layout `resources/views/layouts/site.blade.php`: `<html lang>`, meta, skip link, `<x-site.header>`,
      `<main id="content">`, `<x-site.footer>`.
- [ ] Komponenty (Blade + SCSS): `button`, `availability-badge`, `card`, `tag`, `code-window`, `icon`,
      `section-heading` (eyebrow + nadpis + volitelný odkaz), `media` / `avatar`.
- [ ] Hlavička podle `Header.dc.html`: logo `jan.svoboda`, navigace (Services, Stack, Experience, Projects,
      Contact) s aktivní položkou, přepínač jazyka jako dropdown (Alpine) s odkazy na stejnou stránku v jiném
      jazyce. Na mobilu hamburger menu.
- [ ] Patička podle `Footer.dc.html`.
- [ ] Vývojová stránka `/_styleguide` (jen `APP_ENV=local`) se všemi komponentami.

**Hotovo, když:** styleguide odpovídá návrhu (barvy, typografie, tlačítka, karty, odznak), na 390 px nic
nepřetéká, klávesnicí jde projít navigace i dropdown, v Blade nejsou inline styly.

---

## Fáze 3 — Jazyky a routing

- [ ] Middleware `SetLocale`, route group `/{locale}` s omezením `de|en|cs`, pojmenované routy (`home`,
      `services`, `stack`, `experience`, `projects.index`, `projects.show`, `contact`, `impressum`, `datenschutz`).
- [ ] `/` → redirect podle `Accept-Language`, fallback `de`.
- [ ] Helper pro URL stejné stránky v jiném jazyce (pro přepínač a `hreflang`).
- [ ] Komponenta `<x-seo>`: `title`, `description`, `canonical`, `hreflang` (de, en, cs, `x-default`→de).
- [ ] `lang/{de,en,cs}/` — soubory `common.php`, `nav.php` a pro každou stránku zvlášť.

**Hotovo, když:** všechny routy existují ve 3 jazycích (zatím s prázdnou šablonou), přepínač vede na
správnou URL, testy routingu a přesměrování projdou.

---

## Fáze 4 — Statické stránky

Texty převzít z `docs/design/pages/*.dc.html` do `lang/en/*.php` (zdroj). DE a CS zatím zkopírovat z EN
(překlad je fáze 9). Placeholdery `[…]` nechat a vypsat do `docs/TODO-content.md`.

- [ ] Úvodní stránka (`Main.dc.html`): hero s portrétem a code window, Stack (5 dlaždic vč. AI),
      Experience (zkrácená časová osa), Projects (3 vybrané z DB — zatím statické pole, napojí fáze 6),
      Services (4 karty), Contact CTA s avatarem.
- [ ] Services (`Services.dc.html`): 4 služby s kotvami `#build`, `#modernise`, `#integrate`, `#maintain`,
      postup (4 kroky), „Who you work with“, ceny **za přepínačem** (`show_pricing`, výchozí false),
      reference a FAQ (data z DB ve fázi 6).
- [ ] Stack (`Stack.dc.html`): 7 bloků.
- [ ] Experience (`About.dc.html`): příběh + citát, časová osa (8 položek), Beyond the code, jazyky,
      certifikáty a kurzy, CV ke stažení (soubor z nastavení, fáze 5).
- [ ] Impressum a Datenschutz (`Impressum.dc.html`, `Datenschutz.dc.html`) — **německy, beze změn textu**.
      Proměnné údaje (e-mail, adresa) ze settings. V EN/CS verzi poznámka o závazném německém znění.
- [ ] Chybové stránky `errors/404.blade.php` (s hlavičkou a patičkou) a `errors/500.blade.php`
      (samostatná, bez DB, bez překladů z DB, jen statický HTML + CSS) podle `Error.dc.html`.

**Hotovo, když:** všechny statické stránky odpovídají návrhu na desktopu i 390 px, testy vrací 200 ve všech
jazycích, 404 vrací vlastní stránku.

---

## Fáze 5 — Data a administrace (Filament)

- [ ] Filament 5 panel na `/admin`, jediný uživatel (`make artisan cmd="make:filament-user"`), **MFA zapnuté**,
      bez registrace. Barvy panelu sladit s akcentem `#F2B544`.
- [ ] `spatie/laravel-translatable` — pro formuláře ve Filamentu ověř, zda existuje udržovaný translatable
      plugin pro Filament 5. Pokud ne, použij záložky (Tabs) DE / EN / CS s poli pro každý jazyk.
- [ ] Modely, migrace, factories, seedery (obsah z návrhu):

  | Model | Pole (zkráceně) |
  |---|---|
  | `Project` | slug, kind*, title*, summary*, points* (pole), stack, url (nullable, externí), is_featured, sort, is_published, screenshot (media) |
  | `CaseStudy` | project_id, client, role, period, stack, problem*, solution*, decisions* (pole), result*, takeaway*, metrics (repeater: value, label*), hero image (media) |
  | `Reference` | quote*, name, role, company, sort, is_published |
  | `Faq` | question*, answer*, page (enum: services), sort, is_published |
  | `ContactMessage` | name, email, company, topic (enum), message, read_at, timestamps — `Prunable` po 12 měsících |

  `*` = překládané (JSON).
- [ ] Settings (`spatie/laravel-settings` + Filament settings stránky):
  - `AvailabilitySettings`: status (`available` / `limited` / `booked`), until* (text, např. „February 2027“).
  - `ContactSettings`: email, street, postal_code, city, github_url, linkedin_url, cv (soubor PDF).
  - `SiteSettings`: show_pricing (bool), show_references (bool).
- [ ] Filament resources: Projects (s relation managerem / sekcí pro CaseStudy, řazení drag & drop),
      References, Faqs, ContactMessages (jen čtení + „označit jako přečtené“, badge s počtem nepřečtených).
- [ ] `spatie/laravel-medialibrary` + Filament plugin pro upload screenshotů, konverze `thumb` (WebP/AVIF).

**Hotovo, když:** v adminu jde spravovat vše výše, seedery naplní obsah z návrhu, PHPStan bez chyb.

---

## Fáze 6 — Dynamické stránky

- [ ] Projects (`Projects.dc.html`): mřížka dlaždic z DB, 3 na stránku. **„Show more projects“** jako
      Livewire komponenta (`perPage += 3`), spinner a `aria-live` text „Showing X of Y projects“.
      Bez JS funguje fallback odkaz `?page=2`.
- [ ] Dlaždice: externí URL → celá dlaždice je odkaz do nové záložky (ikona ↗, `rel="noopener"`);
      dlaždice s případovou studií → odkaz na `/projects/{slug}` (štítek „Case study“, ikona →);
      bez odkazu → statická. Stretched link podle `tokens.md`.
- [ ] Případová studie (`CaseStudy.dc.html`) z `CaseStudy` modelu, včetně schématu front jako HTML prvků.
- [ ] Úvodní stránka: 3 projekty `is_featured`, odznak dostupnosti ze settings.
- [ ] Odznak dostupnosti všude, kde je v návrhu (hero, Services, Contact, mobil) — jedna Blade komponenta.
- [ ] Reference a FAQ na Services z DB; sekce se skryje, když nejsou data nebo je vypnutá v nastavení.

**Hotovo, když:** změna v adminu se projeví na webu, „načíst další“ funguje s JS i bez něj, testy projdou.

---

## Fáze 7 — Kontaktní formulář

- [ ] Livewire komponenta podle `Contact.dc.html`: name*, email*, company, topic (enum podle služeb +
      „Job opportunity“, „Something else“), message*, checkbox „I have read the privacy policy“*.
- [ ] Validace (server), chybové hlášky u polí, stav „odesláno“ s tlačítkem „Send another message“.
- [ ] Honeypot (`spatie/laravel-honeypot`), rate limit 5 / hod / IP (bez ukládání IP do DB).
- [ ] Uložení `ContactMessage`, notifikační e-mail na adresu ze `ContactSettings` přes **frontu**.
      Žádný e-mail odesílateli.
- [ ] Ověřit v Mailpitu.
- [ ] **Datenschutz:** připravit návrh úpravy sekce 4 (ukládání zpráv v DB, doba uložení 12 měsíců)
      do `docs/TODO-content.md` — text na webu neměnit, dokud ho Jan neschválí.

**Hotovo, když:** formulář funguje, chyby se zobrazí u polí, e-mail dorazí do Mailpitu, testy pokrývají
validaci, honeypot, rate limit, uložení a frontu.

---

## Fáze 8 — Obrázky

**Cíl:** fotky jsou rychlé, ostré na retina displejích a jdou snadno vyměnit.

- [ ] Náhledové obrázky z `docs/design/images/` zkopírovat do `resources/images/`:

  | Soubor | Použití | Poměr | Skutečná fotka (min.) |
  |---|---|---|---|
  | `photo-portrait.jpg` | hero, Services avatar, kontakt, mobil | 4:5 | 1760 × 2200 |
  | `photo-at-work.jpg` | příběh (Experience) | 3:4 | 1800 × 2400 |
  | `photo-whiteboard.jpg` | Services — „Who you work with“ | 4:5 | 1760 × 2200 |
  | `photo-hobby-1/2/3.jpg` | Beyond the code | 4:5 | 1760 × 2200 |

- [ ] Artisan příkaz `images:build` (Intervention Image v3 nebo GD): ze zdroje vygeneruje do
      `public/images/` varianty **AVIF, WebP, JPEG** v šířkách 1× a 2× podle místa použití
      (hero 440/880 px, příběh 340/680, koníčky 380/760, avatar 72/144). Přeskočí nezměněné soubory.
- [ ] Blade komponenta `<x-picture name="portrait" :sizes="…" alt="…" />` → `<picture>` se `srcset`,
      `width`/`height`, `loading="lazy"` / `fetchpriority="high"` u hero.
- [ ] Ořez přes CSS: `object-fit: cover`, avatar `object-position: 50% 18%`.
- [ ] Alt texty v překladových souborech (ne natvrdo v šabloně).
- [ ] Screenshoty projektů přes medialibrary (fáze 5), stejné formáty.
- [ ] Doplnit do `docs/setup.md` sekci „Jak vyměnit fotky“: nahrát nový soubor se stejným názvem do
      `resources/images/`, spustit `make artisan cmd="images:build"`, commitnout.

**Doporučení pro focení (pro Jana):** přirozené světlo, klidné tmavší pozadí (ladí s webem), portrét
s pohledem do objektivu, ostatní fotky neformálně. Ukládat v nejvyšší kvalitě, ořez dělá web.

**Hotovo, když:** Lighthouse nehlásí neoptimalizované obrázky, CLS ≈ 0, výměna fotky = 1 soubor + 1 příkaz.

---

## Fáze 9 — Překlady

- [ ] Přeložit všechny `lang/en/*.php` do `de` a `cs` a obsah seederů (projekty, FAQ, …).
      Tón: profesionální, přímý, bez marketingových frází. Němčina rakouská/neutrální (ne „Sie“ ↔ „du“ mix — vykat).
- [ ] Impressum a Datenschutz **nepřekládat**.
- [ ] Seznam míst k revizi do `docs/TODO-content.md` (sekce „Review DE“, „Review CS“).

**Hotovo, když:** web je kompletně ve 3 jazycích, žádný klíč nepadá na fallback (test na chybějící klíče).

---

## Fáze 10 — SEO, přístupnost, bezpečnost

- [ ] Unikátní `title` a `description` pro každou stránku a jazyk.
- [ ] Open Graph + Twitter meta, OG obrázek 1200 × 630 (vygenerovat jednoduchý v barvách webu).
- [ ] JSON-LD: `Person` + `ProfessionalService` (jméno, obor, město, odkazy, jazyky).
- [ ] `spatie/laravel-sitemap` — sitemap všech stránek a projektů ve 3 jazycích (s `hreflang`),
      generovat schedulerem denně. `robots.txt` s odkazem na sitemap, `Disallow: /admin`.
- [ ] Favicon (SVG + PNG), `apple-touch-icon`, `site.webmanifest` — motiv `jan.svoboda` / iniciály v akcentu.
- [ ] Přístupnost: skip link, `:focus-visible`, `prefers-reduced-motion`, kontrasty, labely, `aria-current`.
- [ ] Middleware bezpečnostních hlaviček (CSP **Report-Only**, ověřit Livewire/Alpine), `X-Content-Type-Options`,
      `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `X-Frame-Options: DENY`.

**Hotovo, když:** Lighthouse (mobil) Performance ≥ 90, Accessibility ≥ 95, Best Practices ≥ 95, SEO 100
na úvodní stránce, Services a Projects; CSP neloguje porušení při běžném používání.

---

## Fáze 11 — Kontrola kvality

- [ ] PHPStan level 8 — 0 chyb, Pint čistý, Pest zelený.
- [ ] Ruční průchod: všechny stránky ve 3 jazycích na 1440 px a 390 px, klávesnice, formulář, admin.
- [ ] `docs/TODO-content.md` aktuální (placeholdery, revize překladů, Datenschutz úprava).
- [ ] `README.md` projektu: jak spustit, příkazy, struktura.

---

## Fáze 12 — Produkční nasazení (zatím neplánováno)

Rozhodne Jan později (viz `docs/decisions.md`). Až se rozhodne, doplnit sem:

- výběr hostingu (VPS v EU + Coolify / Forge + VPS / jiné),
- `prod` target Dockerfilu (multi-stage, `npm run build`, `composer install --no-dev -o`, OPcache, bez Xdebugu),
- proměnné prostředí, HTTPS a HSTS, zálohy PostgreSQL, monitoring, deploy z GitLabu,
- doplnění hostingu a e-mailového poskytovatele do Datenschutz (placeholdery `[HOSTING-ANBIETER]`,
  `[E-MAIL-ANBIETER]`) a skutečného e-mailu a adresy do impressa.
