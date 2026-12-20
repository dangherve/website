<?php
declare(strict_types=1);

require_once __DIR__ . '/flight_ods.php';

/** Normalize published/ODS values for the two existing visual designs. */
function dang_flight_hours_normalize(array $decoded): array
{
    $known = [
        'airplane' => ['Cessna SEP', 'Mudry Cap 10', 'Piper PA28', 'Tobago 10', 'Robin DR400'],
        'helicopter' => ['RH22', 'RH44'],
        'uav' => ['F450', 'Exo225', 'SPARK', 'AIR2', 'MINI4'],
    ];
    $result = [
        'updated_at' => is_string($decoded['updated_at'] ?? null)
            ? substr($decoded['updated_at'], 0, 10) : null,
        'groups' => [],
    ];
    foreach ($known as $id => $models) {
        $group = is_array($decoded['groups'][$id] ?? null) ? $decoded['groups'][$id] : [];
        $metrics = [];
        foreach (['total', 'pic', 'night', 'cross_country'] as $metric) {
            $metrics[$metric] = dang_flight_hours_number($group[$metric] ?? null);
        }
        $aircraft = [];
        $values = is_array($group['aircraft'] ?? null) ? $group['aircraft'] : [];
        foreach ($models as $name) {
            $aircraft[$name] = dang_flight_hours_number($values[$name] ?? null);
        }
        $result['groups'][$id] = ['metrics' => $metrics, 'aircraft' => $aircraft];
    }
    return $result;
}

function dang_flight_hours_load(string $path): array
{
    $raw = $path !== '' && is_file($path) ? @file_get_contents($path) : false;
    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    return dang_flight_hours_normalize(is_array($decoded) ? $decoded : []);
}

function dang_flight_hours_cache_read(string $file): array
{
    $raw = $file !== '' && is_file($file) ? @file_get_contents($file) : false;
    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($decoded) ? $decoded : [];
}

function dang_flight_hours_cache_write(string $file, array $cache): void
{
    $directory = dirname($file);
    if (!is_dir($directory) || !is_writable($directory)) {
        return;
    }
    $temporary = @tempnam($directory, '.flight-hours-');
    if ($temporary === false) {
        return;
    }
    $json = json_encode($cache, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false || @file_put_contents($temporary, $json, LOCK_EX) === false) {
        @unlink($temporary);
        return;
    }
    @chmod($temporary, 0600);
    if (!@rename($temporary, $file)) {
        @unlink($temporary);
    }
}

/** Read an ODS when it changes; keep serving the last valid summary otherwise. */
function dang_flight_hours_live(array $config): array
{
    $fallback = dang_flight_hours_load((string) ($config['fallback_json'] ?? ''));
    $odsPath = (string) ($config['ods_file'] ?? '');
    $cachePath = (string) ($config['cache_file'] ?? '');
    $units = (string) ($config['numeric_units'] ?? 'hours');
    $cache = dang_flight_hours_cache_read($cachePath);
    $saved = is_array($cache['data'] ?? null)
        ? dang_flight_hours_normalize($cache['data']) : $fallback;

    if ($odsPath === '') {
        return $saved;
    }
    clearstatcache(true, $odsPath);
    $stat = @stat($odsPath);
    if ($stat === false || !is_file($odsPath) || !is_readable($odsPath)) {
        return $saved;
    }
    $identity = hash('sha256', $odsPath . "\0" . $units);
    $signature = [
        'identity' => $identity,
        'mtime' => (int) $stat['mtime'],
        'size' => (int) $stat['size'],
    ];
    $matches = static function (array $cache) use ($signature): bool {
        foreach ($signature as $key => $value) {
            if (($cache[$key] ?? null) !== $value) {
                return false;
            }
        }
        return true;
    };
    if ($matches($cache) && is_array($cache['data'] ?? null)) {
        return $saved;
    }
    if ($matches($cache)
        && (time() - (int) ($cache['failed_at'] ?? 0))
            < max(10, (int) ($config['retry_after_failure_seconds'] ?? 120))) {
        return $saved;
    }

    // Nonblocking lock: concurrent requests use the previous good value.
    $lock = $cachePath !== '' ? @fopen($cachePath . '.lock', 'c') : false;
    if ($lock !== false && !@flock($lock, LOCK_EX | LOCK_NB)) {
        fclose($lock);
        return $saved;
    }
    try {
        // Another process may have just refreshed the cache.
        $latest = dang_flight_hours_cache_read($cachePath);
        if ($matches($latest) && is_array($latest['data'] ?? null)) {
            return dang_flight_hours_normalize($latest['data']);
        }
        if ($matches($latest)
            && (time() - (int) ($latest['failed_at'] ?? 0))
                < max(10, (int) ($config['retry_after_failure_seconds'] ?? 120))) {
            return is_array($latest['data'] ?? null)
                ? dang_flight_hours_normalize($latest['data']) : $saved;
        }

        try {
            if ((int) $stat['size'] > (int) ($config['max_ods_bytes'] ?? 31457280)) {
                throw new RuntimeException('ODS exceeds configured size limit.');
            }
            $data = dang_flight_ods_extract(
                $odsPath,
                $units,
                (int) ($config['read_timeout_seconds'] ?? 10)
            );
            dang_flight_hours_cache_write($cachePath, $signature + ['data' => $data]);
            return dang_flight_hours_normalize($data);
        } catch (Throwable $error) {
            // A broken ODS must never take the public portfolio offline.
            error_log('Flight ODS refresh failed: ' . $error->getMessage());
            dang_flight_hours_cache_write($cachePath,
                $signature + ['failed_at' => time(), 'data' => $cache['data'] ?? null]);
            return $saved;
        }
    } finally {
        if ($lock !== false) {
            @flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}

function dang_flight_hours_number(mixed $value): ?float
{
    if (!is_int($value) && !is_float($value) && !is_string($value)) {
        return null;
    }
    if (!is_numeric($value)) {
        return null;
    }
    $number = (float) $value;
    return is_finite($number) && $number >= 0 ? $number : null;
}

function dang_flight_hours_display(?float $value): string
{
    return $value === null ? '—' : number_format($value, 1, '.', ' ');
}

function dang_flight_hours_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
