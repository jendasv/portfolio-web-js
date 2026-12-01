<?php

declare(strict_types=1);

return [
    'meta_title' => 'Stack — nástroje a proč je volím',
    'meta_description' => 'PHP 8, Laravel, Symfony, Vue.js, PostgreSQL, RabbitMQ, Docker, PHPStan, bezpečnost aplikací a vývoj s pomocí AI — s čím pracuji a k čemu se který nástroj hodí.',

    'eyebrow' => 'Stack',
    'title' => 'Nástroje — a proč je volím',
    'lead' => 'Stack je soubor kompromisů. Tady je, s čím pracuji a k čemu se která část hodí.',

    'groups' => [
        [
            'title' => 'Backend',
            'items' => [
                'PHP 8' => 'Striktní typy, enumy, readonly třídy — a zavádění OOP do legacy kódu, který ho nikdy neměl.',
                'Laravel · Filament' => 'Moje volba pro nové produkty: Household Management SaaS, back-office nástroje ve Filamentu.',
                'Symfony · Nette · Zend' => 'Roky produkční práce na e-commerce a účetních platformách.',
                'PHP bez frameworku · Twig' => 'Platformy na míru a vlastní MVC frameworky — udržované a rozšiřované.',
                'PHPUnit · Composer' => 'Testy, které hlídají refaktoring, a čistá správa závislostí.',
            ],
        ],
        [
            'title' => 'Frontend',
            'items' => [
                'Vue.js' => 'Od malých interaktivních ostrůvků po celá rozhraní s aktualizacemi v reálném čase.',
                'JavaScript · TypeScript' => 'Moderní ES2015+ pro nový kód, jQuery tam, kde na něm legacy aplikace stále závisí.',
                'HTML5 · CSS3 · SASS' => 'Sémantický markup, udržovatelné styly a UI/UX pro back-office nástroje.',
            ],
        ],
        [
            'title' => 'Data',
            'items' => [
                'MySQL · MariaDB' => 'Páteř většiny platforem, na kterých jsem pracoval — e-commerce, účetnictví, pojištění.',
                'PostgreSQL' => 'Moje výchozí volba pro nové projekty, včetně vlastního SaaS.',
            ],
        ],
        [
            'title' => 'API a integrace',
            'items' => [
                'REST API' => 'Návrh a údržba API, včetně zpětné vazby pro sledování podání.',
                'SOAP' => 'Integrace se SOAP službami pojišťovny (Kärntner Landesversicherung).',
                'Marketplace' => 'Napojení e-shopu na marketplace Limango.',
                'RabbitMQ' => 'Převod zpracování objednávek z cron jobů na fronty zpráv podle domén.',
            ],
        ],
        [
            'title' => 'Kvalita a DevOps',
            'items' => [
                'PHPStan · Rector' => 'Statická analýza a automatický, přezkoumatelný refaktoring — chyby zachycené ještě před review.',
                'GitLab CI/CD' => 'Pipeline, které při každém pushi testují, analyzují a nasazují.',
                'Docker' => 'Reprodukovatelná prostředí od lokálního vývoje po nasazení.',
                'Git · PhpStorm · Postman' => 'Každodenní výbava.',
            ],
        ],
        [
            'title' => 'Bezpečnost aplikací',
            'items' => [
                'OWASP Top 10' => 'Bezpečný kód jako výchozí stav, podložený kurzem secure coding podle OWASP.',
                'Auth · OAuth 2.0' => 'Správně udělaná autentizace a autorizace, včetně OAuth 2.0.',
                'Správa tajemství' => 'Klíče a přístupové údaje zůstávají mimo kód.',
                'Secure SDLC' => 'Bezpečnost jako součást vývojového procesu, ne dodatečná myšlenka.',
            ],
        ],
        [
            'title' => 'AI',
            'subtitle' => 'Programování a práce s agenty',
            'items' => [
                'Claude Code' => 'Agentní programování v terminálu, součást mé každodenní práce — průzkum neznámého kódu, refaktoring, psaní testů.',
                'Claude CLI' => 'Skriptované, opakovatelné úlohy v shellu a v automatizaci.',
                'Agentní workflow' => 'Vícekrokové úlohy předané agentovi s jasným rozsahem a kontextem. [PŘÍKLAD Z VAŠÍ PRÁCE]',
                'AI funkce v aplikacích' => 'Návrh funkcí postavených na LLM s ohledem na cache a náklady. [PŘÍKLAD / ODSTRANIT]',
            ],
            'note' => 'AI práci zrychluje, ale nenahrazuje porozumění. Vygenerovaný kód prochází stejnou kontrolou jako můj — PHPStan, testy, CI a review před mergem.',
        ],
    ],

    'cta' => [
        'title' => 'Podívejte se na stack ve skutečných projektech.',
        'button' => 'Zobrazit projekty',
    ],
];
