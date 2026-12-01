<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FaqPage;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Reference;
use Illuminate\Database\Seeder;

/**
 * Website content from docs/design (EN source, DE/CS translations to be reviewed —
 * see docs/TODO-content.md). Idempotent: safe to run again, existing rows are updated.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->projects();
        $this->caseStudy();
        $this->faqs();
        $this->references();
    }

    private function projects(): void
    {
        $projects = [
            [
                'slug' => 'household-management-app',
                'is_featured' => true,
                'kind' => ['en' => 'Own SaaS · 2026', 'de' => 'Eigenes SaaS · 2026', 'cs' => 'Vlastní SaaS · 2026'],
                'title' => ['en' => 'Household Management App', 'de' => 'Household Management App', 'cs' => 'Household Management App'],
                'summary' => [
                    'en' => 'A multi-user SaaS for household lists — shopping, packing and to-dos — built from architecture to deployment.',
                    'de' => 'Ein Mehrbenutzer-SaaS für Haushaltslisten — Einkauf, Packlisten und To-dos — von der Architektur bis zum Deployment.',
                    'cs' => 'Víceuživatelský SaaS pro seznamy v domácnosti — nákupy, balení a úkoly — od architektury až po nasazení.',
                ],
                'points' => [
                    'en' => ['Lists shared across household members', 'Product catalogue with barcode scanning', 'Real-time synchronisation between users'],
                    'de' => ['Listen, die alle Haushaltsmitglieder teilen', 'Produktkatalog mit Barcode-Scan', 'Echtzeit-Synchronisation zwischen Benutzern'],
                    'cs' => ['Seznamy sdílené mezi členy domácnosti', 'Katalog produktů se skenováním čárových kódů', 'Synchronizace mezi uživateli v reálném čase'],
                ],
                'stack' => 'Laravel · Vue.js · PostgreSQL · PHPStan · Docker',
            ],
            [
                'slug' => 'order-processing-rabbitmq',
                'is_featured' => true,
                'kind' => ['en' => 'E-commerce · Topforsport', 'de' => 'E-Commerce · Topforsport', 'cs' => 'E-commerce · Topforsport'],
                'title' => ['en' => 'Order processing on RabbitMQ', 'de' => 'Bestellverarbeitung mit RabbitMQ', 'cs' => 'Zpracování objednávek přes RabbitMQ'],
                'summary' => [
                    'en' => 'Refactored and scaled the order pipeline of a proprietary e-commerce platform.',
                    'de' => 'Refactoring und Skalierung der Bestellverarbeitung einer proprietären E-Commerce-Plattform.',
                    'cs' => 'Refaktoring a škálování zpracování objednávek proprietární e-commerce platformy.',
                ],
                'points' => [
                    'en' => ['From cron-based processing to message queues', 'A dedicated queue per domain: warehouse, invoicing and more', 'Back-office functionality around the order flow'],
                    'de' => ['Von Cronjobs zu Message Queues', 'Eine eigene Queue pro Domäne: Lager, Rechnungen und mehr', 'Back-Office-Funktionen rund um den Bestellablauf'],
                    'cs' => ['Od cron jobů k frontám zpráv', 'Vlastní fronta pro každou doménu: sklad, fakturace a další', 'Funkce back-office kolem toku objednávek'],
                ],
                'stack' => 'PHP (Nette, Symfony) · RabbitMQ · MariaDB · Docker · GitLab CI/CD',
            ],
            [
                'slug' => 'insurance-broker-platform',
                'is_featured' => true,
                'kind' => ['en' => 'InsurTech · Chegg.net', 'de' => 'InsurTech · Chegg.net', 'cs' => 'InsurTech · Chegg.net'],
                'title' => ['en' => 'Insurance broker platform', 'de' => 'Plattform für Versicherungsmakler', 'cs' => 'Platforma pro pojišťovací makléře'],
                'summary' => [
                    'en' => 'Backend work on Austria’s leading SaaS platform for insurance brokers.',
                    'de' => 'Backend-Entwicklung für Österreichs führende SaaS-Plattform für Versicherungsmakler.',
                    'cs' => 'Backendový vývoj přední rakouské SaaS platformy pro pojišťovací makléře.',
                ],
                'points' => [
                    'en' => ['SOAP integration with Kärntner Landesversicherung', 'Redesigned PDF print system; new statistics tool with charts', 'API feedback system for policy submissions; OOP in legacy code'],
                    'de' => ['SOAP-Anbindung der Kärntner Landesversicherung', 'Neues PDF-Drucksystem; neues Statistik-Tool mit Diagrammen', 'API-Feedback-System für Antragseinreichungen; OOP im Legacy-Code'],
                    'cs' => ['SOAP integrace s Kärntner Landesversicherung', 'Přepracovaný tisk PDF; nový statistický nástroj s grafy', 'API zpětné vazby pro podání smluv; OOP v legacy kódu'],
                ],
                'stack' => 'PHP · MariaDB · SOAP · jQuery',
            ],
            [
                'slug' => 'notification-system',
                'kind' => ['en' => 'Accounting SaaS · iÚčto', 'de' => 'Buchhaltungs-SaaS · iÚčto', 'cs' => 'Účetní SaaS · iÚčto'],
                'title' => ['en' => 'Notification system', 'de' => 'Benachrichtigungssystem', 'cs' => 'Systém notifikací'],
                'summary' => [
                    'en' => 'A complete notification system for an online accounting application, built from scratch.',
                    'de' => 'Ein komplettes Benachrichtigungssystem für eine Online-Buchhaltung, von Grund auf entwickelt.',
                    'cs' => 'Kompletní systém notifikací pro online účetnictví, postavený od nuly.',
                ],
                'points' => [
                    'en' => ['Backend and frontend delivery', 'Admin management of notifications', 'Scalable base for future system notifications'],
                    'de' => ['Umsetzung in Backend und Frontend', 'Verwaltung der Benachrichtigungen im Admin', 'Skalierbare Basis für künftige Systembenachrichtigungen'],
                    'cs' => ['Backend i frontend', 'Správa notifikací v administraci', 'Škálovatelný základ pro další systémové notifikace'],
                ],
                'stack' => 'PHP (Zend, Symfony) · PHPStan · MySQL · Docker',
            ],
            [
                'slug' => 'custom-e-commerce-platform',
                'kind' => ['en' => 'E-commerce · DES Solutions', 'de' => 'E-Commerce · DES Solutions', 'cs' => 'E-commerce · DES Solutions'],
                'title' => ['en' => 'Custom e-commerce platform', 'de' => 'Individuelle E-Commerce-Plattform', 'cs' => 'Vlastní e-commerce platforma'],
                'summary' => [
                    'en' => 'Ongoing development of a framework-less PHP shop platform with Twig templates.',
                    'de' => 'Laufende Weiterentwicklung einer Shop-Plattform in PHP ohne Framework, mit Twig-Templates.',
                    'cs' => 'Průběžný vývoj e-shopové platformy v PHP bez frameworku, se šablonami Twig.',
                ],
                'points' => [
                    'en' => ['Marketplace integration with Limango', 'Product favourites system', 'Back-office image tool: rotate, resize, optimise — incl. UI/UX'],
                    'de' => ['Marktplatz-Anbindung an Limango', 'Merkliste für Produkte', 'Bildwerkzeug im Back-Office: drehen, skalieren, optimieren — inkl. UI/UX'],
                    'cs' => ['Napojení na marketplace Limango', 'Systém oblíbených produktů', 'Nástroj na obrázky v back-office: otočení, změna velikosti, optimalizace — vč. UI/UX'],
                ],
                'stack' => 'PHP · Twig · Laravel · Filament · REST API',
            ],
            [
                'slug' => 'tropeninstitut',
                'url' => 'https://www.tropeninstitut.de',
                'kind' => ['en' => 'Client work · Health portal', 'de' => 'Kundenprojekt · Gesundheitsportal', 'cs' => 'Zakázka · Zdravotní portál'],
                'title' => ['en' => 'tropeninstitut.de', 'de' => 'tropeninstitut.de', 'cs' => 'tropeninstitut.de'],
                'summary' => [
                    'en' => 'Development and operations for a travel medicine portal.',
                    'de' => 'Entwicklung und Betrieb eines Portals für Reisemedizin.',
                    'cs' => 'Vývoj a provoz portálu cestovní medicíny.',
                ],
                'points' => [
                    'en' => ['Gradual upgrade from PHP 7.2 to 8.5 with Rector and PHPStan', 'Docker environment per PHP version, then full local Docker setup', 'Server administration; interactive postcode-region map'],
                    'de' => ['Schrittweises Upgrade von PHP 7.2 auf 8.5 mit Rector und PHPStan', 'Docker-Umgebung pro PHP-Version, danach komplettes lokales Docker-Setup', 'Serveradministration; interaktive Karte der PLZ-Regionen'],
                    'cs' => ['Postupný upgrade z PHP 7.2 na 8.5 s Rectorem a PHPStanem', 'Docker prostředí pro každou verzi PHP, pak kompletní lokální Docker', 'Správa serveru; interaktivní mapa PSČ regionů'],
                ],
                'stack' => 'PHP 8.5 · Rector · PHPStan · Docker · JavaScript',
            ],
            [
                'slug' => 'tropenfit',
                'url' => 'https://www.tropenfit.de',
                'kind' => ['en' => 'Client work · Online shop', 'de' => 'Kundenprojekt · Onlineshop', 'cs' => 'Zakázka · E-shop'],
                'title' => ['en' => 'tropenfit.de', 'de' => 'tropenfit.de', 'cs' => 'tropenfit.de'],
                'summary' => [
                    'en' => 'Contract work on an online shop.',
                    'de' => 'Auftragsarbeit an einem Onlineshop.',
                    'cs' => 'Zakázková práce na e-shopu.',
                ],
                'points' => [
                    'en' => ['Front-end and CSS fixes', 'Product data import from Billbee into the shop'],
                    'de' => ['Frontend- und CSS-Korrekturen', 'Import der Produktdaten aus Billbee in den Shop'],
                    'cs' => ['Opravy frontendu a CSS', 'Import produktových dat z Billbee do e-shopu'],
                ],
                'stack' => 'PHP · CSS · Billbee API',
            ],
            [
                'slug' => 'zovly',
                'kind' => ['en' => 'Own product · E-commerce', 'de' => 'Eigenes Produkt · E-Commerce', 'cs' => 'Vlastní produkt · E-commerce'],
                'title' => ['en' => 'Zovly', 'de' => 'Zovly', 'cs' => 'Zovly'],
                'summary' => [
                    'en' => 'A Laravel e-shop built from the ground up, designed to stay maintainable as it grows.',
                    'de' => 'Ein Laravel-Onlineshop, von Grund auf so gebaut, dass er auch beim Wachsen wartbar bleibt.',
                    'cs' => 'E-shop v Laravelu postavený od základu tak, aby zůstal udržovatelný i při růstu.',
                ],
                'points' => [
                    'en' => ['Domain-driven structure: Catalog, Cart, Order, Payment', 'Order lifecycle as a state machine, price snapshots on order items', 'CI with Larastan level 8 and PHP CS Fixer'],
                    'de' => ['Domänenorientierte Struktur: Catalog, Cart, Order, Payment', 'Bestell-Lebenszyklus als State Machine, Preis-Snapshots an Bestellpositionen', 'CI mit Larastan Level 8 und PHP CS Fixer'],
                    'cs' => ['Doménová struktura: Catalog, Cart, Order, Payment', 'Životní cyklus objednávky jako stavový automat, snapshot cen u položek', 'CI s Larastanem level 8 a PHP CS Fixerem'],
                ],
                'stack' => 'PHP 8.4 · Laravel · Vue · PostgreSQL 17 · Redis · Docker',
            ],
        ];

        foreach ($projects as $sort => $data) {
            Project::query()->updateOrCreate(['slug' => $data['slug']], [
                'url' => null,
                'is_featured' => false,
                'is_published' => true,
                ...$data,
                'sort' => $sort,
            ]);
        }
    }

    private function caseStudy(): void
    {
        $project = Project::query()->where('slug', 'order-processing-rabbitmq')->firstOrFail();

        CaseStudy::query()->updateOrCreate(['project_id' => $project->id], [
            'title' => [
                'en' => 'From cron jobs to message queues: scaling order processing',
                'de' => 'Von Cronjobs zu Message Queues: Bestellverarbeitung skalieren',
                'cs' => 'Od cron jobů k frontám zpráv: škálování zpracování objednávek',
            ],
            'lead' => [
                'en' => 'How the order pipeline of a proprietary e-commerce platform moved from scheduled batches to RabbitMQ — with one queue per business domain.',
                'de' => 'Wie die Bestellverarbeitung einer proprietären E-Commerce-Plattform von zeitgesteuerten Batches zu RabbitMQ wechselte — mit einer Queue pro Fachdomäne.',
                'cs' => 'Jak zpracování objednávek proprietární e-commerce platformy přešlo z plánovaných dávek na RabbitMQ — s jednou frontou pro každou doménu.',
            ],
            'client' => 'Topforsport / 11teamsports',
            'role' => ['en' => 'Backend Developer', 'de' => 'Backend-Entwickler', 'cs' => 'Backend vývojář'],
            'period' => '11/2022 — 05/2024',
            'stack' => 'PHP (Nette, Symfony) · RabbitMQ · MariaDB · Docker · GitLab CI/CD',
            'problem' => [
                'en' => "After an order was placed, everything that had to happen next — stock reservation in the warehouse, invoicing and the other follow-up steps — ran in scheduled cron jobs.\n\n[Describe what this caused in practice, e.g.: orders waited for the next run before anything happened; one failing step held up the whole batch; load peaks at every run; growing volume made the runs longer.]",
                'de' => "Nach einer Bestellung lief alles Weitere — Reservierung im Lager, Rechnungsstellung und die übrigen Folgeschritte — in zeitgesteuerten Cronjobs.\n\n[Beschreiben Sie, was das in der Praxis bedeutete.]",
                'cs' => "Po vytvoření objednávky běželo vše další — rezervace na skladě, fakturace a další navazující kroky — v plánovaných cron jobech.\n\n[Popište, co to v praxi způsobovalo.]",
            ],
            'solution' => [
                'en' => 'I refactored the pipeline so that each order publishes a message, and every business domain consumes it from its own dedicated queue. Each step now runs as soon as the order exists, independently of the others.',
                'de' => 'Ich habe die Verarbeitung so umgebaut, dass jede Bestellung eine Nachricht veröffentlicht und jede Fachdomäne sie aus ihrer eigenen Queue konsumiert. Jeder Schritt läuft jetzt, sobald die Bestellung existiert — unabhängig von den anderen.',
                'cs' => 'Zpracování jsem přestavěl tak, že každá objednávka publikuje zprávu a každá doména ji odebírá z vlastní fronty. Každý krok teď běží hned, jakmile objednávka existuje — nezávisle na ostatních.',
            ],
            'diagram' => [
                'source' => 'Shop · order placed',
                'hub' => 'RabbitMQ exchange',
                'targets' => ['queue: warehouse → worker', 'queue: invoicing → worker', 'queue: [other domain] → worker'],
            ],
            'diagram_caption' => [
                'en' => 'One message per order, one queue per domain — a failure in one domain no longer stops the others.',
                'de' => 'Eine Nachricht pro Bestellung, eine Queue pro Domäne — ein Fehler in einer Domäne hält die anderen nicht mehr auf.',
                'cs' => 'Jedna zpráva na objednávku, jedna fronta na doménu — chyba v jedné doméně už nezastaví ostatní.',
            ],
            'decisions' => [
                'en' => [
                    '**A dedicated queue per domain** — warehouse, invoicing and others are isolated and can be scaled or paused separately.',
                    '[How consumers run — e.g. long-running workers in Docker, supervised and restarted automatically.]',
                    '[How failures are handled — e.g. retries, dead-letter queue, idempotent handlers so a message can safely be processed twice.]',
                    '[How the switch happened — e.g. step by step, domain by domain, with cron as a fallback until each queue was proven.]',
                ],
                'de' => [
                    '**Eine eigene Queue pro Domäne** — Lager, Rechnungen und weitere Bereiche sind getrennt und lassen sich einzeln skalieren oder pausieren.',
                ],
                'cs' => [
                    '**Vlastní fronta pro každou doménu** — sklad, fakturace a další jsou oddělené a dají se škálovat nebo pozastavit samostatně.',
                ],
            ],
            'result' => [
                'en' => 'Order processing no longer depends on a schedule, and each domain can be scaled on its own as volume grows. [Add one sentence on what changed for the business or the team.]',
                'de' => 'Die Bestellverarbeitung hängt nicht mehr von einem Zeitplan ab, und jede Domäne lässt sich bei wachsendem Volumen einzeln skalieren.',
                'cs' => 'Zpracování objednávek už nezávisí na plánovači a každou doménu lze při růstu objemu škálovat samostatně.',
            ],
            'metrics' => [
                ['value' => '[X min → Y s]', 'label' => ['en' => 'time from order to warehouse', 'de' => 'Zeit von der Bestellung bis zum Lager', 'cs' => 'čas od objednávky do skladu']],
                ['value' => '[N]', 'label' => ['en' => 'domains on their own queue', 'de' => 'Domänen mit eigener Queue', 'cs' => 'domén s vlastní frontou']],
                ['value' => '[METRIC]', 'label' => ['en' => '[e.g. orders per day handled]']],
            ],
            'takeaway' => [
                'en' => '[One or two sentences — what you would do the same way, or differently, next time.]',
            ],
        ]);
    }

    private function faqs(): void
    {
        $faqs = [
            [
                'question' => ['en' => 'Do you work remotely or on-site?', 'de' => 'Arbeiten Sie remote oder vor Ort?', 'cs' => 'Pracujete na dálku, nebo na místě?'],
                'answer' => [
                    'en' => 'Mostly remotely — that is how I have worked with companies in Austria, Germany and the Czech Republic for years. I am based in Klagenfurt. [On-site meetings in Carinthia by arrangement.]',
                    'de' => 'Überwiegend remote — so arbeite ich seit Jahren mit Unternehmen in Österreich, Deutschland und Tschechien. Mein Standort ist Klagenfurt. [Termine vor Ort in Kärnten nach Vereinbarung.]',
                    'cs' => 'Většinou na dálku — takhle už roky spolupracuji s firmami v Rakousku, Německu a Česku. Sídlím v Klagenfurtu. [Osobní schůzky v Korutanech po domluvě.]',
                ],
            ],
            [
                'question' => ['en' => 'In which languages can we communicate?', 'de' => 'In welchen Sprachen können wir kommunizieren?', 'cs' => 'V jakých jazycích se můžeme domluvit?'],
                'answer' => [
                    'en' => 'Czech, English (B2, FCE) and German (B1). Documentation and code comments in English or German.',
                    'de' => 'Tschechisch, Englisch (B2, FCE) und Deutsch (B1). Dokumentation und Code-Kommentare auf Englisch oder Deutsch.',
                    'cs' => 'Česky, anglicky (B2, FCE) a německy (B1). Dokumentace a komentáře v kódu anglicky nebo německy.',
                ],
            ],
            [
                'question' => ['en' => 'How do you invoice — is VAT added?', 'de' => 'Wie rechnen Sie ab — kommt Umsatzsteuer dazu?', 'cs' => 'Jak fakturujete — připočítává se DPH?'],
                'answer' => [
                    'en' => 'As a registered sole trader (Einzelunternehmer) in Austria. Hourly work is billed monthly, projects by milestone. As a small business (Kleinunternehmer) I do not charge VAT — the amount on the invoice is the final amount.',
                    'de' => 'Als eingetragener Einzelunternehmer in Österreich. Stundenarbeit wird monatlich abgerechnet, Projekte nach Meilensteinen. Als Kleinunternehmer verrechne ich keine Umsatzsteuer — der Rechnungsbetrag ist der Endbetrag.',
                    'cs' => 'Jako registrovaný živnostník (Einzelunternehmer) v Rakousku. Hodinová práce se fakturuje měsíčně, projekty po milnících. Jako malý podnikatel (Kleinunternehmer) neúčtuji DPH — částka na faktuře je konečná.',
                ],
            ],
            [
                'question' => ['en' => 'Who owns the code?', 'de' => 'Wem gehört der Code?', 'cs' => 'Komu patří kód?'],
                'answer' => [
                    'en' => 'You do. The code is developed in your repository and the usage rights pass to you [as agreed in the contract, after full payment].',
                    'de' => 'Ihnen. Der Code entsteht in Ihrem Repository und die Nutzungsrechte gehen auf Sie über [wie im Vertrag vereinbart, nach vollständiger Bezahlung].',
                    'cs' => 'Vám. Kód vzniká ve vašem repozitáři a užívací práva přecházejí na vás [podle smlouvy, po úplném zaplacení].',
                ],
            ],
            [
                'question' => ['en' => 'Can you sign an NDA?', 'de' => 'Unterschreiben Sie eine Geheimhaltungsvereinbarung (NDA)?', 'cs' => 'Podepíšete NDA?'],
                'answer' => [
                    'en' => 'Yes, before we look at your code or internal documents.',
                    'de' => 'Ja, bevor wir uns Ihren Code oder interne Unterlagen ansehen.',
                    'cs' => 'Ano, ještě než se podíváme na váš kód nebo interní dokumenty.',
                ],
            ],
        ];

        foreach ($faqs as $sort => $data) {
            Faq::query()->updateOrCreate(
                ['page' => FaqPage::Services, 'sort' => $sort],
                [...$data, 'is_published' => true],
            );
        }
    }

    private function references(): void
    {
        // Placeholders from the design — hidden until real quotes are entered (docs/TODO-content.md).
        $references = [
            '[A short quote from a client, manager or colleague — one or two sentences about how you worked together.]',
            '[A second quote — ideally from a different kind of collaboration, e.g. a long-term client.]',
        ];

        foreach ($references as $sort => $quote) {
            Reference::query()->updateOrCreate(['sort' => $sort], [
                'quote' => ['en' => $quote],
                'name' => '[Name Surname]',
                'role' => '[Role]',
                'company' => '[Company]',
                'is_published' => false,
            ]);
        }
    }
}
