<?php

declare(strict_types=1);

return [
    'meta_title' => 'Erfahrung — von der Führungsaufgabe zum Code in Produktion',
    'meta_description' => 'PHP-Full-Stack-Entwickler mit über 6 Jahren kommerzieller Erfahrung mit SaaS und E-Commerce: DES Solutions, Chegg.net, Topforsport, iÚčto, NEXGEN IT — und fünf Jahre Führungserfahrung in der Tschechischen Armee.',

    'eyebrow' => 'Erfahrung',
    'title' => 'Von der Führung einer Gruppe im Einsatz zur Verantwortung für Code in Produktion',
    'lead' => 'PHP-Full-Stack-Entwickler mit über 6 Jahren kommerzieller Erfahrung mit SaaS- und E-Commerce-Plattformen — in Remote- und internationalen Teams und im deutschsprachigen Geschäftsumfeld.',
    'chips' => ['SaaS', 'E-Commerce', 'InsurTech', 'Buchhaltung', 'Remote · AT · DE · CZ'],

    'story' => [
        'eyebrow' => 'Meine Geschichte',
        'title' => 'Wie ich hierher gekommen bin',
        'caption' => '[Bildunterschrift — z. B. „Mein Arbeitsplatz in Klagenfurt.“]',
        'paragraphs' => [
            'Mit dem Programmieren habe ich aus reiner Neugier begonnen — ich wollte einfach wissen, wie die Dinge unter der Haube funktionieren. In der Schule und an der Universität habe ich in C# und Java programmiert und SPS-Steuerungen programmiert, aber das blieb immer im Studium, nie in der Praxis.',
            'Dann kamen fünf Jahre beim Militär. Als sich das Ende meiner Dienstzeit näherte, dachte ich daran, zum Programmieren zurückzukehren — und diesmal habe ich es richtig gemacht. Irgendwann war es kein Experiment mehr. Der Reiz des Programmierens hat mich gepackt: aus einer vagen Idee etwas zu machen, das tatsächlich läuft — und es dann sauber zu machen.',
            'Der Anfang war von viel Unsicherheit begleitet. Geändert hat sich meine Sichtweise: Jedes Projekt bringt mich weiter. Eine Legacy-Codebasis, ein unbekanntes Framework, ein System, das ich noch nie angebunden habe — jedes ist eine Chance, etwas zu lernen, was ich gestern noch nicht konnte.',
        ],
        'quote' => 'Jedes Projekt ist eine Gelegenheit, etwas Neues zu lernen.',
    ],

    'timeline' => [
        'title' => 'Berufserfahrung',
        'items' => [
            [
                'period' => '12/2021 — heute',
                'context' => 'Teilzeit · remote · Deutschland',
                'role' => 'Full-Stack-Entwickler',
                'company' => 'DES Solutions GbR',
                'text' => 'Entwicklung und Wartung einer individuellen E-Commerce-Plattform in PHP ohne Framework, mit Twig-Templates.',
                'points' => ['Marktplatz-Anbindung an Limango', 'Merkliste für Produkte', 'Bildverwaltung im Back-Office — Drehen, Skalieren, Optimieren — einschließlich UI/UX-Design'],
                'stack' => 'PHP · Twig · Laravel · Filament · JavaScript · REST API · Composer · Claude CLI',
            ],
            [
                'period' => '03/2026 — 06/2026',
                'context' => 'Eigenes Projekt · remote',
                'role' => 'Full-Stack-Entwickler',
                'company' => 'Household Management App',
                'text' => 'Eine Mehrbenutzer-SaaS-Anwendung für Haushaltslisten — Einkauf, Packlisten und To-dos — über den gesamten Lebenszyklus entwickelt, von der Architektur bis zum Deployment.',
                'points' => ['Listen, die alle Haushaltsmitglieder teilen', 'Produktkatalog mit Barcode-Scan', 'Echtzeit-Synchronisation zwischen Benutzern'],
                'stack' => 'Laravel · PHPStan · Vue.js · PostgreSQL · REST API · SASS · Docker · Claude CLI',
            ],
            [
                'period' => '06/2024 — 12/2025',
                'context' => 'Vollzeit · remote · Österreich',
                'role' => 'Backend-Entwickler',
                'company' => 'Chegg.net',
                'text' => 'Wartung und Weiterentwicklung von Österreichs führender SaaS-Plattform für Versicherungsmakler.',
                'points' => ['Neugestaltung des PDF-Drucksystems', 'SOAP-Anbindung der Kärntner Landesversicherung', 'Neues Statistik-Tool mit Filtern und Diagrammen', 'API-Feedback-System zur Verfolgung von Antragseinreichungen', 'Einführung von OOP-Prinzipien in der gesamten Legacy-Codebasis'],
                'stack' => 'PHP · MySQL (MariaDB) · SOAP · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '11/2022 — 05/2024',
                'context' => 'Vollzeit · remote',
                'role' => 'Backend-Entwickler',
                'company' => 'Topforsport / 11teamsports',
                'text' => 'Entwicklung und Wartung einer proprietären E-Commerce-Plattform mit Schwerpunkt auf Back-Office-Funktionen.',
                'points' => ['Refactoring und Skalierung der Bestellverarbeitung: von Cronjobs zu RabbitMQ-Message-Queues mit einer eigenen Queue pro Domäne (Lager, Rechnungen und mehr)'],
                'stack' => 'PHP (Nette, Symfony) · MySQL (MariaDB) · RabbitMQ · Docker · GitLab CI/CD · REST API',
            ],
            [
                'period' => '12/2020 — 09/2022',
                'context' => 'Vollzeit, später Teilzeit · remote · Tschechien',
                'role' => 'PHP-Entwickler',
                'company' => 'Direct Accounting (iÚčto)',
                'text' => 'Online-Buchhaltungs-SaaS — Fehlerbehebung, Optimierung, neue Funktionen und Verwaltung der REST-API.',
                'points' => ['Aufbau eines kompletten Benachrichtigungssystems von Grund auf: Backend, Frontend, Verwaltung im Admin und eine skalierbare Basis für künftige Systembenachrichtigungen'],
                'stack' => 'PHP (Zend, Symfony) · PHPStan · MySQL · Docker · CI/CD · REST API',
            ],
            [
                'period' => '05/2020 — 02/2021',
                'context' => 'Vollzeit · hybrid · Tschechien',
                'role' => 'Webentwickler',
                'company' => 'NEXGEN IT',
                'text' => 'Websites und CMS-basierte Anwendungen für mehrere Kunden gleichzeitig — vor allem Einbindung von HTML-Templates in ein proprietäres CRM-Backend, mit Symfony und einem eigenen MVC-Framework.',
                'points' => [],
                'stack' => 'PHP (Symfony) · HTML · CSS · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '08/2014 — 12/2019',
                'context' => 'Armee der Tschechischen Republik',
                'role' => 'Führungsaufgaben',
                'company' => 'Tschechische Armee',
                'text' => 'Leitung einer Spezialgruppe in einem internationalen Umfeld, einschließlich eines Einsatzes in Norwegen.',
                'points' => ['Planung und Auswertung von Aktivitäten; Beurteilung von Teammitgliedern', 'Projektorganisation mit Dokumentation und Berichten in englischer Sprache', 'Ausarbeitung von Vorschlägen für Vorgesetzte'],
                'note' => 'Was ich mitgenommen habe: Planung unter Druck, Verantwortung für Ergebnisse und klare schriftliche Kommunikation.',
            ],
            [
                'period' => '2009 — 2014',
                'context' => 'Ausbildung · Brno, Tschechien',
                'role' => 'Ing. (Master)',
                'company' => 'Universität für Verteidigung',
                'text' => 'Automatisierte Steuerungssysteme & Software Engineering — Softwaretechnik, Regelungstechnik und angewandte Mathematik. Abschlussarbeit über Automatisierung und Datenverarbeitung.',
                'points' => [],
            ],
        ],
    ],

    'beyond' => [
        'eyebrow' => 'Abseits des Codes',
        'title' => 'Ein Mensch, nicht nur ein Profil',
        'text' => '[Zwei Sätze darüber, was Sie tun, wenn Sie den Laptop zuklappen — und was das über Ihre Arbeitsweise sagt.]',
        'hobbies' => [
            ['title' => '[Hobby 1]', 'text' => '[Eine Zeile dazu]'],
            ['title' => '[Hobby 2]', 'text' => '[Eine Zeile dazu]'],
            ['title' => '[Hobby 3]', 'text' => '[Eine Zeile dazu]'],
        ],
    ],

    'languages' => [
        'title' => 'Sprachen',
        'items' => [
            'Tschechisch' => 'Muttersprache',
            'Englisch' => 'B2 · FCE-Zertifikat',
            'Deutsch' => 'B1 · zertifiziert',
        ],
    ],

    'certificates' => [
        'title' => 'Zertifikate & Kurse',
        'items' => ['FCE (Cambridge B2)', 'Design Patterns', 'Relationale Datenbanken & SQL', 'Modernes JavaScript (ES2015+)', 'Vue.js', 'React', 'Angular', 'Docker', 'Secure-Coding-Kurs (nach OWASP)'],
    ],

    'learning' => [
        'title' => 'Ständig dazulernen',
        'text' => 'Seit 2019 laufendes Selbststudium neben der kommerziellen Arbeit — PHP-Frameworks, JavaScript, Docker, Testen mit PHPUnit und DevOps. Interesse an den Interna von PHP: SAPI, PHP-FPM, OPcache und die Zend VM.',
    ],

    'cv' => [
        'title' => 'Lebenslauf',
        'text' => 'Der vollständige Lebenslauf als zweiseitiges PDF.',
        'missing' => 'Der Lebenslauf ist hier bald verfügbar.',
    ],
];
