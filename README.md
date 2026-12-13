# Portfolio — Ing. Jan Svoboda

Personal website and business presentation of a PHP full-stack developer (Einzelunternehmer, Klagenfurt, AT).
Public site in German, English and Czech plus a Filament admin for content, settings and contact messages.

Built on [Laravel-filament-starter](docs/starter.md) (Docker, Filament admin with MFA, roles, security
headers, logs, Horizon, backups). Project rules are in [`CLAUDE.md`](CLAUDE.md), the phase plan in
[`PLAN.md`](PLAN.md), decisions in [`docs/decisions.md`](docs/decisions.md) and open content in
[`docs/TODO-content.md`](docs/TODO-content.md).

## Stack

PHP 8.5 · Laravel 13 · Filament 5 / Livewire 4 · PostgreSQL 17 · Redis + Horizon · Blade + Vite + SASS (BEM,
no Tailwind on the public site) · Pest · Larastan level 8 · Pint · Docker Compose.

## Getting started

Requirements: Docker (Engine + Compose v2) and `make`.

```bash
make init      # .env, build, composer install, key, storage link, migrations + seed (incl. demo content), first admin
make up        # app, web, db, redis, queue (Horizon), scheduler, mailpit, node (Vite)
```

| What | URL |
|---|---|
| Website | http://localhost:8080 (redirects to `/de`, `/en` or `/cs` by `Accept-Language`) |
| Admin | http://localhost:8080/admin — create a login with `make artisan cmd="app:create-admin"` |
| Mailpit | http://localhost:8025 |
| Vite HMR | http://localhost:5173 |
| Styleguide (local only) | http://localhost:8080/_styleguide |

## Commands

```bash
make test | make stan | make pint      # quality gates (run all three before committing)
make fresh                             # migrate:fresh --seed
make artisan cmd="images:build"        # regenerate the default photos (uploads: Admin → Website → Photos)
make artisan cmd="sitemap:generate"    # write public/sitemap.xml (also scheduled daily)
make npm cmd="run build"               # production assets
```

## Structure

| Area | Where |
|---|---|
| Routes (`/{locale}/…`, slugs in English) | `routes/web.php`, `App\Http\Middleware\SetLocale`, `App\Enums\Locale` |
| Page controllers (thin) | `app/Http/Controllers/Pages/`, `ProjectController` |
| Livewire | `ContactForm` (honeypot, rate limit, queued mail), `ProjectList` („load more“) |
| Actions | `SubmitContactMessage`, `BuildImages`, `BuildPhotoVariants`, `GenerateSitemap` |
| Content models (translatable JSON) | `Project`, `CaseStudy`, `Reference`, `Faq`, `ContactMessage` (pruned after 12 months) |
| Settings | `AvailabilitySettings`, `ContactSettings`, `SiteSettings`, `PhotoSettings` → Admin → Website |
| Maintenance mode (from the starter) | Admin → System → Maintenance; `config/maintenance.php` (view `pages.maintenance`, Impressum + Datenschutz excepted) |
| Admin resources | `app/Filament/Resources/{Projects,References,Faqs,ContactMessages}` |
| Site-only wiring | `App\Providers\SiteServiceProvider` (Livewire locale, error page locale, schedule) |
| UI texts | `lang/{en,de,cs}/*.php` — one file per page, EN is the source; a test checks all keys exist |
| Views | `resources/views/pages/`, components in `resources/views/components/` (`x-picture`, `x-icon`, …) |
| Styles | `resources/scss/` — tokens in `abstracts/_tokens.scss`, BEM components, see `CLAUDE.md` |
| Static photos | sources in `resources/images/`, presets in `config/images.php`, output in `public/images/` |
| SEO | `<x-seo>` (canonical, hreflang, OG, JSON-LD), `SeoController` (robots.txt, sitemap fallback) |
| Legal pages (German only) | `resources/views/pages/impressum.blade.php`, `datenschutz.blade.php` |

## Content

`ContentSeeder` fills demo projects, the RabbitMQ case study, FAQs and placeholder references in all three
languages. Edit content in the admin afterwards; placeholders in `[BRACKETS]` are listed in
`docs/TODO-content.md`. How to replace photos: `docs/setup.md`.

## Production

Contabo VPS, Docker Compose (`compose.prod.yaml`) with Caddy (HTTPS), deployed by GitHub Actions after tests
and a smoke test of the production images. Setup and operations: `docs/deploy.md`.

## Starter updates

```bash
git fetch starter && git pull starter main   # generic fixes from the starter
```

Generic fixes made here are separate commits that get cherry-picked into the starter
(e.g. `fix: let the app answer robots.txt …`). Portfolio code lives in its own files to keep merges clean.
When the starter changes its README, git applies it to `docs/starter.md` (rename detection).
