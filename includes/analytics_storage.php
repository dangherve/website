<?php
declare(strict_types=1);

/** Optional MariaDB storage; JSONL remains the zero-dependency default. */
function dangovh_analytics_db(array $config): ?PDO
{
    if (($config['storage'] ?? 'jsonl') !== 'mariadb') {
        return null;
    }
    $db = (array) ($config['mariadb'] ?? []);
    $host = (string) ($db['host'] ?? '127.0.0.1');
    $port = (int) ($db['port'] ?? 3306);
    $database = (string) ($db['database'] ?? 'dang_analytics');
    $username = (string) ($db['username'] ?? '');
    $password = (string) ($db['password'] ?? '');

    try {
        return new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 3,
            ]
        );
    } catch (PDOException $exception) {
        error_log('dang.ovh analytics database connection failed: ' . $exception->getMessage());
        return null;
    }
}

function dangovh_store_visit(array $record, array $config): void
{
    if (($config['storage'] ?? 'jsonl') === 'mariadb') {
        $pdo = dangovh_analytics_db($config);
        if ($pdo === null) {
            return; // Avoid silent unrequested duplication in JSONL.
        }
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO site_visits
                (visited_at, path, lang, visitor_hash, city, region, country, country_code, referer, user_agent)
                VALUES (:visited_at, :path, :lang, :visitor_hash, :city, :region, :country, :country_code, :referer, :user_agent)'
            );
            $stmt->execute([
                'visited_at' => gmdate('Y-m-d H:i:s'),
                'path' => (string) ($record['path'] ?? '/'),
                'lang' => (string) ($record['lang'] ?? 'en'),
                'visitor_hash' => (string) ($record['visitor_hash'] ?? ''),
                'city' => (string) ($record['city'] ?? ''),
                'region' => (string) ($record['region'] ?? ''),
                'country' => (string) ($record['country'] ?? ''),
                'country_code' => (string) ($record['country_code'] ?? ''),
                'referer' => (string) ($record['referer'] ?? ''),
                'user_agent' => (string) ($record['user_agent'] ?? ''),
            ]);
        } catch (PDOException $exception) {
            error_log('dang.ovh analytics write failed: ' . $exception->getMessage());
        }
        return;
    }

    $file = (string) ($config['log_file'] ?? '');
    if ($file !== '') {
        $line = json_encode($record, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($line !== false) {
            @file_put_contents($file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }
}

/** Keep a stable installation-specific secret without shipping one in the ZIP. */
function dangovh_visitor_hash(string $ip, array $config): string
{
    $secret = (string) (getenv('DANG_ANALYTICS_HASH_SECRET') ?: '');
    if ($secret === '') {
        $file = (string) ($config['hash_secret_file'] ?? '');
        if ($file !== '') {
            if (!is_file($file)) {
                $generated = bin2hex(random_bytes(32));
                @file_put_contents($file, $generated, LOCK_EX);
                @chmod($file, 0600);
            }
            $secret = (string) @file_get_contents($file);
        }
    }
    if ($secret === '') {
        // A real installation should always have a writable logs directory.
        return '';
    }
    return hash_hmac('sha256', $ip, trim($secret));
}
