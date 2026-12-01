<?php

declare(strict_types=1);

return [
    'meta_title' => 'Leistungen — PHP-Entwicklung für Ihr Unternehmen',
    'meta_description' => 'Webanwendungen und E-Commerce, Modernisierung von Legacy-PHP, Schnittstellen und APIs, Wartung und Support — von einem unabhängigen Entwickler in Klagenfurt.',

    'title' => 'Zuverlässige PHP-Entwicklung für Ihr Unternehmen',
    'lead' => 'Ich unterstütze Unternehmen dabei, ihre Webanwendungen zu entwickeln, zu modernisieren und zu betreiben — als unabhängiger Entwickler mit Sitz in Klagenfurt, remote für Kunden in Österreich, Deutschland und Tschechien.',
    'cta_primary' => 'Erzählen Sie mir von Ihrem Projekt',
    'cta_secondary' => 'So arbeiten wir zusammen',

    'offer' => [
        'eyebrow' => '01 — Mein Angebot',
        'proven_on' => 'Umgesetzt bei:',
        'case_study' => 'Fallstudie:',
        'items' => [
            'build' => [
                'title' => 'Webanwendungen & E-Commerce',
                'text' => 'Neue Produkte und interne Werkzeuge, vom ersten Datenmodell bis zur Produktion — gebaut, um gewartet zu werden, nicht nur um live zu gehen.',
                'points' => [
                    'Webanwendungen und SaaS mit Laravel oder Symfony und Vue.js',
                    'Individuelle Onlineshops und Back-Office-Werkzeuge, auch mit Filament-Adminpanels',
                    'Architektur, Datenbankdesign, Docker und CI/CD vom ersten Tag an',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'Household Management App', 'route' => 'projects.index'],
                    ['label' => 'individuelle E-Commerce-Plattform für DES Solutions', 'route' => 'projects.index'],
                ],
            ],
            'modernise' => [
                'title' => 'Modernisierung von Legacy-PHP',
                'text' => 'Ihre Anwendung funktioniert, aber niemand traut sich, sie anzufassen. Ich bringe sie Schritt für Schritt auf den aktuellen Stand — ohne riskante Komplett-Neuentwicklung.',
                'points' => [
                    'Schrittweise Upgrades auf aktuelle PHP-8-Versionen mit Rector und PHPCompatibility',
                    'OOP-Struktur, PHPUnit-Tests und PHPStan in Codebasen, die so etwas nie hatten',
                    'Reproduzierbare Docker-Umgebungen, eine pro PHP-Version während des Upgrades',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'tropeninstitut.de — PHP 7.2 → 8.5', 'route' => 'projects.index'],
                    ['label' => 'OOP in einer Legacy-Versicherungsplattform', 'route' => 'projects.index'],
                ],
            ],
            'integrate' => [
                'title' => 'Schnittstellen & APIs',
                'text' => 'Ich verbinde Ihr System mit den Diensten, von denen es abhängt — und sorge dafür, dass die Daten auch bei wachsendem Volumen zuverlässig fließen.',
                'points' => [
                    'Entwurf und Wartung von REST-APIs',
                    'SOAP-Anbindungen an Versicherer und Unternehmenssysteme',
                    'Marktplätze und Shop-Werkzeuge — z. B. Limango, Billbee',
                    'Asynchrone Verarbeitung mit RabbitMQ-Message-Queues',
                ],
                'proof_label' => 'case_study',
                'proof' => [
                    ['label' => 'Bestellverarbeitung mit RabbitMQ', 'route' => 'projects.show', 'slug' => 'order-processing-rabbitmq'],
                ],
            ],
            'maintain' => [
                'title' => 'Wartung & Support',
                'text' => 'Ein Entwickler, der Ihr System kennt und bleibt — für Fehlerbehebungen, Verbesserungen und die Updates, die es sicher halten.',
                'points' => [
                    'Fehlerbehebung und Performance-Verbesserungen',
                    'Sicherheitsupdates und Aktualisierung von Abhängigkeiten',
                    'Laufende Weiterentwicklung im Rahmen eines vereinbarten Monatsbudgets',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'langjährige Entwicklung für DES Solutions seit 2021', 'route' => 'experience'],
                ],
            ],
        ],
    ],

    'process' => [
        'eyebrow' => '02 — Zusammenarbeit',
        'title' => 'Vom ersten Gespräch zur laufenden Software',
        'step' => 'Schritt :number',
        'steps' => [
            ['title' => 'Kennenlerngespräch', 'text' => '[Kostenlos, 30 Minuten.] Wir sprechen über Ihre Ziele, Ihr System und Ihren Zeitplan.'],
            ['title' => 'Analyse & Angebot', 'text' => 'Ich sehe mir den Code oder die Anforderungen an und sende Ihnen ein schriftliches Angebot mit Umfang, Aufwandsschätzung und Preismodell.'],
            ['title' => 'Entwicklung', 'text' => 'Kurze Iterationen mit regelmäßigen Demos. Der Code liegt in Ihrem Repository und wird ab dem ersten Commit von CI geprüft.'],
            ['title' => 'Übergabe & Betreuung', 'text' => 'Dokumentation und Übergabe — und auf Wunsch anschließend laufende Wartung.'],
        ],
    ],

    'direct' => [
        'eyebrow' => 'Mit wem Sie arbeiten',
        'title' => 'Eine Person — vom ersten Gespräch bis zum letzten Commit',
        'text' => [
            'Wenn Sie mich beauftragen, bekommen Sie mich — kein Team, das Sie nie kennenlernen. Ich höre zu, was Sie brauchen, schreibe den Code selbst und bleibe auch nach dem Launch erreichbar.',
            'Bevor ich beruflich Software entwickelt habe, habe ich beim Militär Menschen geführt. Dort habe ich gelernt, Verantwortung für das Ergebnis zu übernehmen und klar zu sagen, wenn etwas nicht nach Plan läuft.',
        ],
        'link' => 'Meine Geschichte lesen',
    ],

    'pricing' => [
        'eyebrow' => '03 — Formen der Zusammenarbeit',
        'title' => 'Wählen Sie, was zur Aufgabe passt',
        'most_common' => 'Am häufigsten',
        'models' => [
            ['title' => 'Stundenbasis', 'price' => '€ [RATE]', 'unit' => '/ Stunde', 'text' => 'Für kleinere Aufgaben, Code-Reviews, Beratung und Arbeiten mit noch offenem Umfang. Monatliche Abrechnung nach erfasster Zeit.'],
            ['title' => 'Projekt', 'price' => 'Fixpreis', 'unit' => '', 'text' => 'Für einen klar definierten Umfang nach der Analyse — eine neue Anwendung, ein Upgrade oder eine Schnittstelle. Zahlung nach Meilensteinen.', 'highlight' => true],
            ['title' => 'Monatliches Kontingent', 'price' => 'ab € [AMOUNT]', 'unit' => '/ Monat', 'text' => 'Ein reserviertes Stundenkontingent pro Monat für Wartung und Weiterentwicklung. Planbare Kosten, garantierte Kapazität.'],
        ],
        'vat' => 'Alle Preise sind Endpreise. Es wird keine Umsatzsteuer ausgewiesen — Kleinunternehmerregelung gemäß § 6 Abs. 1 Z 27 UStG.',
    ],

    'references' => [
        'eyebrow' => '04 — Referenzen',
        'title' => 'Was Menschen sagen, mit denen ich gearbeitet habe',
        'companies' => 'Unternehmen, für die ich gearbeitet habe',
    ],

    'faq' => [
        'eyebrow' => '05 — FAQ',
        'title' => 'Gut zu wissen',
    ],

    'cta' => [
        'title' => 'Erzählen Sie mir, woran Sie arbeiten.',
        'text' => 'Ein paar Zeilen genügen — ich antworte mit Rückfragen oder einem Vorschlag für die nächsten Schritte.',
        'button' => 'Nachricht schreiben',
    ],
];
