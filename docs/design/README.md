# Design — jak číst podklady

Návrh vznikl v návrhovém nástroji jako sada „artboardů“. Každý soubor v `pages/` je jedna stránka
nebo komponenta. Soubory jsou **reference**, ne kód k převzetí:

- Styly jsou **inline** — převeď je na BEM třídy v SASS podle `tokens.md` (viz `CLAUDE.md`).
- `{{ accent }}`, `<sc-for>`, `<sc-if>`, `<dc-import>`, `<x-dc>`, `<helmet>`, `data-props`
  a `<script type="text/x-dc">` jsou syntaxe návrhového nástroje. V Laravelu je nahradí Blade
  (`@foreach`, `@if`, `<x-…>` komponenty), Livewire a Alpine.
- `<link href="https://fonts.googleapis.com/…">` je jen pro náhled. **Nepřebírat** — fonty jsou self-hosted.
- `src="/_blob/…"` jsou náhledové obrázky — mapování na soubory v `images/` je níže.
- Texty v `[HRANATÝCH ZÁVORKÁCH]` jsou placeholdery k doplnění. Při implementaci je nech viditelné
  a vypiš do `docs/TODO-content.md`.

## Stránky a komponenty

| Soubor | Stránka / komponenta | Route (`/{locale}/…`) | Poznámka |
|---|---|---|---|
| `Main.dc.html` | Úvodní stránka | `/` | hero s portrétem, stack, zkušenosti, projekty, služby, kontakt |
| `Mobile.dc.html` | Úvodní stránka na mobilu | — | jen reference responzivního layoutu |
| `Services.dc.html` | Služby | `/services` | služby, postup, „Who you work with“, ceny (zatím skryté), reference, FAQ |
| `Stack.dc.html` | Stack | `/stack` | 7 bloků technologií |
| `About.dc.html` | Zkušenosti | `/experience` | příběh, časová osa, Beyond the code, jazyky, certifikáty |
| `Projects.dc.html` | Projekty | `/projects` | dlaždice + „Show more projects“ |
| `CaseStudy.dc.html` | Případová studie | `/projects/{slug}` | šablona, vyplněná pro RabbitMQ |
| `Contact.dc.html` | Kontakt | `/contact` | údaje bez e-mailu a telefonu + formulář |
| `Impressum.dc.html` | Impressum | `/impressum` | jen DE |
| `Datenschutz.dc.html` | Datenschutzerklärung | `/datenschutz` | jen DE |
| `Error.dc.html` | 404 / 500 | — | `data-props` `code` přepíná variantu |
| `Header.dc.html` | Hlavička + přepínač jazyka | komponenta | aktivní položka podle stránky |
| `Footer.dc.html` | Patička | komponenta | Services, Impressum, Datenschutz, Contact |
| `Availability.dc.html` | Odznak dostupnosti | komponenta | 3 stavy, hodnota z nastavení ve Filamentu |

Sekce „Ways to work together“ (ceny) na Services je v návrhu, ale **na webu zatím skrytá** —
implementuj ji za přepínačem v nastavení (`show_pricing = false`).

## Náhledové obrázky

| `/_blob/…` | Soubor | Kde |
|---|---|---|
| `918f414352da30a651aaeac3fbb05f45` | `images/photo-portrait.jpg` | hero, mobil, avatary (kontakt, úvodní stránka) |
| `c29830f53c8d6b07e3872cf1401b3e1e` | `images/photo-at-work.jpg` | příběh na stránce Zkušenosti |
| `634b13dc49244c3c29846b0dc590d810` | `images/photo-whiteboard.jpg` | Services — „Who you work with“ |
| `d1bd63aec7370e45ff930bc401142715` | `images/photo-hobby-1.jpg` | Beyond the code 1 |
| `fdf8fd1da0d075ac4ee3f46a23e785e8` | `images/photo-hobby-2.jpg` | Beyond the code 2 |
| `8b94d36e0313a47e6a240bf5f1c442e8` | `images/photo-hobby-3.jpg` | Beyond the code 3 |

Jsou to stylizované ilustrace, ne skutečné fotky. Nahradí je Janovy fotky (viz `PLAN.md`, fáze 8).
