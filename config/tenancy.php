<?php

return [
    'central_domains' => array_values(array_filter(array_map(
        static fn (string $domain): string => strtolower(trim($domain)),
        explode(',', (string) env('CMS_CENTRAL_DOMAINS', 'localhost,127.0.0.1,msa-faculties.test,admin.msa.edu.eg'))
    ))),

    'base_domain' => env('CMS_BASE_DOMAIN', 'msa-faculties.test'),

    'local_dev_prefix' => env('CMS_LOCAL_DEV_PREFIX', 'faculty'),

    'session_key' => 'cms_active_faculty_id',

    'all_faculties_value' => 'all',
];
