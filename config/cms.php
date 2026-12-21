<?php

return [
    'supported_locales' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
            'flag' => 'EN',
        ],
        'ar' => [
            'name' => 'Arabic',
            'native' => 'العربية',
            'dir' => 'rtl',
            'flag' => 'AR',
        ],
    ],

    'default_colors' => [
        'primary' => '#062B4B',
        'secondary' => '#C88A36',
        'background' => '#FFFFFF',
    ],

    'branding' => [
        'logo_compact' => 'images/branding/msa-logo.png',
        'logo_wide' => 'images/branding/msa-logo-wide.png',
    ],

    'public_templates' => [
        'engineering_architectural' => [
            'name_en' => 'Engineering Architectural (Precision Blueprint)',
            'name_ar' => 'القالب الهندسي المعماري',
        ],
        'academic_flagship' => [
            'name_en' => 'Academic Flagship (Classic Institutional)',
            'name_ar' => 'القالب الأكاديمي الكلاسيكي',
        ],
        'stem_innovation' => [
            'name_en' => 'STEM & Innovation (Modern Tech)',
            'name_ar' => 'قالب العلوم والابتكار الحديث',
        ],
    ],

    'media' => [
        'disk' => 'public',
        'max_upload_kb' => 15360,
        'allowed_mimes' => [
            'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            'document' => [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'text/plain',
                'text/csv',
            ],
            'video' => ['video/mp4', 'video/webm', 'video/ogg'],
        ],
        'allowed_extensions' => [
            'jpg', 'jpeg', 'png', 'gif', 'webp',
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv',
            'mp4', 'webm', 'ogg',
        ],
        'blocked_extensions' => [
            'php', 'phtml', 'phar', 'exe', 'bat', 'cmd', 'sh', 'js', 'mjs', 'cjs',
            'html', 'htm', 'svg', 'xml', 'htaccess', 'ini', 'cgi', 'pl', 'py', 'rb', 'jsp', 'asp', 'aspx', 'dll', 'msi',
        ],
        'thumbnail' => [
            'width' => 480,
            'height' => 320,
            'quality' => 82,
        ],
    ],

    'page_sections' => [
        'hero',
        'rich_text',
        'image',
        'gallery',
        'statistics',
        'cards',
        'cta',
        'accordion',
        'video',
        'programs',
        'staff',
        'news',
        'events',
        'partners',
    ],

    'menu_locations' => [
        'primary_desktop',
        'fullscreen_multilevel',
        'header_utility',
        'footer_primary',
        'footer_secondary',
        'sidebar',
    ],

    'editorial_statuses' => [
        'draft',
        'pending_review',
        'approved',
        'published',
        'archived',
    ],

    'event_statuses' => [
        'draft',
        'pending_review',
        'approved',
        'published',
        'ongoing',
        'completed',
        'cancelled',
        'archived',
    ],

    'analytics_providers' => [
        'ga4' => ['label' => 'Google Analytics 4', 'fields' => ['measurement_id', 'property_id', 'service_account_json']],
        'gsc' => ['label' => 'Google Search Console', 'fields' => ['verification_meta', 'site_url', 'service_account_json']],
        'gtm' => ['label' => 'Google Tag Manager', 'fields' => ['container_id']],
        'meta_pixel' => ['label' => 'Meta Pixel', 'fields' => ['pixel_id', 'conversion_api_token']],
        'tiktok_pixel' => ['label' => 'TikTok Pixel', 'fields' => ['pixel_id', 'access_token']],
        'clarity' => ['label' => 'Microsoft Clarity', 'fields' => ['project_id']],
    ],

    'settings_tabs' => [
        'general',
        'appearance',
        'localization',
        'seo',
        'analytics',
        'integrations',
        'email',
        'media',
        'security',
        'maintenance',
        'advanced',
    ],

    'audit_redacted_keys' => [
        'password',
        'password_confirmation',
        'current_password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'smtp_password',
        'mail_password',
        'api_key',
        'api_secret',
        'access_token',
        'refresh_token',
        'service_account_json',
        'conversion_api_token',
        'secret',
        'token',
    ],
];
