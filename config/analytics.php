<?php
/**
 * Set storage to "mariadb" after importing database/schema.sql and configuring
 * DANG_DB_* environment variables. JSONL needs no database at all.
 */
return [
    'enabled' => true,
    'storage' => getenv('DANG_ANALYTICS_STORAGE') ?: 'jsonl', // 'jsonl' or 'mariadb'
    'log_file' => __DIR__ . '/../logs/visits.jsonl',
    'geo_cache_file' => __DIR__ . '/../logs/geo-cache.json',
    'hash_secret_file' => __DIR__ . '/../logs/.analytics-secret',
    'session_throttle_seconds' => 1800,
    'geolocation_api' => 'https://ipwho.is/',
    // Only honor proxy-supplied client IP headers when REMOTE_ADDR matches one below.
    'trusted_proxy_ips' => [],
    'dashboard_password' => getenv('DANG_ANALYTICS_PASSWORD') ?: 'change-this-password',
    'dashboard_title' => 'dang.ovh analytics',
    'mariadb' => [
        'host' => getenv('DANG_DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DANG_DB_PORT') ?: '3306'),
        'database' => getenv('DANG_DB_NAME') ?: 'dang_analytics',
        'username' => getenv('DANG_DB_USER') ?: '',
        'password' => getenv('DANG_DB_PASSWORD') ?: '',
    ],
];
