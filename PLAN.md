# PLAN.md — implementace portfolia

Postup po fázích. Každá fáze končí **kritérii dokončení** — po jejich splnění Claude Code fázi zaškrtne,
shrne změny a zastaví se. Jan zkontroluje, commitne a pustí další fázi.

Pravidla viz `CLAUDE.md`, kontext viz `docs/decisions.md`, design viz `docs/design/`.

Stav: `[ ]` nezačato · `[~]` rozpracováno · `[x]` hotovo

---

## Fáze 0 — Příprava (dělá Jan, ne Claude Code)

- [x] Nainstalovat Docker Desktop (nebo Docker Engine + Compose v2), `make`, Git, PhpStorm, Claude Code.
- [x] Vytvořit adresář projektu s tímto balíčkem (`CLAUDE.md`, `PLAN.md`, `docs/`).
- [x] `git init`, první commit „docs: project brief“.

---

## Fáze 1 — Základ ze starteru

**Cíl:** projekt stojí na repozitáři `jendasv/Laravel-filament-starter` a `make init` spustí kompletní prostředí.

- [x] Sloučit starter do repozitáře se sdílenou historií (remote `starter`), `CLAUDE.md` portfolia zachovat
      a doplnit sekcí „Základ ze starteru“.
- [x] `.env.example`: `APP_NAME="Jan Svoboda"`, `COMPOSE_PROJECT_NAME=portfolio`, `APP_LOCALE=de`,
      `APP_FALLBACK_LOCALE=en`, `APP_FAKER_LOCALE=de_AT`.
- [x] `make init` → web na :8080, admin na :8080/admin, Mailpit na :8025; `make test`, `make stan`,
      `make pint` projdou.

Starter už obsahuje (v dalších fázích se jen rozšiřuje, nestaví znovu):

| Oblast | Ve starteru | Dotčená fáze |
|---|---|---|
| Docker (PHP 8.5 FPM, nginx, PostgreSQL 17, Redis, Mailpit, Vite), `Makefile`, Pest, Larastan 8, Pint | hotovo | — |
| Filament panel `/admin`: jen login, reset hesla, profil, MFA, žádná registrace | hotovo | 5 (barvy panelu, resources) |
| Role a oprávnění (`config/access.php`, `ResourcePolicy`), superadmin ze seederu | hotovo | 5 (oprávnění pro nové resources) |
| Zámek účtu po opakovaných pokusech o přihlášení, log přihlášení, audit log | hotovo | — |
| `spatie/laravel-settings` + ukázková `GeneralSettings` | hotovo | 5 (Availability/Contact/Site settings) |
| Bezpečnostní hlavičky, CSP Report-Only (nonce pro Vite/Livewire/Filament), HSTS v produkci | hotovo | 10 (jen ověřit/doladit CSP) |
| Fronty přes Horizon, scheduler (pruning logů, health, zálohy) | hotovo | 7 (mail přes frontu), 10 (sitemap) |
| Health kontroly, zálohy DB + `storage/app` | hotovo | — |
| GitLab CI (Pint, PHPStan, Pest na PostgreSQL, build assetů) | hotovo | — |

Testy běží proti PostgreSQL databázi `testing` (ne SQLite). Úpravy obecných věcí patří do starteru — viz `CLAUDE.md`.

---

## Fáze 2 — Frontend základ (Vite, SASS, fonty, layout)

**Cíl:** design systém v SASS a společný layout (hlavička, patička) podle návrhu.

- [x] Vite: entry `resources/scss/app.scss` + `resources/js/app.js` (veřejný web). `server.host = 0.0.0.0`,
      `hmr.host = localhost`, port 5173. Pokud HMR v Dockeru nereaguje, zapnout `watch.usePolling`.
- [x] `npm i -D sass-embedded` a fonty `@fontsource-variable/inter`, `@fontsource-variable/space-grotesk`,
      `@fontsource-variable/jetbrains-mono` (latin + latin-ext). Ověřit v DevTools, že se nic nenačítá z Googlu.
- [x] SASS struktura podle `CLAUDE.md`. `abstracts/_tokens.scss` přesně podle `docs/design/tokens.md`.
      Tokeny → CSS custom properties v `base/_root.scss`.
- [x] Mixiny `mq()`, `focus-ring()`, `visually-hidden()`, `container()`; funkce `color()`, `space()`, `rem()`.
- [x] Layout `resources/views/components/layouts/site.blade.php` (`<x-layouts.site>`): `<html lang>`, meta, skip link, `<x-site.header>`,
      `<main id="content">`, `<x-site.footer>`.
- [x] Komponenty (Blade + SCSS): `button`, `availability-badge`, `card`, `tag`, `code-window`, `icon`,
      `section-heading` (eyebrow + nadpis + volitelný odkaz), `media` / `avatar`.
- [x] Hlavička podle `Header.dc.html`: logo `jan.svoboda`, navigace (Services, Stack, Experience, Projects,
      Contact) s aktivní položkou, přepínač jazyka jako dropdown (Alpine) s odkazy na stejnou stránku v jiném
      jazyce. Na mobilu hamburger menu.
- [x] Patička podle `Footer.dc.html`.
- [x] Vývojová stránka `/_styleguide` (jen `APP_ENV=local`) se všemi komponentami.

**Hotovo, když:** styleguide odpovídá návrhu (barvy, typografie, tlačítka, karty, odznak), na 390 px nic
nepřetéká, klávesnicí jde projít navigace i dropdown, v Blade nejsou inline styly.

---

## Fáze 3 — Jazyky a routing

- [x] Middleware `SetLocale`, route group `/{locale}` s omezením `de|en|cs`, pojmenované routy (`home`,
      `services`, `stack`, `experience`, `projects.index`, `projects.show`, `contact`, `impressum`, `datenschutz`).
- [x] `/` → redirect podle `Accept-Language`, fallback `de`.
- [x] Helper pro URL stejné stránky v jiném jazyce (pro přepínač a `hreflang`).
- [x] Komponenta `<x-seo>`: `title`, `description`, `canonical`, `hreflang` (de, en, cs, `x-default`→de).
- [x] `lang/{de,en,cs}/` — soubory `common.php`, `nav.php` a pro každou stránku zvlášť.

**Hotovo, když:** všechny routy existují ve 3 jazycích (zatím s prázdnou šablonou), přepínač vede na
správnou URL, testy routingu a přesměrování projdou.

---

## Fáze 4 — Statické stránky

Texty převzít z `docs/design/pages/*.dc.html` do `lang/en/*.php` (zdroj). DE a CS zatím zkopírovat z EN
(překlad je fáze 9). Placeholdery `[…]` nechat a vypsat do `docs/TODO-content.md`.

- [x] Úvodní stránka (`Main.dc.html`): hero s portrétem a code window, Stack (5 dlaždic vč. AI),
      Experience (zkrácená časová osa), Projects (3 vybrané z DB — zatím statické pole, napojí fáze 6),
      Services (4 karty), Contact CTA s avatarem.
- [x] Services (`Services.dc.html`): 4 služby s kotvami `#build`, `#modernise`, `#integrate`, `#maintain`,
      postup (4 kroky), „Who you work with“, ceny **za přepínačem** (`show_pricing`, výchozí false),
      reference a FAQ (data z DB ve fázi 6).
- [x] Stack (`Stack.dc.html`): 7 bloků.
- [x] Experience (`About.dc.html`): příběh + citát, časová osa (8 položek), Beyond the code, jazyky,
      certifikáty a kurzy, CV ke stažení (soubor z nastavení, fáze 5).
- [x] Impressum a Datenschutz (`Impressum.dc.html`, `Datenschutz.dc.html`) — **německy, beze změn textu**.
      Proměnné údaje (e-mail, adresa) ze settings. V EN/CS verzi poznámka o závazném německém znění.
- [x] Chybové stránky `errors/404.blade.php` (s hlavičkou a patičkou) a `errors/500.blade.php`
      (samostatná, bez DB, bez překladů z DB, jen statický HTML + CSS) podle `Error.dc.html`.

**Hotovo, když:** všechny statické stránky odpovídají návrhu na desktopu i 390 px, testy vrací 200 ve všech
jazycích, 404 vrací vlastní stránku.

---

## Fáze 5 — Data a administrace (Filament)

- [x] Filament panel, MFA a admin účet jsou ze starteru (superadmin ze seederu). Zbývá barvy panelu sladit
      s akcentem `#F2B544` a nové resources napojit na oprávnění (`config/access.php` + policy z `ResourcePolicy`).
- [x] `spatie/laravel-translatable` — pro formuláře ve Filamentu ověř, zda existuje udržovaný translatable
      plugin pro Filament 5. Pokud ne, použij záložky (Tabs) DE / EN / CS s poli pro každý jazyk.
- [x] Modely, migrace, factories, seedery (obsah z návrhu):

  | Model | Pole (zkráceně) |
  |---|---|
  | `Project` | slug, kind*, title*, summary*, points* (pole), stack, url (nullable, externí), is_featured, sort, is_published, screenshot (media) |
  | `CaseStudy` | project_id, client, role, period, stack, problem*, solution*, decisions* (pole), result*, takeaway*, metrics (repeater: value, label*), hero image (media) |
  | `Reference` | quote*, name, role, company, sort, is_published |
  | `Faq` | question*, answer*, page (enum: services), sort, is_published |
  | `ContactMessage` | name, email, company, topic (enum), message, read_at, timestamps — `Prunable` po 12 měsících |

  `*` = překládané (JSON).
- [x] Settings (`spatie/laravel-settings` + Filament settings stránky):
  - `AvailabilitySettings`: status (`available` / `limited` / `booked`), until* (text, např. „February 2027“).
  - `ContactSettings`: email, street, postal_code, city, github_url, linkedin_url, cv (soubor PDF).
  - `SiteSettings`: show_pricing (bool), show_references (bool).
- [x] Filament resources: Projects (s relation managerem / sekcí pro CaseStudy, řazení drag & drop),
      References, Faqs, ContactMessages (jen čtení + „označit jako přečtené“, badge s počtem nepřečtených).
- [x] `spatie/laravel-medialibrary` + Filament plugin pro upload screenshotů, konverze `thumb` (WebP/AVIF).

**Hotovo, když:** v adminu jde spravovat vše výše, seedery naplní obsah z návrhu, PHPStan bez chyb.

---

## Fáze 6 — Dynamické stránky

- [x] Projects (`Projects.dc.html`): mřížka dlaždic z DB, 3 na stránku. **„Show more projects“** jako
      Livewire komponenta (`perPage += 3`), spinner a `aria-live` text „Showing X of Y projects“.
      Bez JS funguje fallback odkaz `?page=2`.
- [x] Dlaždice: externí URL → celá dlaždice je odkaz do nové záložky (ikona ↗, `rel="noopener"`);
      dlaždice s případovou studií → odkaz na `/projects/{slug}` (štítek „Case study“, ikona →);
      bez odkazu → statická. Stretched link podle `tokens.md`.
- [x] Případová studie (`CaseStudy.dc.html`) z `CaseStudy` modelu, včetně schématu front jako HTML prvků.
- [x] Úvodní stránka: 3 projekty `is_featured`, odznak dostupnosti ze settings.
- [x] Odznak dostupnosti všude, kde je v návrhu (hero, Services, Contact, mobil) — jedna Blade komponenta.
- [x] Reference a FAQ na Services z DB; sekce se skryje, když nejsou data nebo je vypnutá v nastavení.

**Hotovo, když:** změna v adminu se projeví na webu, „načíst další“ funguje s JS i bez něj, testy projdou.

---

## Fáze 7 — Kontaktní formulář

- [x] Livewire komponenta podle `Contact.dc.html`: name*, email*, company, topic (enum podle služeb +
      „Job opportunity“, „Something else“), message*, checkbox „I have read the privacy policy“*.
- [x] Validace (server), chybové hlášky u polí, stav „odesláno“ s tlačítkem „Send another message“.
- [x] Honeypot (`spatie/laravel-honeypot`), rate limit 5 / hod / IP (bez ukládání IP do DB).
- [x] Uložení `ContactMessage`, notifikační e-mail na adresu ze `ContactSettings` přes **frontu**.
      Žádný e-mail odesílateli.
- [x] Ověřit v Mailpitu.
- [x] **Datenschutz:** připravit návrh úpravy sekce 4 (ukládání zpráv v DB, doba uložení 12 měsíců)
      do `docs/TODO-content.md` — text na webu neměnit, dokud ho Jan neschválí.

**Hotovo, když:** formulář funguje, chyby se zobrazí u polí, e-mail dorazí do Mailpitu, testy pokrývají
validaci, honeypot, rate limit, uložení a frontu.

---

## Fáze 8 — Obrázky

**Cíl:** fotky jsou rychlé, ostré na retina displejích a jdou snadno vyměnit.

- [x] Náhledové obrázky z `docs/design/images/` zkopírovat do `resources/images/`:

  | Soubor | Použití | Poměr | Skutečná fotka (min.) |
  |---|---|---|---|
  | `photo-portrait.jpg` | hero, Services avatar, kontakt, mobil | 4:5 | 1760 × 2200 |
  | `photo-at-work.jpg` | příběh (Experience) | 3:4 | 1800 × 2400 |
  | `photo-whiteboard.jpg` | Services — „Who you work with“ | 4:5 | 1760 × 2200 |
  | `photo-hobby-1/2/3.jpg` | Beyond the code | 4:5 | 1760 × 2200 |

- [x] Artisan příkaz `images:build` (Intervention Image v3 nebo GD): ze zdroje vygeneruje do
      `public/images/` varianty **AVIF, WebP, JPEG** v šířkách 1× a 2× podle místa použití
      (hero 440/880 px, příběh 340/680, koníčky 380/760, avatar 72/144). Přeskočí nezměněné soubory.
- [x] Blade komponenta `<x-picture name="portrait" :sizes="…" alt="…" />` → `<picture>` se `srcset`,
      `width`/`height`, `loading="lazy"` / `fetchpriority="high"` u hero.
- [x] Ořez přes CSS: `object-fit: cover`, avatar `object-position: 50% 18%`.
- [x] Alt texty v překladových souborech (ne natvrdo v šabloně).
- [x] Screenshoty projektů přes medialibrary (fáze 5), stejné formáty.
- [x] Doplnit do `docs/setup.md` sekci „Jak vyměnit fotky“: nahrát nový soubor se stejným názvem do
      `resources/images/`, spustit `make artisan cmd="images:build"`, commitnout.

**Doporučení pro focení (pro Jana):** přirozené světlo, klidné tmavší pozadí (ladí s webem), portrét
s pohledem do objektivu, ostatní fotky neformálně. Ukládat v nejvyšší kvalitě, ořez dělá web.

**Hotovo, když:** Lighthouse nehlásí neoptimalizované obrázky, CLS ≈ 0, výměna fotky = 1 soubor + 1 příkaz.

---

## Fáze 9 — Překlady

- [x] Přeložit všechny `lang/en/*.php` do `de` a `cs` a obsah seederů (projekty, FAQ, …).
      Tón: profesionální, přímý, bez marketingových frází. Němčina rakouská/neutrální (ne „Sie“ ↔ „du“ mix — vykat).
- [x] Impressum a Datenschutz **nepřekládat**.
- [x] Seznam míst k revizi do `docs/TODO-content.md` (sekce „Review DE“, „Review CS“).

**Hotovo, když:** web je kompletně ve 3 jazycích, žádný klíč nepadá na fallback (test na chybějící klíče).

---

## Fáze 10 — SEO, přístupnost, bezpečnost

- [x] Unikátní `title` a `description` pro každou stránku a jazyk.
- [x] Open Graph + Twitter meta, OG obrázek 1200 × 630 (vygenerovat jednoduchý v barvách webu).
- [x] JSON-LD: `Person` + `ProfessionalService` (jméno, obor, město, odkazy, jazyky).
- [x] `spatie/laravel-sitemap` — sitemap všech stránek a projektů ve 3 jazycích (s `hreflang`),
      generovat schedulerem denně. `robots.txt` s odkazem na sitemap, `Disallow: /admin`.
- [x] Favicon (SVG + PNG), `apple-touch-icon`, `site.webmanifest` — motiv `jan.svoboda` / iniciály v akcentu.
- [x] Přístupnost: skip link, `:focus-visible`, `prefers-reduced-motion`, kontrasty, labely, `aria-current`.
- [x] Bezpečnostní hlavičky jsou ze starteru (`SecurityHeaders`, `config/security.php`). Ověřit, že CSP
      nehlásí porušení na veřejném webu (`storage/logs/security-*.log`), případně doplnit zdroje a přepnout na vynucování.

**Hotovo, když:** Lighthouse (mobil) Performance ≥ 90, Accessibility ≥ 95, Best Practices ≥ 95, SEO 100
na úvodní stránce, Services a Projects; CSP neloguje porušení při běžném používání.

> Stav (2026-12-01): CSP je stále `Report-Only` — při procházení přes curl žádné porušení, všechny skripty
> mají nonce. Přepnutí na vynucování (`CSP_REPORT_ONLY=false`) a Lighthouse audit čekají na ruční kontrolu
> v prohlížeči (headless Chrome v tomto prostředí nešel spustit). Viz `docs/TODO-content.md`.

---

## Fáze 11 — Kontrola kvality

- [x] PHPStan level 8 — 0 chyb, Pint čistý, Pest zelený.
- [ ] Ruční průchod (Jan — automaticky ověřeno jen HTTP 200 všech stránek ve 3 jazycích, formulář a admin přes testy): všechny stránky ve 3 jazycích na 1440 px a 390 px, klávesnice, formulář, admin.
  - [x] 390 px (mobil), klávesnice, odeslání formuláře — ověřil Jan 2026-12-01.
  - [x] Úprava podle návrhu: kontakt, hero, timeline, rozestupy nadpis → text → akce.
  - [ ] 1440 px: zbývající stránky proti návrhu (Services, Stack, Experience, Projects, detail, 404, právní).
  - [ ] Admin.
- [x] `docs/TODO-content.md` aktuální (placeholdery, revize překladů, Datenschutz úprava).
- [x] `README.md` projektu: jak spustit, příkazy, struktura.

---

## Fáze 12 — Produkční nasazení (Contabo)

Rozhodnutí v `docs/decisions.md`, postup krok za krokem v `docs/deploy.md`.

**Připraveno v repu**
- [x] `compose.prod.yaml` (caddy, app, queue, scheduler, db, redis), `docker/caddy/` (HTTPS přes Let's Encrypt)
- [x] `.env.production.example`
- [x] GitHub Actions `.github/workflows/ci.yml`: Pint, PHPStan, Pest, assets → build image do ghcr.io →
      smoke test produkčního image → deploy přes SSH + health check
- [x] `deploy/setup-server.sh` (nastavení serveru), `deploy/deploy.sh` (deploy + rollback),
      `deploy/smoke-test.sh`, `deploy/push-content.sh` (přenos obsahu)
- [x] Lokálně ověřeno: produkční stack na `https://localhost:8443`, smoke test, deploy skript, přenos obsahu,
      nastavení serveru v kontejneru Ubuntu 24.04

**Ruční kroky (Jan)**
- [x] Doména `js-entwicklung.at`
- [x] Contabo Cloud VPS 4 objednán (EU, Ubuntu, Auto Backup)
- [ ] Contabo: AVV v panelu
- [ ] `deploy/setup-server.sh` na serveru
- [ ] DNS (A, případně AAAA, www, SPF/DKIM pro e-mail)
- [ ] E-mailový poskytovatel (SMTP)
- [ ] GitHub: environment `production` (secrets `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS`; variables `DEPLOY_HOST`, `APP_DOMAIN`)
- [ ] Server: `.env`, první deploy, zveřejnit balíčky v ghcr.io (nebo `docker login`), `AccessSeeder`, `app:create-admin`
- [ ] Přenos obsahu z lokálu: `deploy/push-content.sh deploy@<IP>`
- [ ] Uptime monitoring
- [ ] Datenschutz: `[HOSTING-ANBIETER]`, `[E-MAIL-ANBIETER]` (až na pokyn), skutečný e-mail a adresa do Impressa
