<?php

return [

    'name' => 'Zeyla Tech',
    'tagline' => 'Software development & digital transformation',
    'title' => 'Zeyla Tech | Software Development Company & Digital Consultancy',
    'description' => 'Zeyla Tech designs, builds, and supports digital systems for government, NGOs, and private institutions, from strategy to code to AI automation.',

    'email' => 'zeylatech@gmail.com',
    'phones' => ['0911173788', '0923505175', '0920181846', '0916609427'],
    'address' => 'Kolfe Keranio, Addis Ababa, Ethiopia',

    'services' => [
        // Plan and build
        ['slug' => 'mobile-app-development', 'category' => 'Plan and build', 'name' => 'Mobile App Development', 'summary' => 'Android and iOS apps built for your users.', 'description' => 'Modern Android and iOS apps, from design to store release.', 'outcome' => 'An app your users enjoy and your team can grow.', 'image' => 'mobile-app-development.svg',
            'details' => [
                'overview' => 'We design and build Android and iOS apps around how your users actually work, then take them through testing, store submission and release. After launch we keep improving the app as your needs change.',
                'includes' => [
                    'Product discovery and user-flow design',
                    'Android and iOS development',
                    'Secure sign-in, push notifications and offline use where needed',
                    'Integration with your existing systems and APIs',
                    'Store submission, release and ongoing updates',
                ],
                'best_for' => 'Organizations that want to reach customers, members or field staff on their phones.',
            ],
        ],
        ['slug' => 'website-development', 'category' => 'Plan and build', 'name' => 'Website Development', 'summary' => 'Professional, responsive organizational websites.', 'description' => 'Professional, responsive organizational websites.', 'outcome' => 'A fast site your team can update on its own.', 'image' => 'website-development.svg',
            'details' => [
                'overview' => 'We build fast, responsive websites that present your organization clearly on every screen size, with a simple way for your own team to keep the content up to date.',
                'includes' => [
                    'Page structure, content layout and visual design',
                    'Responsive build for phones, tablets and desktops',
                    'Content management so your team can edit pages',
                    'Contact forms and basic analytics',
                    'Hosting setup, launch and handover training',
                ],
                'best_for' => 'Government offices, NGOs and businesses that need a professional online presence.',
            ],
        ],
        ['slug' => 'management-systems-erp', 'category' => 'Plan and build', 'name' => 'Management Systems & ERP', 'summary' => 'Management systems and full ERP modules.', 'description' => 'Comprehensive management systems and full organizational ERP modules.', 'outcome' => 'One system instead of scattered spreadsheets.', 'image' => 'management-systems-erp.svg',
            'details' => [
                'overview' => 'We replace scattered spreadsheets and paper processes with one connected system. Modules are built around your workflows and can be added step by step as your organization grows.',
                'includes' => [
                    'Needs assessment and workflow mapping',
                    'Modules such as HR, finance, inventory, procurement and reporting, as you need them',
                    'Role-based access and activity records',
                    'Dashboards and reports for decision makers',
                    'Data migration, staff training and ongoing support',
                ],
                'best_for' => 'Organizations that run on spreadsheets, paper or disconnected tools and want one source of truth.',
            ],
        ],

        // Automate and grow
        ['slug' => 'ai-workflow-automation', 'category' => 'Automate and grow', 'name' => 'AI Workflow Automation', 'summary' => 'Automate repetitive processes with AI and low-code tools.', 'description' => 'Automating repetitive processes with AI and low-code tools.', 'outcome' => 'Less manual work and fewer errors.', 'image' => 'ai-workflow-automation.svg',
            'details' => [
                'overview' => 'We find the repetitive, error-prone tasks in your day-to-day work and automate them with AI and low-code tools, so your team can spend its time on work that needs people.',
                'includes' => [
                    'Review of your current processes to find what is worth automating',
                    'Automations for data entry, document handling, approvals and notifications',
                    'AI assistants that sort, summarize and answer routine requests',
                    'Connections between the tools you already use',
                    'Monitoring, adjustments and team training',
                ],
                'best_for' => 'Teams that lose hours to manual, repetitive work and want to cut errors and delays.',
            ],
        ],
        ['slug' => 'seo-services', 'category' => 'Automate and grow', 'name' => 'SEO Services', 'summary' => 'Search optimization for existing websites.', 'description' => 'Search optimization for existing organizational websites.', 'outcome' => 'The right people find you in search.', 'image' => 'seo-services.svg',
            'details' => [
                'overview' => 'We help your existing website show up when the right people search for what you offer. We start with an audit, fix what is holding the site back and keep improving it over time.',
                'includes' => [
                    'Technical audit covering speed, mobile friendliness and site structure',
                    'Keyword and content research',
                    'On-page improvements to titles, descriptions, headings and links',
                    'Search Console and analytics setup',
                    'Regular reporting with clear next steps',
                ],
                'best_for' => 'Organizations that already have a website and want more of the right visitors to find it.',
            ],
        ],

    ],

    'steps' => [
        ['title' => 'Discover',      'description' => 'Stakeholder engagement and needs assessment.', 'icon' => 'search'],
        ['title' => 'Design',        'description' => 'Solution architecture and user experience design.', 'icon' => 'layout'],
        ['title' => 'Build',         'description' => 'Development and system integration.', 'icon' => 'code'],
        ['title' => 'Test & Deploy', 'description' => 'Quality assurance and rollout.', 'icon' => 'upload'],
        ['title' => 'Support',       'description' => 'Ongoing maintenance and support.', 'icon' => 'lifebuoy'],
    ],

    'reasons' => [
        ['title' => 'End-to-end delivery',         'description' => 'Strategy, build, and support in one place.', 'icon' => 'route'],
        ['title' => 'Experience across industries', 'description' => 'Proven delivery for organizations of every size and sector.', 'icon' => 'building'],
        ['title' => 'Built to last',               'description' => 'Secure, maintainable systems your team can own.', 'icon' => 'shield'],
        ['title' => 'Modern, secure technology',   'description' => 'Development practices built around security, scalability, and long-term maintainability.', 'icon' => 'chip'],
    ],
];
