<?php

declare(strict_types=1);

return [
    'meta_title' => 'Services — PHP development for your business',
    'meta_description' => 'Web applications and e-commerce, legacy PHP modernisation, integrations and APIs, maintenance and support — from an independent developer in Klagenfurt.',

    'title' => 'Reliable PHP development for your business',
    'lead' => 'I help companies build, modernise and run their web applications — as an independent developer based in Klagenfurt, working remotely with clients across Austria, Germany and the Czech Republic.',
    'cta_primary' => 'Tell me about your project',
    'cta_secondary' => 'How we work',

    'offer' => [
        'eyebrow' => '01 — What I offer',
        'proven_on' => 'Proven on:',
        'case_study' => 'Case study:',
        'items' => [
            'build' => [
                'title' => 'Web applications & e-commerce',
                'text' => 'New products and internal tools, from the first data model to production — built to be maintained, not just shipped.',
                'points' => [
                    'Web applications and SaaS in Laravel or Symfony with Vue.js',
                    'Custom e-shops and back-office tools, including Filament admin panels',
                    'Architecture, database design, Docker and CI/CD from day one',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'Household Management App', 'route' => 'projects.index'],
                    ['label' => 'custom e-commerce platform for DES Solutions', 'route' => 'projects.index'],
                ],
            ],
            'modernise' => [
                'title' => 'Legacy PHP modernisation',
                'text' => 'Your application works, but nobody dares to touch it. I bring it up to date step by step — without a risky big-bang rewrite.',
                'points' => [
                    'Gradual upgrades to current PHP 8 versions with Rector and PHPCompatibility',
                    'OOP structure, PHPUnit tests and PHPStan in codebases that never had them',
                    'Reproducible Docker environments, one per PHP version during the upgrade',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'tropeninstitut.de — PHP 7.2 → 8.5', 'route' => 'projects.index'],
                    ['label' => 'OOP in a legacy insurance platform', 'route' => 'projects.index'],
                ],
            ],
            'integrate' => [
                'title' => 'Integrations & APIs',
                'text' => 'Connecting your system to the services it depends on — and making the data flow reliably when traffic grows.',
                'points' => [
                    'Design and maintenance of REST APIs',
                    'SOAP integrations with insurers and enterprise systems',
                    'Marketplaces and shop tools — e.g. Limango, Billbee',
                    'Asynchronous processing with RabbitMQ message queues',
                ],
                'proof_label' => 'case_study',
                'proof' => [
                    ['label' => 'Order processing on RabbitMQ', 'route' => 'projects.show', 'slug' => 'order-processing-rabbitmq'],
                ],
            ],
            'maintain' => [
                'title' => 'Maintenance & support',
                'text' => 'A developer who knows your system and stays — for fixes, improvements and the updates that keep it secure.',
                'points' => [
                    'Bug fixing and performance improvements',
                    'Security updates and dependency upgrades',
                    'Ongoing feature development within an agreed monthly budget',
                ],
                'proof_label' => 'proven_on',
                'proof' => [
                    ['label' => 'long-term development for DES Solutions since 2021', 'route' => 'experience'],
                ],
            ],
        ],
    ],

    'process' => [
        'eyebrow' => '02 — How we work',
        'title' => 'From first call to running software',
        'step' => 'Step :number',
        'steps' => [
            ['title' => 'Intro call', 'text' => '[Free, 30 minutes.] We talk about your goals, your system and your timeline.'],
            ['title' => 'Analysis & offer', 'text' => 'I review the code or the requirements and send a written offer with scope, estimate and price model.'],
            ['title' => 'Development', 'text' => 'Short iterations with regular demos. Code lives in your repository, checked by CI from the first commit.'],
            ['title' => 'Handover & support', 'text' => 'Documentation and handover — and, if you want, ongoing maintenance afterwards.'],
        ],
    ],

    'direct' => [
        'eyebrow' => 'Who you work with',
        'title' => 'One person, from the first call to the last commit',
        'text' => [
            'When you hire me, you get me — not a team you never meet. I listen to what you need, write the code myself and stay reachable after the launch.',
            'Before I wrote software for a living, I led people in the army. That taught me to take responsibility for the result and to say clearly when something isn’t going to plan.',
        ],
        'link' => 'Read my story',
    ],

    'pricing' => [
        'eyebrow' => '03 — Ways to work together',
        'title' => 'Pick what fits the job',
        'most_common' => 'Most common',
        'models' => [
            ['title' => 'Hourly', 'price' => '€ [RATE]', 'unit' => '/ hour', 'text' => 'For smaller tasks, code reviews, consulting and work where the scope is still open. Billed monthly by tracked time.'],
            ['title' => 'Project', 'price' => 'Fixed price', 'unit' => '', 'text' => 'For a clearly defined scope after the analysis — a new application, an upgrade or an integration. Paid in milestones.', 'highlight' => true],
            ['title' => 'Monthly retainer', 'price' => 'from € [AMOUNT]', 'unit' => '/ month', 'text' => 'A reserved number of hours each month for maintenance and ongoing development. Predictable cost, guaranteed capacity.'],
        ],
        'vat' => 'All prices are final prices. No VAT is charged — small business exemption (Kleinunternehmerregelung) according to § 6 (1) Z 27 UStG.',
    ],

    'references' => [
        'eyebrow' => '04 — References',
        'title' => 'What people I worked with say',
        'companies' => 'Companies I have worked for',
    ],

    'faq' => [
        'eyebrow' => '05 — FAQ',
        'title' => 'Good to know',
    ],

    'cta' => [
        'title' => 'Tell me what you are building.',
        'text' => 'A few lines are enough — I’ll reply with questions or a proposal for next steps.',
        'button' => 'Write me a message',
    ],
];
