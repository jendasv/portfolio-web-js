<?php

declare(strict_types=1);

return [
    'meta_title' => 'Zkušenosti — od velení k produkčnímu kódu',
    'meta_description' => 'PHP full-stack vývojář s více než 6 lety komerční praxe v SaaS a e-commerce: DES Solutions, Chegg.net, Topforsport, iÚčto, NEXGEN IT — a pět let velitelské praxe v Armádě ČR.',

    'eyebrow' => 'Zkušenosti',
    'title' => 'Od vedení skupiny v terénu k odpovědnosti za kód v produkci',
    'lead' => 'PHP Full-Stack vývojář s více než 6 lety komerční praxe na SaaS a e-commerce platformách — ve vzdálených, mezinárodních týmech a v německy mluvícím obchodním prostředí.',
    'chips' => ['SaaS', 'E-commerce', 'InsurTech', 'Účetnictví', 'Remote · AT · DE · CZ'],

    'story' => [
        'eyebrow' => 'Můj příběh',
        'title' => 'Jak jsem se sem dostal',
        'caption' => '[Popisek — např. „Moje pracovní místo v Klagenfurtu.“]',
        'paragraphs' => [
            'Programovat jsem začal z čisté zvědavosti — prostě jsem chtěl vědět, jak věci fungují pod kapotou. Na střední a vysoké škole jsem psal kód v C# a Javě a programoval PLC, ale vždycky to zůstalo u studia, nikdy ne v praxi.',
            'Pak přišlo pět let v armádě. Když se blížil konec služby, přemýšlel jsem o návratu k programování — a tentokrát jsem to udělal pořádně. Někde po cestě to přestal být experiment. Kouzlo programování mě chytlo: vzít mlhavý nápad a udělat z něj něco, co opravdu běží — a pak to uklidit.',
            'Začátek provázela spousta nejistoty. Změnil se ale můj pohled: každý projekt mě posune někam dál. Legacy kód, neznámý framework, systém, se kterým jsem se nikdy neintegroval — každý je příležitost naučit se něco, co jsem včera neuměl.',
        ],
        'quote' => 'Každý projekt je příležitost naučit se něco nového.',
    ],

    'timeline' => [
        'title' => 'Kariéra',
        'items' => [
            [
                'period' => '12/2021 — dosud',
                'context' => 'Částečný úvazek · remote · Německo',
                'role' => 'Full-Stack vývojář',
                'company' => 'DES Solutions GbR',
                'text' => 'Vývoj a údržba e-commerce platformy na míru, postavené v PHP bez frameworku, se šablonami Twig.',
                'points' => ['Napojení na marketplace Limango', 'Systém oblíbených produktů', 'Správa obrázků v back-office — otáčení, změna velikosti, optimalizace — včetně návrhu UI/UX'],
                'stack' => 'PHP · Twig · Laravel · Filament · JavaScript · REST API · Composer · Claude CLI',
            ],
            [
                'period' => '03/2026 — 06/2026',
                'context' => 'Vlastní projekt · remote',
                'role' => 'Full-Stack vývojář',
                'company' => 'Household Management App',
                'text' => 'Víceuživatelská SaaS aplikace pro seznamy v domácnosti — nákupy, balení a úkoly — vyvinutá v celém životním cyklu, od architektury po nasazení.',
                'points' => ['Seznamy sdílené mezi členy domácnosti', 'Katalog produktů se skenováním čárových kódů', 'Synchronizace mezi uživateli v reálném čase'],
                'stack' => 'Laravel · PHPStan · Vue.js · PostgreSQL · REST API · SASS · Docker · Claude CLI',
            ],
            [
                'period' => '06/2024 — 12/2025',
                'context' => 'Plný úvazek · remote · Rakousko',
                'role' => 'Backend vývojář',
                'company' => 'Chegg.net',
                'text' => 'Údržba a vývoj přední rakouské SaaS platformy pro pojišťovací makléře.',
                'points' => ['Přepracování tisku PDF', 'SOAP integrace s Kärntner Landesversicherung', 'Nový statistický nástroj s filtry a grafy', 'API zpětné vazby pro sledování podání smluv', 'Zavedení principů OOP v celém legacy kódu'],
                'stack' => 'PHP · MySQL (MariaDB) · SOAP · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '11/2022 — 05/2024',
                'context' => 'Plný úvazek · remote',
                'role' => 'Backend vývojář',
                'company' => 'Topforsport / 11teamsports',
                'text' => 'Vývoj a údržba proprietární e-commerce platformy se zaměřením na back-office.',
                'points' => ['Refaktoring a škálování zpracování objednávek: z cron jobů na fronty zpráv v RabbitMQ, s vlastní frontou pro každou doménu (sklad, fakturace a další)'],
                'stack' => 'PHP (Nette, Symfony) · MySQL (MariaDB) · RabbitMQ · Docker · GitLab CI/CD · REST API',
            ],
            [
                'period' => '12/2020 — 09/2022',
                'context' => 'Plný, později částečný úvazek · remote · Česko',
                'role' => 'PHP vývojář',
                'company' => 'Direct Accounting (iÚčto)',
                'text' => 'Online účetní SaaS — opravy chyb, optimalizace, nové funkce a správa REST API.',
                'points' => ['Kompletní systém notifikací postavený od nuly: backend, frontend, správa v administraci a škálovatelný základ pro další systémové notifikace'],
                'stack' => 'PHP (Zend, Symfony) · PHPStan · MySQL · Docker · CI/CD · REST API',
            ],
            [
                'period' => '05/2020 — 02/2021',
                'context' => 'Plný úvazek · hybridně · Česko',
                'role' => 'Webový vývojář',
                'company' => 'NEXGEN IT',
                'text' => 'Weby a aplikace postavené na CMS pro několik klientů najednou — hlavně napojování HTML šablon na proprietární CRM backend, se Symfony a vlastním MVC frameworkem.',
                'points' => [],
                'stack' => 'PHP (Symfony) · HTML · CSS · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '08/2014 — 12/2019',
                'context' => 'Armáda České republiky',
                'role' => 'Velitelské funkce',
                'company' => 'Armáda ČR',
                'text' => 'Vedení specializované skupiny v mezinárodním prostředí, včetně nasazení v Norsku.',
                'points' => ['Plánování a vyhodnocování činností; hodnocení členů týmu', 'Organizace projektů s dokumentací a reporty psanými v angličtině', 'Příprava podkladů a návrhů pro nadřízené'],
                'note' => 'Co jsem si odnesl: plánování pod tlakem, odpovědnost za výsledek a jasnou písemnou komunikaci.',
            ],
            [
                'period' => '2009 — 2014',
                'context' => 'Vzdělání · Brno, Česko',
                'role' => 'Ing.',
                'company' => 'Univerzita obrany',
                'text' => 'Automatizované systémy řízení a softwarové inženýrství — softwarové inženýrství, řídicí systémy a aplikovaná matematika. Diplomová práce o automatizaci a zpracování dat.',
                'points' => [],
            ],
        ],
    ],

    'beyond' => [
        'eyebrow' => 'Mimo kód',
        'title' => 'Člověk, ne jen profil',
        'text' => '[Dvě věty o tom, co děláte, když zavřete notebook — a co to říká o tom, jak pracujete.]',
        'hobbies' => [
            ['title' => '[Koníček 1]', 'text' => '[Jeden řádek o něm]'],
            ['title' => '[Koníček 2]', 'text' => '[Jeden řádek o něm]'],
            ['title' => '[Koníček 3]', 'text' => '[Jeden řádek o něm]'],
        ],
    ],

    'languages' => [
        'title' => 'Jazyky',
        'items' => [
            'Čeština' => 'rodilý mluvčí',
            'Angličtina' => 'B2 · certifikát FCE',
            'Němčina' => 'B1 · certifikát',
        ],
    ],

    'certificates' => [
        'title' => 'Certifikáty a kurzy',
        'items' => ['FCE (Cambridge B2)', 'Návrhové vzory', 'Relační databáze a SQL', 'Moderní JavaScript (ES2015+)', 'Vue.js', 'React', 'Angular', 'Docker', 'Kurz secure coding (podle OWASP)'],
    ],

    'learning' => [
        'title' => 'Pořád se učím',
        'text' => 'Od roku 2019 souběžně s komerční prací průběžné samostudium — PHP frameworky, JavaScript, Docker, testování s PHPUnit a DevOps. Zajímá mě, jak PHP funguje uvnitř: SAPI, PHP-FPM, OPcache a Zend VM.',
    ],

    'cv' => [
        'title' => 'Životopis',
        'text' => 'Kompletní životopis jako dvoustránkové PDF.',
        'missing' => 'Životopis tu bude brzy ke stažení.',
    ],
];
