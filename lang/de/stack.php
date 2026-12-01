<?php

declare(strict_types=1);

return [
    'meta_title' => 'Stack — Werkzeuge und warum ich sie wähle',
    'meta_description' => 'PHP 8, Laravel, Symfony, Vue.js, PostgreSQL, RabbitMQ, Docker, PHPStan, Anwendungssicherheit und KI-gestützte Entwicklung — womit ich arbeite und wofür sich jedes Werkzeug eignet.',

    'eyebrow' => 'Stack',
    'title' => 'Werkzeuge — und warum ich sie wähle',
    'lead' => 'Ein Stack ist eine Reihe von Abwägungen. Hier sehen Sie, womit ich arbeite und wofür sich jedes Werkzeug eignet.',

    'groups' => [
        [
            'title' => 'Backend',
            'items' => [
                'PHP 8' => 'Strict Types, Enums, readonly-Klassen — und OOP in Legacy-Codebasen, die so etwas nie hatten.',
                'Laravel · Filament' => 'Meine Wahl für neue Produkte: das Household-Management-SaaS, Back-Office-Werkzeuge mit Filament.',
                'Symfony · Nette · Zend' => 'Jahrelange Arbeit in Produktion an E-Commerce- und Buchhaltungsplattformen.',
                'PHP ohne Framework · Twig' => 'Individuelle Plattformen und hauseigene MVC-Frameworks, gewartet und erweitert.',
                'PHPUnit · Composer' => 'Tests, die Refactorings absichern, und saubere Verwaltung von Abhängigkeiten.',
            ],
        ],
        [
            'title' => 'Frontend',
            'items' => [
                'Vue.js' => 'Von kleinen interaktiven Inseln bis zu kompletten Oberflächen mit Echtzeit-Updates.',
                'JavaScript · TypeScript' => 'Modernes ES2015+ für neuen Code, jQuery dort, wo Legacy-Anwendungen noch darauf angewiesen sind.',
                'HTML5 · CSS3 · SASS' => 'Semantisches Markup, wartbare Styles und UI/UX für Back-Office-Werkzeuge.',
            ],
        ],
        [
            'title' => 'Daten',
            'items' => [
                'MySQL · MariaDB' => 'Das Rückgrat der meisten Plattformen, an denen ich gearbeitet habe — E-Commerce, Buchhaltung, Versicherungen.',
                'PostgreSQL' => 'Meine Standardwahl für neue Projekte, auch für mein eigenes SaaS.',
            ],
        ],
        [
            'title' => 'APIs & Schnittstellen',
            'items' => [
                'REST API' => 'Entwurf und Wartung von APIs, einschließlich Rückmelde-Prozessen zur Verfolgung von Einreichungen.',
                'SOAP' => 'Anbindung an die SOAP-Dienste eines Versicherers (Kärntner Landesversicherung).',
                'Marktplätze' => 'Anbindung eines Onlineshops an den Marktplatz Limango.',
                'RabbitMQ' => 'Umstellung der Bestellverarbeitung von Cronjobs auf Message Queues pro Domäne.',
            ],
        ],
        [
            'title' => 'Qualität & DevOps',
            'items' => [
                'PHPStan · Rector' => 'Statische Analyse und automatisiertes, nachvollziehbares Refactoring — Fehler werden vor dem Review gefunden.',
                'GitLab CI/CD' => 'Pipelines, die bei jedem Push testen, analysieren und ausliefern.',
                'Docker' => 'Reproduzierbare Umgebungen von der lokalen Entwicklung bis zum Deployment.',
                'Git · PhpStorm · Postman' => 'Das tägliche Handwerkszeug.',
            ],
        ],
        [
            'title' => 'Anwendungssicherheit',
            'items' => [
                'OWASP Top 10' => 'Sicherer Code als Standard, gestützt auf einen Secure-Coding-Kurs nach OWASP.',
                'Auth · OAuth 2.0' => 'Authentifizierung und Autorisierung richtig umgesetzt, einschließlich OAuth-2.0-Abläufen.',
                'Verwaltung von Secrets' => 'Schlüssel und Zugangsdaten bleiben außerhalb des Codes.',
                'Secure SDLC' => 'Sicherheit als Teil des Entwicklungsprozesses, nicht als Nachgedanke.',
            ],
        ],
        [
            'title' => 'KI',
            'subtitle' => 'Programmierung & Einsatz von Agenten',
            'items' => [
                'Claude Code' => 'Agentisches Programmieren im Terminal, Teil meines Arbeitsalltags — zum Erkunden unbekannter Codebasen, für Refactorings und Tests.',
                'Claude CLI' => 'Skriptgesteuerte, wiederholbare Aufgaben in der Shell und in der Automatisierung.',
                'Agenten-Workflows' => 'Mehrstufige Aufgaben, die ein Agent mit klarem Umfang und Kontext übernimmt. [BEISPIEL AUS IHRER ARBEIT]',
                'KI-Funktionen in Anwendungen' => 'Entwurf von LLM-gestützten Funktionen mit Blick auf Caching und Kosten. [BEISPIEL / ENTFERNEN]',
            ],
            'note' => 'KI beschleunigt die Arbeit, ersetzt aber nicht das Verständnis. Generierter Code durchläuft dieselbe Prüfung wie meiner — PHPStan, Tests, CI und ein Review vor dem Merge.',
        ],
    ],

    'cta' => [
        'title' => 'Den Stack in echten Projekten sehen.',
        'button' => 'Projekte ansehen',
    ],
];
