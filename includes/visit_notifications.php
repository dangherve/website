<?php

declare(strict_types=1);

/**
 * Send one visit alert per browsing session, regardless of page or language.
 * Never send IP addresses, URL query parameters or device identifiers.
 */
function dangovh_should_notify_visit(array $config, array $server, array $session, int $now): bool
{
    if (empty($config['enabled'])) {
        return false;
    }
    if (!in_array($config['provider'] ?? '', ['telegram', 'discord'], true)) {
        return false;
    }
    if (($config['skip_bots'] ?? true)
        && preg_match('/bot|spider|crawler|slurp|headless|wget|curl|python-requests|uptime|monitor/i',
            (string) ($server['HTTP_USER_AGENT'] ?? ''))) {
        return false;
    }
    if (($config['skip_localhost'] ?? true)
        && in_array((string) ($server['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1'], true)) {
        return false;
    }
    $previous = (int) ($session['dangovh_last_visit_alert'] ?? 0);
    $cooldown = max(60, (int) ($config['cooldown_seconds'] ?? 1800));
    return $previous === 0 || ($now - $previous) >= $cooldown;
}

/** Build a privacy-conscious text message from the existing analytics record. */
function dangovh_visit_notification_message(array $visit): string
{
    $location = array_filter([
        trim((string) ($visit['city'] ?? '')),
        trim((string) ($visit['region'] ?? '')),
        trim((string) ($visit['country'] ?? '')),
    ], static fn(string $part): bool => $part !== '');

    $path = parse_url((string) ($visit['path'] ?? '/'), PHP_URL_PATH);
    $path = is_string($path) && $path !== '' ? $path : '/';
    $path = substr(preg_replace('/[\x00-\x1F\x7F]/u', '', $path) ?: '/', 0, 180);
    $when = substr((string) ($visit['timestamp'] ?? gmdate('c')), 0, 35);
    $lang = strtoupper(substr((string) ($visit['lang'] ?? 'en'), 0, 2));

    return "New visit on dang.ovh\n"
        . "Time: {$when} (UTC)\n"
        . 'Approx. location: ' . ($location ? implode(', ', $location) : 'Unknown') . "\n"
        . "Page: {$path}\n"
        . "Language: {$lang}";
}

/** Send a POST with a short timeout and never expose the token in logs. */
function dangovh_notify_post(string $url, array $data, bool $json): bool
{
    $body = $json
        ? json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE)
        : http_build_query($data, '', '&', PHP_QUERY_RFC3986);
    if (!is_string($body)) {
        return false;
    }

    $headers = ['Content-Type: ' . ($json ? 'application/json' : 'application/x-www-form-urlencoded')];
    if (function_exists('curl_init')) {
        $handle = curl_init($url);
        if ($handle === false) {
            return false;
        }
        curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 3,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $response = curl_exec($handle);
        $httpCode = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);
        return $response !== false && $httpCode >= 200 && $httpCode < 300;
    }

    $context = stream_context_create(['http' => [
        'method' => 'POST',
        'timeout' => 3,
        'ignore_errors' => true,
        'header' => implode("\r\n", $headers) . "\r\n",
        'content' => $body,
    ]]);
    $response = @file_get_contents($url, false, $context);
    $status = $http_response_header[0] ?? '';
    return $response !== false && preg_match('~^HTTP/\S+ 2\d\d\b~', $status) === 1;
}

function dangovh_send_visit_notification(string $message, array $config): bool
{
    if (($config['provider'] ?? '') === 'telegram') {
        $token = (string) ($config['telegram_bot_token'] ?? '');
        $chatId = (string) ($config['telegram_chat_id'] ?? '');
        if (!preg_match('/^[0-9]+:[A-Za-z0-9_-]+$/', $token)
            || !preg_match('/^-?[0-9]+$/', $chatId)) {
            return false;
        }
        return dangovh_notify_post('https://api.telegram.org/bot' . $token . '/sendMessage', [
            'chat_id' => $chatId,
            'text' => $message,
            'disable_web_page_preview' => true,
        ], false);
    }

    if (($config['provider'] ?? '') === 'discord') {
        $url = (string) ($config['discord_webhook_url'] ?? '');
        if (!preg_match('~^https://discord\.com/api/webhooks/[0-9]+/[A-Za-z0-9_-]+$~', $url)) {
            return false;
        }
        return dangovh_notify_post($url, [
            'content' => $message,
            'allowed_mentions' => ['parse' => []],
        ], true);
    }

    return false;
}

function dangovh_notify_visit_once(array $visit, array $config): void
{
    if (!dangovh_should_notify_visit($config, $_SERVER, $_SESSION, time())) {
        return;
    }

    $_SESSION['dangovh_last_visit_alert'] = time();
    $message = dangovh_visit_notification_message($visit);

    // Let the HTML render before making an optional outbound API request.
    register_shutdown_function(static function () use ($message, $config): void {
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }
        dangovh_send_visit_notification($message, $config);
    });
}
