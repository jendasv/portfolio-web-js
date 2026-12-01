<?php

declare(strict_types=1);

return [
    'meta_title' => 'Služby — vývoj v PHP pro vaši firmu',
    'meta_description' => 'Webové aplikace a e-commerce, modernizace legacy PHP, integrace a API, údržba a podpora — od nezávislého vývojáře z Klagenfurtu.',

    'title' => 'Spolehlivý vývoj v PHP pro vaši firmu',
    'lead' => 'Pomáhám firmám stavět, modernizovat a provozovat webové aplikace — jako nezávislý vývojář se sídlem v Klagenfurtu, na dálku pro klienty v Rakousku, Německu a Česku.',
    'cta_primary' => 'Napište mi o svém projektu',
    'cta_secondary' => 'Jak spolupracujeme',

    'offer' => [
        'eyebrow' => '01 — Co nabízím',
        'proven_on' => 'Ověřeno na:',
        'case_study' => 'Případová studie:',
        'items' => [
            'build' => [
                'title' => 'Webové aplikace a e-commerce',
                'text' => 'Nové produkty i interní nástroje, od prvního datového modelu po produkci — postavené tak, aby se daly udržovat, ne jen spustit.',
                'points' => [
                    'Webové aplikace a SaaS v Laravelu nebo Symfony s Vue.js',
                    'E-shopy na míru a back-office nástroje, včetně administrace ve Filamentu',
                    'Architektura, návrh databáze, Docker a CI/CD od prvního dne',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'Household Management App', 'route' => 'projects.index'],
                    ['label' => 'e-commerce platforma na míru pro DES Solutions', 'route' => 'projects.index'],
                ],
            ],
            'modernise' => [
                'title' => 'Modernizace legacy PHP',
                'text' => 'Vaše aplikace funguje, ale nikdo si na ni netroufne sáhnout. Postupně ji dostanu do aktuálního stavu — bez riskantního přepisu všeho najednou.',
                'points' => [
                    'Postupný upgrade na aktuální PHP 8 s Rectorem a PHPCompatibility',
                    'OOP struktura, testy v PHPUnit a PHPStan v kódu, který je nikdy neměl',
                    'Reprodukovatelná Docker prostředí, během upgradu jedno pro každou verzi PHP',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'tropeninstitut.de — PHP 7.2 → 8.5', 'route' => 'projects.index'],
                    ['label' => 'OOP v legacy pojišťovací platformě', 'route' => 'projects.index'],
                ],
            ],
            'integrate' => [
                'title' => 'Integrace a API',
                'text' => 'Propojím váš systém se službami, na kterých závisí — a zajistím, aby data tekla spolehlivě i při rostoucím provozu.',
                'points' => [
                    'Návrh a údržba REST API',
                    'SOAP integrace s pojišťovnami a podnikovými systémy',
                    'Marketplace a nástroje pro e-shopy — např. Limango, Billbee',
                    'Asynchronní zpracování přes fronty zpráv v RabbitMQ',
                ],
                'proof_label' => 'case_study',
                'proof' => [
                    ['label' => 'Zpracování objednávek přes RabbitMQ', 'route' => 'projects.show', 'slug' => 'order-processing-rabbitmq'],
                ],
            ],
            'maintain' => [
                'title' => 'Údržba a podpora',
                'text' => 'Vývojář, který zná váš systém a zůstává — pro opravy, vylepšení a aktualizace, které ho drží v bezpečí.',
                'points' => [
                    'Opravy chyb a zlepšení výkonu',
                    'Bezpečnostní aktualizace a upgrade závislostí',
                    'Průběžný vývoj funkcí v rámci dohodnutého měsíčního rozpočtu',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'dlouhodobý vývoj pro DES Solutions od roku 2021', 'route' => 'experience'],
                ],
            ],
        ],
    ],

    'process' => [
        'eyebrow' => '02 — Jak spolupracujeme',
        'title' => 'Od prvního hovoru k běžícímu softwaru',
        'step' => 'Krok :number',
        'steps' => [
            ['title' => 'Úvodní hovor', 'text' => '[Zdarma, 30 minut.] Probereme vaše cíle, systém a časový plán.'],
            ['title' => 'Analýza a nabídka', 'text' => 'Projdu kód nebo požadavky a pošlu písemnou nabídku s rozsahem, odhadem a cenovým modelem.'],
            ['title' => 'Vývoj', 'text' => 'Krátké iterace s pravidelnými ukázkami. Kód žije ve vašem repozitáři a od prvního commitu ho kontroluje CI.'],
            ['title' => 'Předání a podpora', 'text' => 'Dokumentace a předání — a pokud chcete, i následná průběžná údržba.'],
        ],
    ],

    'direct' => [
        'eyebrow' => 'S kým budete pracovat',
        'title' => 'Jeden člověk od prvního hovoru po poslední commit',
        'text' => [
            'Když si mě najmete, dostanete mě — ne tým, který nikdy neuvidíte. Vyslechnu, co potřebujete, kód napíšu sám a po spuštění zůstanu k zastižení.',
            'Než jsem začal psát software profesionálně, vedl jsem lidi v armádě. Naučilo mě to brát odpovědnost za výsledek a jasně říct, když něco nejde podle plánu.',
        ],
        'link' => 'Přečtěte si můj příběh',
    ],

    'pricing' => [
        'eyebrow' => '03 — Formy spolupráce',
        'title' => 'Vyberte, co se k zakázce hodí',
        'most_common' => 'Nejčastější',
        'models' => [
            ['title' => 'Hodinově', 'price' => '€ [RATE]', 'unit' => '/ hodina', 'text' => 'Pro menší úkoly, code review, konzultace a práci, jejíž rozsah je ještě otevřený. Fakturace měsíčně podle odpracovaného času.'],
            ['title' => 'Projekt', 'price' => 'Pevná cena', 'unit' => '', 'text' => 'Pro jasně vymezený rozsah po analýze — nová aplikace, upgrade nebo integrace. Platba po milnících.', 'highlight' => true],
            ['title' => 'Měsíční paušál', 'price' => 'od € [AMOUNT]', 'unit' => '/ měsíc', 'text' => 'Rezervovaný počet hodin každý měsíc na údržbu a průběžný vývoj. Předvídatelné náklady, garantovaná kapacita.'],
        ],
        'vat' => 'Všechny ceny jsou konečné. DPH se neúčtuje — osvobození pro malé podnikatele (Kleinunternehmerregelung) podle § 6 odst. 1 bod 27 rakouského UStG.',
    ],

    'references' => [
        'eyebrow' => '04 — Reference',
        'title' => 'Co říkají lidé, se kterými jsem pracoval',
        'companies' => 'Firmy, pro které jsem pracoval',
    ],

    'faq' => [
        'eyebrow' => '05 — Časté dotazy',
        'title' => 'Dobré vědět',
    ],

    'cta' => [
        'title' => 'Napište mi, na čem pracujete.',
        'text' => 'Stačí pár řádků — odpovím otázkami nebo návrhem dalšího postupu.',
        'button' => 'Napište mi',
    ],
];
