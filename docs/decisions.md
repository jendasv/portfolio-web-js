# Rozhodnutí a kontext

Krátký záznam toho, co je rozhodnuté a proč. Při změně rozhodnutí přidej nový řádek s datem,
starý nemaž.

## Podnikání a právo (Rakousko)

- Jan je **Einzelunternehmer** od 1. 12. 2026, živnost „Dienstleistungen in der automatischen
  Datenverarbeitung und Informationstechnik“, Wirtschaftskammer Kärnten, Fachgruppe UBIT,
  Gewerbebehörde: Magistrat Klagenfurt am Wörthersee.
- **Kleinunternehmer** (§ 6 Abs. 1 Z 27 UStG) → žádné DPH, **žádná UID** v impressu. Ceny jsou konečné.
- Impressum podle § 5 ECG, § 63 GewO a § 25 MedienG (malý web). Vyžaduje e-mail + druhý kontakt
  (kontaktní formulář stačí). **Odkaz na EU ODR platformu nepatří** (nařízení zrušeno k 20. 7. 2025).
- Datenschutzerklärung podle DSGVO, DSG a § 165 Abs. 3 TKG 2021. Dozorový úřad: Österreichische
  Datenschutzbehörde, Barichgasse 40–42, 1030 Wien.
- Cookie lišta není potřeba, dokud web používá jen technicky nutné cookies.
- E-mail v impressu je zatím smyšlený: `kontakt@jansvoboda.example`. Adresa je placeholder.
- Právní texty nechá Jan zkontrolovat (WKO Gründerservice). Neměnit bez pokynu.

## Obsah

- Na kontaktní stránce **není e-mail ani telefon** — jen formulář. E-mail je pouze v impressu.
- Texty webu jsou zdrojově anglicky, DE a CS navrhuje Claude Code, Jan je zreviduje.
- Certifikát „Secure Coding“ **není certifikace**, ale kurz postavený na OWASP — tak ho i označovat.
- Kurz/certifikáty, zkušenosti a data pozic odpovídají Janovu CV (2strannému). Projekty tropeninstitut.de,
  tropenfit.de a Zovly v CV nejsou — jsou na konci seznamu projektů.
- Případová studie (RabbitMQ, Topforsport) vychází z práce v pracovním poměru — metriky jsou placeholdery,
  nezveřejňovat interní detaily bývalého zaměstnavatele.
- Ceny (sekce „Ways to work together“) jsou v návrhu, ale na webu zatím skryté (přepínač v nastavení).
- Reference jen skutečné a se souhlasem. Dokud žádné nejsou, sekce se nezobrazuje.

## Technika

- Laravel 13 + Filament 5 + PostgreSQL 17 + Redis, PHP 8.5 (fallback 8.4).
- Veřejný web: Blade + SASS (BEM), žádný Tailwind. Filament má vlastní styly.
- Interaktivita přes Livewire 4 a jeho Alpine.js; Vue se na tomhle webu nepoužívá.
- Jazyky v URL (`/de`, `/en`, `/cs`), výchozí `de`, zdrojový `en`. Slugy anglicky ve všech jazycích.
- Filament spravuje: projekty a případové studie, dostupnost, reference, FAQ, zprávy z formuláře,
  kontaktní a firemní údaje (+ CV ke stažení). Ostatní obsah je v překladových souborech.
- Zprávy z formuláře se ukládají do DB (bez IP) a mažou po 12 měsících. Datenschutz to musí uvádět.
- **2026-12-01:** Základ projektu je obecný repozitář `jendasv/Laravel-filament-starter` (sdílená historie,
  remote `starter`). PHP 8.5 funguje se všemi balíčky, fallback na 8.4 nebyl potřeba. Fronty běží přes Horizon.
  Oprávnění řeší `spatie/laravel-permission` s vlastním registrem v `config/access.php` (ne Filament Shield).
  Admin podporuje víc uživatelů s rolemi; pro tento web stačí jeden superadmin.
- **2026-12-01:** Starter ukládá do logu přihlášení zkrácenou IP (`AUTH_LOG_IP_MODE=anonymized`) po dobu 90 dní.
  Týká se jen admin přihlášení, ne návštěvníků webu — zmínit v Datenschutz (fáze 7, návrh v `TODO-content.md`).

## Produkce (2026-12-07, hosting změněn 2026-12-08)

- **Doména:** `js-entwicklung.at` (registrovaná). Kanonická URL bez `www`, `www.js-entwicklung.at` → 301.
- **Hosting:** Contabo Cloud VPS 4 (4 vCPU, 8 GB RAM, 100 GB SSD, region EU, Ubuntu 24.04), smlouva 12 měsíců
  5,61 € / měsíc + Auto Backup 1,98 € / měsíc (ceny z objednávky). Původně plánovaný Hetzner CX23 (cca 6 €, 4 GB)
  je od září 2026 trvale vyprodaný, dostupné Hetzner tarify byly 2–3× dražší (CPX12 2 GB za 11,99 €,
  CPX22 4 GB za cca 20 €). netcup VPS 500 (4 GB, cca 8,26 €) zamítnut kvůli ceně. Sdílený hosting by vyžadoval
  přestavbu (bez Redis/Horizon, MySQL místo Postgres, bez Dockeru) a ušetřil by 1–2 € / měsíc.
  Spravované platformy (Forge, Laravel Cloud) jsou několikanásobně dražší. Contabo: horší podpora a víc přeprodané
  stroje — pro portfolio přijatelné. Server je x86, protože image staví GitHub Actions na x86.
- **Docker Compose i v produkci** (`compose.prod.yaml`), image jsou neměnné (`prod` target), data jen ve
  volumes / bind mountu `/srv/portfolio/storage`.
- **Caddy místo nginx** v produkci: automatické HTTPS (Let's Encrypt) a obnova certifikátů, o kontejner méně.
  Caddy mluví s PHP-FPM přímo přes FastCGI, PHP tak vidí skutečnou IP klienta i `HTTPS=on` — Laravel nepotřebuje
  `trustProxies` (ověřeno: HSTS se posílá). Lokální vývoj dál na nginx.
- **CI/CD:** repo je na GitHubu (`jendasv/portfolio-web-js`) → GitHub Actions + GitHub Container Registry.
  Deploy jen z `main` a jen po zelených testech a smoke testu produkčního image. Image tag = SHA commitu,
  rollback = `deploy.sh <sha>`. `.gitlab-ci.yml` ze starteru zůstává (pro starter), portfolio ho nepoužívá.
- **Zálohy:** spatie backup (DB + `storage/app`, šifrované) denně do `/srv/portfolio/storage/backups` +
  Contabo Auto Backup celého serveru mimo něj (10 verzí). Levnější než Storage Box (3,20 €) a bez cronu/skriptu.
- **Nastavení serveru** skriptem `deploy/setup-server.sh` (spouští se přes SSH jako root), ne cloud-init —
  funguje u libovolného poskytovatele.
- Coolify zamítnuto: zabírá 1–2 GB RAM, pro jeden web zbytečné.

## Frontend (2026-12-01)

- **Fonty:** vlastní `@font-face` v `base/_fonts.scss` jen pro subsety latin + latin-ext (soubory z
  `@fontsource-variable/*` přes Vite alias `@fonts`). SCSS mixiny fontsource jsou deprecated, CSS balíčku
  by přidalo cyrilici/řečtinu zbytečně.
- **Layout** jako anonymní komponenta `<x-layouts.site>` (`resources/views/components/layouts/site.blade.php`)
  místo `layouts/site.blade.php` — props (`title`, `description`) bez `@section`.
- **`<x-icon>`:** Filament instaluje blade-icons, který registruje vlastní `<x-icon>`. V `config/blade-icons.php`
  je přejmenovaný na `<x-blade-icon>`, aby `<x-icon name="…"/>` webu (inline SVG) fungoval.
- **Alpine** na veřejném webu z Livewire (`@livewireScripts`), žádný samostatný balíček.

## Obsah a administrace (2026-12-01)

- **Překlady ve Filamentu:** `lara-zeus/spatie-translatable` 2.x pro Filament 5 existuje, ale použity jsou
  záložky EN / DE / CS (`App\Filament\Support\Translatable`). Důvod: překládané jsou i seznamy a repeatery
  (body projektu, klíčová rozhodnutí) a při revizi překladů je praktické vidět všechny jazyky naráz.
  EN je zdrojový jazyk (povinný), DE/CS při prázdné hodnotě padají na EN.
- Trait `HasTranslatedContent`: prázdné překlady se neukládají a `attributesToArray()` vrací celou mapu
  jazyků (plnění formulářů včetně relationship sekce případové studie).
- **CaseStudy** navíc proti plánu: `title`, `lead`, `diagram` (zdroj → hub → cíle, technické popisky
  bez překladu) a `diagram_caption`. Delší texty jsou Markdown (render bez HTML).
- **Admin je anglicky** (`SetAdminLocale`), `APP_LOCALE=de` platí pro veřejný web.
- Nastavení webu sdílí oprávnění `settings.manage` ze starteru. Obecné nastavení starteru (`GeneralSettings`)
  zůstává kvůli slučování ze starteru.
- Seeder `ContentSeeder` obsahuje rovnou EN + DE + CS (idempotentní, `updateOrCreate`).
  Reference jsou z návrhu jen placeholdery → uložené jako nepublikované.

## Režim údržby (2026-12-07)

- Jádro je ve starteru (`MaintenanceSettings`, middleware `maintenance`, admin → System → Maintenance,
  `config/maintenance.php`). Portfolio jen nastavuje v `SiteServiceProvider` vlastní šablonu
  `pages.maintenance` (3 jazyky, layout bez navigace) a výjimky `*/impressum`, `*/datenschutz`
  (povinnost dosažitelnosti Impressa).
- Middleware je jen na jazykových routách (`routes/web.php`, za `SetLocale`) → admin, Livewire, `/up`,
  `robots.txt` a sitemapa běží dál. Odpověď: HTTP 503, `Retry-After`, `noindex`, `Cache-Control: no-store`.
- Náhled pro admina: web s lištou „Maintenance mode is on“ (`components/site/maintenance-bar`).
- `php artisan down` vykreslí `errors/503.blade.php` — v portfoliu přepsaná verzí ve stylu webu
  (samostatná, bez DB a Vite, jako `errors/500`).

## SEO (2026-12-01)

- Sitemapa: `GenerateSitemap` akce, příkaz `sitemap:generate` denně v 03:30 (plán v `SiteServiceProvider`),
  zapisuje `public/sitemap.xml` (v `.gitignore`). Když soubor neexistuje, odpoví `/sitemap.xml` routa dynamicky.
  Obsahuje jen publikované projekty s případovou studií (ostatní projekty nemají vlastní stránku).
- `robots.txt` generuje routa: v produkci `Disallow: /admin`, `/livewire` + odkaz na sitemapu, mimo produkci
  `Disallow: /` (staging se nemá indexovat). Statický `public/robots.txt` je smazaný.
- JSON-LD (`App\Support\StructuredData`) v `<x-seo>` na každé stránce, údaje z `ContactSettings`.
- OG obrázek a ikony jsou vygenerované jednorázově (Python/PIL, font DejaVu) a commitnuté jako statické soubory —
  při změně designu je stačí přegenerovat nebo nahradit.
