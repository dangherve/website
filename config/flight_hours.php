<?php
/**
 * Live flight-hour reading from an ODS kept OUTSIDE the public web directory.
 * The PHP server user (often www-data) needs read permission on this file.
 * You can edit ods_file here or set DANG_FLIGHT_ODS_FILE in the PHP-FPM environment.
 */
return [
    'ods_file' => (string) (getenv('DANG_FLIGHT_ODS_FILE') ?: '/home/dangherve/Documents/Carnet.ods'),
    // For numeric ODS cells: hours, or days when LibreOffice stores time as fractions of a day.
    'numeric_units' => (string) (getenv('DANG_FLIGHT_ODS_UNITS') ?: 'hours'),
    // Keep the cache private and writable by the web server.
    'cache_file' => __DIR__ . '/../logs/.flight-hours-cache.json',
    // Safe fallback when the ODS is temporarily unavailable.
    'fallback_json' => __DIR__ . '/../data/flight-hours.json',
    'max_ods_bytes' => 30 * 1024 * 1024,
    'read_timeout_seconds' => 10,
    // Avoid retrying an unchanged broken ODS file on every HTTP request.
    'retry_after_failure_seconds' => 120,
];
