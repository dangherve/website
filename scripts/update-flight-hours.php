<?php
declare(strict_types=1);

/**
 * Optional offline export: PHP ZipArchive/XMLReader, no Composer dependency.
 * The website also reads the ODS dynamically; this command is not required
 * for normal updates when the ODS is accessible to the web server.
 */
if (PHP_SAPI !== 'cli') {
    exit(1);
}
require_once __DIR__ . '/../includes/flight_ods.php';
$args = $argv;
array_shift($args);
$odsFile = '';
$units = 'hours';
foreach ($args as $arg) {
    if (str_starts_with($arg, '--units=')) {
        $units = substr($arg, 8);
    } elseif ($arg === '--help') {
        echo "Usage: php scripts/update-flight-hours.php /path/Carnet.ods [--units=hours|days]\n";
        exit(0);
    } elseif ($odsFile === '' && !str_starts_with($arg, '--')) {
        $odsFile = $arg;
    } else {
        fwrite(STDERR, "Unknown argument: {$arg}\n");
        exit(1);
    }
}
if ($odsFile === '') {
    fwrite(STDERR, "Usage: php scripts/update-flight-hours.php /path/Carnet.ods [--units=hours|days]\n");
    exit(1);
}
try {
    $data = dang_flight_ods_extract($odsFile, $units, 30);
    $destination = __DIR__ . '/../data/flight-hours.json';
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    if (@file_put_contents($destination, $json . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Cannot write ' . $destination);
    }
    echo "Flight-hour summary exported to {$destination}\n";
} catch (Throwable $error) {
    fwrite(STDERR, "Flight-hour export failed: {$error->getMessage()}\n");
    exit(1);
}
