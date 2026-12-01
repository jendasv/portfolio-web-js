# Design tokens

Vytaženo z návrhu (`pages/*.dc.html`). Tohle je zdroj pro `resources/scss/abstracts/_tokens.scss`.
Názvy v levém sloupci jsou doporučené klíče SASS map / CSS custom properties.

## Barvy

| Token | Hodnota | Použití |
|---|---|---|
| `bg` | `#0E1014` | pozadí stránky, pozadí inputů |
| `surface` | `#15181E` | karty, code window, dropdown |
| `surface-2` | `#1C2028` | placeholder obrázků, tagy |
| `surface-3` | `#23262E` | aktivní položka dropdownu |
| `border` | `#23262E` | oddělovače sekcí, okraje karet |
| `border-strong` | `#3A3E48` | okraje tlačítek ghost, inputů, chipů |
| `border-hover` | `#5A5F6B` | hover okraje interaktivní karty |
| `text` | `#E8E6E1` | hlavní text, nadpisy |
| `text-muted` | `#C9CBD1` | odstavce, popisy |
| `text-subtle` | `#A3A7B0` | meta informace, data, popisky |
| `text-faint` | `#8A8F99` | výčet firem v referencích |
| `placeholder` | `#7C818C` | placeholder ve formulářích |
| `accent` | `#F2B544` | eyebrow, primární tlačítko, odkazy, zvýraznění |
| `accent-hover` | `#FFD27A` | hover odkazů |
| `on-accent` | `#0E1014` | text na akcentu |
| `danger` | `#FF9B85` | chyby formuláře, stav „booked“ |
| `success` | `#6FD39A` | stav „available“ |
| `code-keyword` | `#8FA6C9` | syntax highlight |
| `code-string` | `#A8CC8C` | syntax highlight |

Alternativní akcenty (v návrhu jako Tweak): `#7DD3C0`, `#9DB4FF`, `#F28B66`. Akcent drž v jedné
proměnné `--color-accent`, aby šel změnit na jednom místě.

Odznak dostupnosti (průhledné pozadí + okraj ze stejné barvy):

| Stav | Tečka | Pozadí | Okraj |
|---|---|---|---|
| available | `#6FD39A` | `rgba(111,211,154,.10)` | `rgba(111,211,154,.35)` |
| limited | `#F2B544` | `rgba(242,181,68,.10)` | `rgba(242,181,68,.35)` |
| booked | `#FF9B85` | `rgba(255,155,133,.10)` | `rgba(255,155,133,.35)` |

## Typografie

| Token | Font | Řezy |
|---|---|---|
| `font-display` | Space Grotesk (variable) | 500, 600, 700 |
| `font-body` | Inter (variable) | 400, 500, 600 |
| `font-mono` | JetBrains Mono (variable) | 400, 500 |

Fallbacky: `system-ui, sans-serif` / `ui-monospace, monospace`.

| Token | Desktop | Mobil (390 px) | Line-height | Font | Poznámka |
|---|---|---|---|---|---|
| `display-xl` | 72 px | 44 px | 1.02 | display 700 | jméno v hero, `letter-spacing: -0.02em` |
| `display-l` | 56–64 px | 40 px | 1.04–1.05 | display 700 | H1 podstránek |
| `h2` | 44 px | 30–32 px | 1.1 | display 600 | nadpis sekce |
| `h2-card` | 30–36 px | 24 px | 1.15–1.2 | display 600 | nadpis bloku / dlaždice |
| `h3` | 20–26 px | 18–20 px | 1.2–1.25 | display 600 | |
| `lead` | 19–21 px | 18 px | 1.5 | body 400 | úvodní odstavec |
| `body` | 17 px | 16 px | 1.6 | body 400 | |
| `small` | 15 px | 14–15 px | 1.5 | body 400 | |
| `eyebrow` | 14 px | 13 px | 1.4 | mono 400, barva accent | „01 — Stack“ |
| `meta` | 13 px | 12 px | 1.5 | mono 400, text-subtle | data, stack, štítky |
| `quote` | 26 px | 22 px | 1.35 | display 500 | citát v příběhu |

Doporučení: velké nadpisy přes `clamp()`, např. `display-xl: clamp(2.75rem, 1.6rem + 4.6vw, 4.5rem)`.

## Rozestupy

Škála (px): `4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 28, 32, 36, 40, 48, 56, 64, 72, 80, 88, 96`.
Pro SASS stačí zjednodušená škála `space(1…12)` = 4, 8, 12, 16, 20, 24, 32, 40, 48, 56, 72, 96.

| Kontext | Hodnota |
|---|---|
| Kontejner max. šířka | 1200 px (právní stránky a FAQ 880 px) |
| Vnitřní okraj kontejneru | 32 px desktop, 20 px mobil |
| Svislý padding sekce | 72–96 px desktop, 56 px mobil |
| Mezera mezi kartami | 20–24 px |
| Padding karty | 28–40 px desktop, 16–20 px mobil |

## Rádiusy, okraje, stíny

| Token | Hodnota | Použití |
|---|---|---|
| `radius-xs` | 6 px | tagy, certifikáty |
| `radius-s` | 8 px | tlačítka, inputy |
| `radius-m` | 10–12 px | karty, dlaždice, code window |
| `radius-l` | 14–16 px | fotky |
| `radius-pill` | 999 px | odznaky, chipy |
| `border-width` | 1 px (zvýraznění akcentem 2–3 px) | |
| `shadow-dropdown` | `0 12px 32px rgba(0,0,0,.45)` | jazykový přepínač |
| `shadow-float` | `0 24px 48px rgba(0,0,0,.45)` | code window přes portrét |

## Interakce

- Min. výška klikacích prvků 44 px; tlačítka 48 px (velké CTA 52 px).
- Projektová dlaždice s odkazem: hover → okraj `border-hover`, `translateY(-2px)`, šipka v akcentu;
  přechod 150 ms. Celá dlaždice klikací přes „stretched link“ (`::after` na odkazu v nadpisu).
- Fokus: `outline: 2px solid var(--color-accent); outline-offset: 2px`.
- FAQ: `<details>/<summary>`, ikona `+` se při otevření otočí o 45°.

## Breakpointy (návrh je fluidní, tyto hodnoty použij v `mq()`)

| Klíč | Min. šířka |
|---|---|
| `sm` | 640 px |
| `md` | 768 px |
| `lg` | 1024 px |
| `xl` | 1280 px |

Mobilní artboard `Mobile.dc.html` (390 px) ukazuje zkrácenou verzi úvodní stránky — při implementaci
je to **stejná stránka** v responzivním layoutu, ne samostatná šablona.

## Poměry stran obrázků

| Obrázek | Poměr | Min. zdroj |
|---|---|---|
| Portrét (hero, Services, avatar) | 4:5 | 1760 × 2200 |
| Při práci (příběh) | 3:4 | 1800 × 2400 |
| Polopostava u tabule (Services) | 4:5 | 1760 × 2200 |
| Koníčky (3×) | 4:5 | 1760 × 2200 |
| Screenshot projektu (dlaždice) | ~16:9 (výška 190 px) | 1600 × 900 |
| Screenshot v případové studii | ~2.7:1 (výška 440 px) | 2400 × 880 |
| Avatar | 1:1 kruh, ořez z portrétu, `object-position: 50% 18%` | — |
