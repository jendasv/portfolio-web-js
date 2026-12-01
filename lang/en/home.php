<?php

declare(strict_types=1);

return [
    'meta_title' => 'Ing. Jan Svoboda — PHP Full-Stack Developer in Klagenfurt',
    'meta_description' => 'Freelance PHP full-stack developer in Klagenfurt, Austria: Laravel, Symfony and Vue.js web applications, legacy PHP modernisation, integrations and maintenance.',

    'hero' => [
        'eyebrow' => '// PHP Full-Stack Developer · Klagenfurt, Austria',
        'lead' => 'I build web applications end to end — from database design and APIs to the Vue front end and the CI pipeline that ships it. 6+ years of commercial PHP in SaaS and e-commerce, in remote and international teams — and from December 2026 available as a freelancer for businesses in Austria and beyond.',
        'cta_primary' => 'How I can help',
        'cta_secondary' => 'See my work',
        'caption' => 'Jan · Klagenfurt',
    ],

    'stack' => [
        'eyebrow' => '01 — Stack',
        'title' => 'Tools I use every day',
        'link' => 'How I use them',
        'groups' => [
            ['title' => 'Backend', 'items' => ['PHP 8 · Laravel', 'Symfony · Nette', 'REST API · RabbitMQ']],
            ['title' => 'Frontend', 'items' => ['Vue.js', 'HTML · CSS', 'JavaScript']],
            ['title' => 'Data', 'items' => ['MySQL · MariaDB', 'PostgreSQL', 'REST · SOAP']],
            ['title' => 'Quality & Ops', 'items' => ['Docker', 'GitLab CI/CD', 'PHPStan']],
            ['title' => 'AI', 'items' => ['Claude Code', 'Claude CLI', 'Agent workflows']],
        ],
    ],

    'experience' => [
        'eyebrow' => '02 — Experience',
        'title' => 'From leading a team to shipping code',
        'intro' => 'Discipline, ownership and clear communication carried over from five years of leading people in demanding conditions.',
        'link' => 'Full story',
        'items' => [
            ['period' => '2026', 'title' => 'Own SaaS — Household Management App', 'text' => 'Multi-user Laravel and Vue application with shared lists, barcode scanning and real-time sync.'],
            ['period' => '2020 — 2025', 'title' => 'PHP Developer in SaaS & e-commerce', 'text' => 'Chegg.net (insurance brokers, AT), Topforsport / 11teamsports, iÚčto online accounting, NEXGEN IT — and part-time for DES Solutions (DE) since 2021.'],
            ['period' => '2014 — 2019', 'title' => 'Leadership, Czech Armed Forces', 'text' => 'Led a specialised group in an international environment, including a deployment in Norway.'],
        ],
    ],

    'projects' => [
        'eyebrow' => '03 — Selected projects',
        'title' => 'Recent work',
        'link' => 'All project details',
        'case_study' => 'Read the case study',
    ],

    'services' => [
        'eyebrow' => '04 — Services',
        'title' => 'How I can help your business',
        'link' => 'Services & how we work',
        'items' => [
            'build' => ['title' => 'Web applications & e-commerce', 'text' => 'From MVP to production — Laravel, Symfony and Vue.'],
            'modernise' => ['title' => 'Legacy PHP modernisation', 'text' => 'Upgrades to PHP 8, refactoring and static analysis.'],
            'integrate' => ['title' => 'Integrations & APIs', 'text' => 'REST, SOAP, marketplaces and message queues.'],
            'maintain' => ['title' => 'Maintenance & support', 'text' => 'Ongoing development, fixes and security updates.'],
        ],
    ],

    'contact' => [
        'eyebrow' => '05 — Contact',
        'direct' => 'You’ll be talking to me directly — the person who answers is the person who writes the code.',
        'title' => 'Have a project or a role in mind? Let’s talk.',
        'cta' => 'Write me a message',
    ],
];
