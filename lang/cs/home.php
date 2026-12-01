<?php

declare(strict_types=1);

return [
    'meta_title' => 'Ing. Jan Svoboda — PHP Full-Stack vývojář v Klagenfurtu',
    'meta_description' => 'PHP full-stack vývojář na volné noze v Klagenfurtu: webové aplikace v Laravelu, Symfony a Vue.js, modernizace legacy PHP, integrace a údržba.',

    'hero' => [
        'eyebrow' => '// PHP Full-Stack vývojář · Klagenfurt, Rakousko',
        'lead' => 'Stavím webové aplikace od začátku do konce — od návrhu databáze a API přes frontend ve Vue až po CI pipeline, která to celé nasadí. Přes 6 let komerčního vývoje v PHP v SaaS a e-commerce, ve vzdálených a mezinárodních týmech — a od prosince 2026 k dispozici jako freelancer pro firmy v Rakousku i jinde.',
        'cta_primary' => 'S čím vám pomůžu',
        'cta_secondary' => 'Moje práce',
        'caption' => 'Jan · Klagenfurt',
    ],

    'stack' => [
        'eyebrow' => '01 — Stack',
        'title' => 'Nástroje, se kterými pracuji každý den',
        'link' => 'Jak je používám',
        'groups' => [
            ['title' => 'Backend', 'items' => ['PHP 8 · Laravel', 'Symfony · Nette', 'REST API · RabbitMQ']],
            ['title' => 'Frontend', 'items' => ['Vue.js', 'HTML · CSS', 'JavaScript']],
            ['title' => 'Data', 'items' => ['MySQL · MariaDB', 'PostgreSQL', 'REST · SOAP']],
            ['title' => 'Kvalita a provoz', 'items' => ['Docker', 'GitLab CI/CD', 'PHPStan']],
            ['title' => 'AI', 'items' => ['Claude Code', 'Claude CLI', 'Agentní workflow']],
        ],
    ],

    'experience' => [
        'eyebrow' => '02 — Zkušenosti',
        'title' => 'Od vedení týmu k dodávání kódu',
        'intro' => 'Disciplína, odpovědnost a jasná komunikace — to jsem si odnesl z pěti let vedení lidí v náročných podmínkách.',
        'link' => 'Celý příběh',
        'items' => [
            ['period' => '2026', 'title' => 'Vlastní SaaS — Household Management App', 'text' => 'Víceuživatelská aplikace v Laravelu a Vue se sdílenými seznamy, skenováním čárových kódů a synchronizací v reálném čase.'],
            ['period' => '2020 — 2025', 'title' => 'PHP vývojář v SaaS a e-commerce', 'text' => 'Chegg.net (pojišťovací makléři, AT), Topforsport / 11teamsports, online účetnictví iÚčto, NEXGEN IT — a od roku 2021 na částečný úvazek pro DES Solutions (DE).'],
            ['period' => '2014 — 2019', 'title' => 'Velitelské funkce, Armáda České republiky', 'text' => 'Vedení specializované skupiny v mezinárodním prostředí, včetně nasazení v Norsku.'],
        ],
    ],

    'projects' => [
        'eyebrow' => '03 — Vybrané projekty',
        'title' => 'Nedávná práce',
        'link' => 'Všechny projekty',
        'case_study' => 'Přečíst případovou studii',
    ],

    'services' => [
        'eyebrow' => '04 — Služby',
        'title' => 'Jak můžu pomoct vaší firmě',
        'link' => 'Služby a spolupráce',
        'items' => [
            'build' => ['title' => 'Webové aplikace a e-commerce', 'text' => 'Od MVP po produkci — Laravel, Symfony a Vue.'],
            'modernise' => ['title' => 'Modernizace legacy PHP', 'text' => 'Upgrade na PHP 8, refaktoring a statická analýza.'],
            'integrate' => ['title' => 'Integrace a API', 'text' => 'REST, SOAP, marketplace a fronty zpráv.'],
            'maintain' => ['title' => 'Údržba a podpora', 'text' => 'Průběžný vývoj, opravy a bezpečnostní aktualizace.'],
        ],
    ],

    'contact' => [
        'eyebrow' => '05 — Kontakt',
        'direct' => 'Budete mluvit přímo se mnou — kdo vám odpovídá, ten i píše kód.',
        'title' => 'Máte projekt nebo pozici? Pojďme se domluvit.',
        'cta' => 'Napište mi',
    ],
];
