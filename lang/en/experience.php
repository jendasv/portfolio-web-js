<?php

declare(strict_types=1);

return [
    'meta_title' => 'Experience — from leadership to production code',
    'meta_description' => 'PHP full-stack developer with 6+ years of commercial experience in SaaS and e-commerce: DES Solutions, Chegg.net, Topforsport, iÚčto, NEXGEN IT — and five years of leadership in the Czech Armed Forces.',

    'eyebrow' => 'Experience',
    'title' => 'From leading a group in the field to owning code in production',
    'lead' => 'PHP Full-Stack Developer with 6+ years of commercial experience in SaaS and e-commerce platforms — in remote, international teams and in a German-speaking business context.',
    'chips' => ['SaaS', 'E-commerce', 'InsurTech', 'Accounting', 'Remote · AT · DE · CZ'],

    'story' => [
        'eyebrow' => 'My story',
        'title' => 'How I got here',
        'caption' => '[Caption — e.g. “My workplace in Klagenfurt.”]',
        'paragraphs' => [
            'I started programming out of pure curiosity — I simply wanted to know how things work under the hood. At secondary school and university I wrote code in C# and Java and programmed PLCs, but it always stayed within my studies, never in real practice.',
            'Then came five years in the army. As the end of my service approached, I thought about going back to programming — and this time I did it properly. Somewhere along the way it stopped being an experiment. The magic of programming got hold of me: taking a vague idea and turning it into something that actually runs — and then making it clean.',
            'The beginning came with plenty of uncertainty. What changed is how I look at it: every project moves me somewhere new. A legacy codebase, an unfamiliar framework, a system I have never integrated with before — each one is a chance to learn something I couldn’t do yesterday.',
        ],
        'quote' => 'Every project is an opportunity to learn something new.',
    ],

    'timeline' => [
        'title' => 'Career',
        'items' => [
            [
                'period' => '12/2021 — present',
                'context' => 'Part-time · remote · Germany',
                'role' => 'Full-Stack Developer',
                'company' => 'DES Solutions GbR',
                'text' => 'Development and maintenance of a custom e-commerce platform built in PHP without a framework, with Twig templates.',
                'points' => ['Marketplace integration with Limango', 'Product favourites system', 'Back-office image management — rotation, resizing, optimisation — including the UI/UX design'],
                'stack' => 'PHP · Twig · Laravel · Filament · JavaScript · REST API · Composer · Claude CLI',
            ],
            [
                'period' => '03/2026 — 06/2026',
                'context' => 'Own project · remote',
                'role' => 'Full-Stack Developer',
                'company' => 'Household Management App',
                'text' => 'A multi-user SaaS application for household lists — shopping, packing and to-dos — built across the full lifecycle, from architecture to deployment.',
                'points' => ['Lists shared across household members', 'Product catalogue with barcode scanning', 'Real-time synchronisation between users'],
                'stack' => 'Laravel · PHPStan · Vue.js · PostgreSQL · REST API · SASS · Docker · Claude CLI',
            ],
            [
                'period' => '06/2024 — 12/2025',
                'context' => 'Full-time · remote · Austria',
                'role' => 'Backend Developer',
                'company' => 'Chegg.net',
                'text' => 'Maintenance and development of Austria’s leading SaaS platform for insurance brokers.',
                'points' => ['Redesign of the PDF print system', 'SOAP integration with Kärntner Landesversicherung', 'New statistics tool with filtering and charts', 'API feedback system for tracking policy submissions', 'Introduced OOP principles across the legacy codebase'],
                'stack' => 'PHP · MySQL (MariaDB) · SOAP · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '11/2022 — 05/2024',
                'context' => 'Full-time · remote',
                'role' => 'Backend Developer',
                'company' => 'Topforsport / 11teamsports',
                'text' => 'Development and maintenance of a proprietary e-commerce platform, focused on back-office functionality.',
                'points' => ['Refactored and scaled order processing: from cron jobs to RabbitMQ message queues, with a dedicated queue per domain (warehouse, invoicing and more)'],
                'stack' => 'PHP (Nette, Symfony) · MySQL (MariaDB) · RabbitMQ · Docker · GitLab CI/CD · REST API',
            ],
            [
                'period' => '12/2020 — 09/2022',
                'context' => 'Full-time, later part-time · remote · Czech Republic',
                'role' => 'PHP Developer',
                'company' => 'Direct Accounting (iÚčto)',
                'text' => 'Online accounting SaaS — bug fixing, optimisation, new features and REST API management.',
                'points' => ['Built a complete notification system from scratch: backend, frontend, admin management and a scalable base for future system notifications'],
                'stack' => 'PHP (Zend, Symfony) · PHPStan · MySQL · Docker · CI/CD · REST API',
            ],
            [
                'period' => '05/2020 — 02/2021',
                'context' => 'Full-time · hybrid · Czech Republic',
                'role' => 'Web Developer',
                'company' => 'NEXGEN IT',
                'text' => 'Websites and CMS-based applications for several clients at once — mainly integrating HTML templates into a proprietary CRM backend, with Symfony and a custom MVC framework.',
                'points' => [],
                'stack' => 'PHP (Symfony) · HTML · CSS · JavaScript (jQuery) · Git',
            ],
            [
                'period' => '08/2014 — 12/2019',
                'context' => 'Army of the Czech Republic',
                'role' => 'Leadership',
                'company' => 'Czech Armed Forces',
                'text' => 'Led a specialised group in an international environment, including a deployment in Norway.',
                'points' => ['Activity planning and evaluation; evaluating team members', 'Project organisation with documentation and reporting, written in English', 'Preparing proposals for superiors'],
                'note' => 'What carried over: planning under pressure, ownership of outcomes, and clear written communication.',
            ],
            [
                'period' => '2009 — 2014',
                'context' => 'Education · Brno, Czech Republic',
                'role' => 'Ing. (Master’s degree)',
                'company' => 'University of Defence',
                'text' => 'Automated Control Systems & Software Engineering — software engineering, control systems and applied mathematics. Thesis on automation and data processing.',
                'points' => [],
            ],
        ],
    ],

    'beyond' => [
        'eyebrow' => 'Beyond the code',
        'title' => 'A person, not just a profile',
        'text' => '[Two sentences about what you do when you close the laptop — and what it says about how you work.]',
        'hobbies' => [
            ['title' => '[Hobby 1]', 'text' => '[One line about it]'],
            ['title' => '[Hobby 2]', 'text' => '[One line about it]'],
            ['title' => '[Hobby 3]', 'text' => '[One line about it]'],
        ],
    ],

    'languages' => [
        'title' => 'Languages',
        'items' => [
            'Czech' => 'native',
            'English' => 'B2 · FCE certified',
            'German' => 'B1 · certified',
        ],
    ],

    'certificates' => [
        'title' => 'Certificates & courses',
        'items' => ['FCE (Cambridge B2)', 'Design Patterns', 'Relational Databases & SQL', 'Modern JavaScript (ES2015+)', 'Vue.js', 'React', 'Angular', 'Docker', 'Secure Coding course (OWASP-based)'],
    ],

    'learning' => [
        'title' => 'Always learning',
        'text' => 'Since 2019, continuous self-study alongside commercial work — PHP frameworks, JavaScript, Docker, testing with PHPUnit and DevOps. Curious about PHP internals: SAPI, PHP-FPM, OPcache and the Zend VM.',
    ],

    'cv' => [
        'title' => 'Curriculum vitae',
        'text' => 'The full CV as a two-page PDF.',
        'missing' => 'The CV will be available here soon.',
    ],
];
