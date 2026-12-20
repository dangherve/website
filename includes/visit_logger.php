<?php

declare(strict_types=1);

require_once __DIR__ . '/analytics_storage.php';

if (!function_exists('dangovh_get_client_ip')) {
    function dangovh_get_client_ip(): string
    {
        // Client-supplied forwarding headers are untrusted by default.
        // If behind a reverse proxy, configure trusted_proxy_ips explicitly.
        $remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        if (!filter_var($remote, FILTER_VALIDATE_IP)) {
            return '0.0.0.0';
        }
        $config = $GLOBALS['analyticsConfig'] ?? [];
        $trusted = (array) ($config['trusted_proxy_ips'] ?? []);
        if (!in_array($remote, $trusted, true)) {
            return $remote;
        }
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'] as $header) {
            $value = trim((string) ($_SERVER[$header] ?? ''));
            if ($header === 'HTTP_X_FORWARDED_FOR') {
                $value = trim(explode(',', $value)[0] ?? '');
            }
            if (filter_var($value, FILTER_VALIDATE_IP)) {
                return $value;
            }
        }
        return $remote;
    }
}

if (!function_exists('dangovh_read_json_file')) {
    function dangovh_read_json_file(string $file, array $fallback = []): array
    {
        if (!is_file($file)) {
            return $fallback;
        }

        $raw = file_get_contents($file);
        if ($raw === false || $raw === '') {
            return $fallback;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : $fallback;
    }
}

if (!function_exists('dangovh_fetch_geolocation')) {
    function dangovh_fetch_geolocation(string $ip, array $config): array
    {
        $empty = [
            'country' => '',
            'country_code' => '',
            'region' => '',
            'city' => '',
            'latitude' => null,
            'longitude' => null,
            'isp' => '',
            'source' => '',
        ];

        if ($ip === '0.0.0.0' || $ip === '::1' || $ip === '127.0.0.1') {
            return $empty;
        }

        $cacheFile = $config['geo_cache_file'] ?? '';
        $cache = $cacheFile !== '' ? dangovh_read_json_file($cacheFile, []) : [];
        $cacheKey = dangovh_visitor_hash($ip, $config) ?: hash('sha256', $ip);
        if (isset($cache[$cacheKey]) && is_array($cache[$cacheKey])) {
            return array_merge($empty, $cache[$cacheKey]);
        }

        $url = rtrim((string) ($config['geolocation_api'] ?? 'https://ipwho.is/'), '/') . '/' . rawurlencode($ip);
        $response = false;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
        }

        if ($response === false) {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 4,
                    'header' => "Accept: application/json\r\n",
                ],
            ]);
            $response = @file_get_contents($url, false, $context);
        }

        if ($response === false || $response === '') {
            return $empty;
        }

        $data = json_decode($response, true);
        if (!is_array($data) || (isset($data['success']) && $data['success'] === false)) {
            return $empty;
        }

        $geo = [
            'country' => (string) ($data['country'] ?? ''),
            'country_code' => (string) ($data['country_code'] ?? ''),
            'region' => (string) ($data['region'] ?? $data['region_name'] ?? ''),
            'city' => (string) ($data['city'] ?? ''),
            'latitude' => isset($data['latitude']) ? (float) $data['latitude'] : null,
            'longitude' => isset($data['longitude']) ? (float) $data['longitude'] : null,
            'isp' => (string) ($data['connection']['isp'] ?? $data['isp'] ?? ''),
            'source' => 'ipwho.is',
        ];

        $cache[$cacheKey] = $geo;
        if ($cacheFile !== '') {
            @file_put_contents($cacheFile, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        return $geo;
    }
}

if (!function_exists('dangovh_log_visit')) {
    function dangovh_log_visit(array $config, string $lang): void
    {
        if (($config['enabled'] ?? false) !== true) {
            return;
        }

        $throttle = (int) ($config['session_throttle_seconds'] ?? 1800);
        $path = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $sessionKey = 'dangovh_last_log_' . md5($path . '|' . $lang);
        $now = time();

        if (isset($_SESSION[$sessionKey]) && ($now - (int) $_SESSION[$sessionKey]) < $throttle) {
            return;
        }

        $_SESSION[$sessionKey] = $now;

        $ip = dangovh_get_client_ip();
        $geo = dangovh_fetch_geolocation($ip, $config);
        $record = [
            'timestamp' => gmdate('c'),
            'path' => substr($path, 0, 1024),
            'lang' => $lang,
            'visitor_hash' => dangovh_visitor_hash($ip, $config),
            'city' => $geo['city'] ?? '',
            'region' => $geo['region'] ?? '',
            'country' => $geo['country'] ?? '',
            'country_code' => $geo['country_code'] ?? '',
            'latitude' => $geo['latitude'] ?? null,
            'longitude' => $geo['longitude'] ?? null,
            'isp' => $geo['isp'] ?? '',
            'geo_source' => $geo['source'] ?? '',
            'referer' => (string) ($_SERVER['HTTP_REFERER'] ?? ''),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 600),
        ];

        dangovh_store_visit($record, $config);

        // Optional notifications: a missing config must never take the site offline.
        $notificationConfigFile = __DIR__ . '/../config/visit_notifications.php';
        $notificationHandlerFile = __DIR__ . '/visit_notifications.php';
        if (is_file($notificationConfigFile) && is_readable($notificationConfigFile)
            && is_file($notificationHandlerFile) && is_readable($notificationHandlerFile)) {
            try {
                $notificationsConfig = require $notificationConfigFile;
                if (is_array($notificationsConfig) && !empty($notificationsConfig['enabled'])) {
                    require_once $notificationHandlerFile;
                    dangovh_notify_visit_once($record, $notificationsConfig);
                }
            } catch (Throwable $exception) {
                error_log('Optional visit notifications failed: ' . $exception->getMessage());
            }
        }
    }
}

dangovh_log_visit($analyticsConfig ?? [], $lang ?? 'en');
