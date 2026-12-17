# TODO — obsah k doplnění

Claude Code sem průběžně připisuje placeholdery a texty k revizi. Jan je postupně odškrtává.

## Údaje

- [ ] Skutečný e-mail (impressum, Datenschutz, nastavení) — teď `kontakt@jansvoboda.example`; doména je
  `js-entwicklung.at`, adresa schránky zatím neurčená. Odesílatel formuláře: `MAIL_FROM_ADDRESS` v `.env` na serveru
- [ ] Adresa provozovny (impressum, Datenschutz) — musí na ni jít doručovat úřední poštu
- [ ] Hosting a e-mailový poskytovatel do Datenschutz (`[HOSTING-ANBIETER]`, `[E-MAIL-ANBIETER]`) — hosting bude
  Contabo GmbH, Aschauer Straße 32a, 81549 München, Deutschland (ověřit podle AVV / Impressum Contaba); e-mail podle zvoleného poskytovatele
- [ ] Doby uložení v Datenschutz: logy `[14]` dní, poptávky `[12]` měsíců — pozn.: v produkci se logy kontejnerů
  rotují podle velikosti (3 × 10 MB), Caddy access log nepíše; přesná doba ve dnech tedy neplatí
- [ ] Ověřit znění živnosti a Fachgruppe proti výpisu z GISA
- [ ] Odkazy GitHub / GitLab, LinkedIn
- [ ] CV v PDF pro web (bez skrytého textu v textové vrstvě, zvážit bez telefonu)

## Texty

- [ ] Services: „Intro call [Free, 30 minutes]“ — potvrdit nebo upravit
- [ ] Services FAQ: „[On-site meetings in Carinthia by arrangement.]“ — potvrdit
- [ ] Services FAQ: vlastnictví kódu „[as agreed in the contract, after full payment]“
- [ ] Services: ceny `€ [RATE]`, `from € [AMOUNT]` (sekce je skrytá, dokud nebude vyplněná)
- [ ] Reference: skutečné citace se souhlasem (jinak sekci nechat vypnutou)
- [ ] Případová studie RabbitMQ: popis problému, rozhodnutí, metriky, „What I took away“
- [ ] Stack / AI: příklad agent workflow, „AI features in apps“ — doplnit nebo smazat
- [ ] Experience „Beyond the code“: úvod a 3 koníčky — Admin → Website → Beyond the code.
  EN je od Jana; DE/CS navrhl Claude (zkontrolovat). EN gramatika k zvážení: „Life isn't just work, right?“,
  „As a Czech, I love beer — and I brew it myself.“
- [ ] Fotky a alt texty (koníčky aj.) — Admin → Website → Photos
- [ ] Projects: úvodní odstavec pod nadpisem (`projects.lead`) — navrhl Claude podle CV ve všech 3 jazycích,
  zkontrolovat (zejména DE) a případně doplnit o Jana vlastní formulaci

## Revize překladů

Zdrojový jazyk je EN (`lang/en/*.php`, `ContentSeeder`). DE a CS navrhl Claude Code — projít celé,
zvlášť tato místa:

### Review DE (`lang/de/*.php`, DE texty v `database/seeders/ContentSeeder.php`)

- [ ] Celkový tón: vykání („Sie“), rakouská/neutrální němčina (Onlineshop, Jänner vs. Januar — zatím nepoužito)
- [ ] `home.hero.lead` a `home.experience.intro` — nejdelší marketingové věty
- [ ] `common.availability.limited` — „nächster freier Termin“ vs. „nächster freier Slot“
- [ ] `experience.timeline` — názvy rolí (Führungsaufgaben, „Universität für Verteidigung“ = Univerzita obrany)
- [ ] `experience.languages` — „B1 · zertifiziert“ (název zkoušky? ÖSD / Goethe)
- [ ] `services.pricing.vat` — přesná citace § 6 Abs. 1 Z 27 UStG
- [ ] `contact.form.consent` — formulace souhlasu (soulad s Datenschutz)
- [ ] `stack.groups` — „Verwaltung von Secrets“, „KI-Funktionen in Anwendungen“
- [ ] `errors.maintenance` a `errors/503.blade.php` — texty stránky údržby
- [ ] Seeder: případová studie DE obsahuje jen první klíčové rozhodnutí (zbytek jsou EN placeholdery — doplnit po dopsání EN)

### Review CS (`lang/cs/*.php`, CS texty v `ContentSeeder`)

- [ ] `home.experience.items` — „Velitelské funkce“ (odpovídá skutečné funkci?)
- [ ] `contact.form.consent` a hlášky — tvary „přečetl(a)“, „zadal(a)“ (nebo přeformulovat neutrálně)
- [ ] `services.pricing.vat` — vysvětlení rakouského osvobození pro české čtenáře
- [ ] `experience.timeline` — „Ing.“ bez upřesnění oboru, „Univerzita obrany“
- [ ] `errors.maintenance` — texty stránky údržby
- [ ] Technické anglicismy (agentní workflow, marketplace, back-office) — ponechat, nebo počeštit

## Právo

- [ ] Datenschutz sekce 4 — doplnit ukládání zpráv z formuláře v DB. **Návrh (text na webu zatím beze změny):**
  nahradit první odstavec a řádek „Speicherdauer“ tímto zněním:

  > Wenn Sie mir über das Kontaktformular schreiben, verarbeite ich Ihren Namen, Ihre E-Mail-Adresse,
  > optional Ihr Unternehmen, das gewählte Thema und Ihre Nachricht. Die Angaben werden in der Datenbank
  > dieser Website gespeichert und mir zusätzlich per E-Mail übermittelt. Ihre IP-Adresse wird dabei nicht
  > gespeichert; zum Schutz vor Missbrauch wird lediglich ein nicht rückführbarer Hashwert für höchstens
  > eine Stunde zwischengespeichert. Eine Weitergabe an Dritte erfolgt nicht, ausgenommen an den Hosting-Anbieter
  > [HOSTING-ANBIETER] und den E-Mail-Anbieter [E-MAIL-ANBIETER] als Auftragsverarbeiter. Sie erhalten keine
  > automatische Bestätigungs-E-Mail.
  >
  > **Speicherdauer:** Nachrichten werden nach 12 Monaten automatisch gelöscht, früher auf Ihren Wunsch.
  > Kommt ein Auftrag zustande, gelten die gesetzlichen Aufbewahrungsfristen (insbesondere sieben Jahre
  > nach § 132 BAO).
- [ ] Datenschutz sekce 5 tvrdí, že se zvolený jazyk ukládá do lokálního úložiště prohlížeče. Web ale jazyk
  drží **jen v URL** (`/de/…`, `/en/…`, `/cs/…`) a nic neukládá. Návrh: větu „Ihre gewählte Sprache wird im
  lokalen Speicher …“ nahradit „Die gewählte Sprache ist Teil der Adresse (URL) und wird nicht gespeichert.
  Für Formulare wird ein technisch notwendiges Sitzungs-Cookie gesetzt (Schutz vor Missbrauch, CSRF),
  das beim Schließen des Browsers gelöscht wird.“ — ověřit, zda session cookie na veřejném webu skutečně vzniká
  (Livewire formulář ho potřebuje).
- [ ] Datenschutz — zvážit zmínku o logu přihlášení do administrace (zkrácená IP, 90 dní; týká se jen admina)
- [ ] Nechat impressum a Datenschutz zkontrolovat (WKO Gründerservice)

## Ruční kontrola v prohlížeči (Jan)

Automatické screenshoty a Lighthouse se v tomto prostředí nepodařilo spustit (headless Chrome).

- [ ] Projít všechny stránky na 1440 px a 390 px a porovnat s `docs/design/pages/*.dc.html`
- [ ] Lighthouse (mobil) na úvodu, Services a Projects: Performance ≥ 90, A11y ≥ 95, Best Practices ≥ 95, SEO 100
- [ ] Ověřit v konzoli prohlížeče, že CSP nehlásí porušení (kontaktní formulář, „načíst další“, přepínač jazyků, FAQ);
      pak nastavit `CSP_REPORT_ONLY=false`
- [ ] OG obrázek `public/images/og-image.png` a favicon — případně nahradit vlastní grafikou
