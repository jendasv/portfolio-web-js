<?php

declare(strict_types=1);

return [
    'meta_title' => 'Stack — tools, and why I pick them',
    'meta_description' => 'PHP 8, Laravel, Symfony, Vue.js, PostgreSQL, RabbitMQ, Docker, PHPStan, application security and AI-assisted development — what I use and what each piece is good at.',

    'eyebrow' => 'Stack',
    'title' => 'Tools, and why I pick them',
    'lead' => 'A stack is a set of trade-offs. Here is what I work with and what each piece is good at.',

    'groups' => [
        [
            'title' => 'Backend',
            'items' => [
                'PHP 8' => 'Strict types, enums, readonly classes — and bringing OOP into legacy codebases that never had it.',
                'Laravel · Filament' => 'My choice for new products: the Household Management SaaS, back-office tooling with Filament.',
                'Symfony · Nette · Zend' => 'Years of production work on e-commerce and accounting platforms.',
                'Framework-less PHP · Twig' => 'Custom platforms and in-house MVC frameworks, maintained and extended.',
                'PHPUnit · Composer' => 'Tests that guard refactoring, and clean dependency management.',
            ],
        ],
        [
            'title' => 'Frontend',
            'items' => [
                'Vue.js' => 'From small interactive islands to full interfaces with real-time updates.',
                'JavaScript · TypeScript' => 'Modern ES2015+ for new code, jQuery where legacy apps still depend on it.',
                'HTML5 · CSS3 · SASS' => 'Semantic markup, maintainable styles, and UI/UX for back-office tools.',
            ],
        ],
        [
            'title' => 'Data',
            'items' => [
                'MySQL · MariaDB' => 'The backbone of most platforms I have worked on — e-commerce, accounting, insurance.',
                'PostgreSQL' => 'My default for new projects, including my own SaaS.',
            ],
        ],
        [
            'title' => 'API & Integrations',
            'items' => [
                'REST API' => 'Designing and maintaining APIs, including feedback flows for tracking submissions.',
                'SOAP' => 'Integration with an insurer’s SOAP services (Kärntner Landesversicherung).',
                'Marketplaces' => 'Connecting an e-shop to the Limango marketplace.',
                'RabbitMQ' => 'Moving order processing from cron jobs to per-domain message queues.',
            ],
        ],
        [
            'title' => 'Quality & DevOps',
            'items' => [
                'PHPStan · Rector' => 'Static analysis and automated, reviewable refactoring — bugs caught before review.',
                'GitLab CI/CD' => 'Pipelines that test, analyse and deploy on every push.',
                'Docker' => 'Reproducible environments from local development to deployment.',
                'Git · PhpStorm · Postman' => 'The everyday toolkit.',
            ],
        ],
        [
            'title' => 'Application Security',
            'items' => [
                'OWASP Top 10' => 'Secure coding by default, backed by a secure coding course based on OWASP.',
                'Auth · OAuth 2.0' => 'Authentication and authorisation done right, including OAuth 2.0 flows.',
                'Secrets management' => 'Keys and credentials kept out of the codebase.',
                'Secure SDLC' => 'Security as part of the development process, not an afterthought.',
            ],
        ],
        [
            'title' => 'AI',
            'subtitle' => 'Programming & agent usage',
            'items' => [
                'Claude Code' => 'Agentic coding in the terminal, part of my daily workflow — exploring unfamiliar codebases, refactoring, writing tests.',
                'Claude CLI' => 'Scripted, repeatable tasks in the shell and in automation.',
                'Agent workflows' => 'Multi-step tasks handed to an agent with clear scope and context. [EXAMPLE FROM YOUR WORK]',
                'AI features in apps' => 'Designing LLM-backed features with caching and cost in mind. [EXAMPLE / REMOVE]',
            ],
            'note' => 'AI speeds up the work; it doesn’t replace understanding it. Generated code goes through the same gate as mine — PHPStan, tests, CI and a review before merge.',
        ],
    ],

    'cta' => [
        'title' => 'See the stack in real projects.',
        'button' => 'View projects',
    ],
];
