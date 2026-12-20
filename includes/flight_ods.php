<?php
declare(strict_types=1);

/**
 * Read only the summary cells used by the original readFlightHour.php.
 *
 * Uses the ODS file's stored (cached) formula results. No Composer required.
 * It does NOT recalculate formulas; save the workbook with LibreOffice after
 * editing so the cached results in content.xml are current.
 */
function dang_flight_ods_map(): array
{
    return [
        0 => [
            'id' => 'airplane',
            'metrics' => ['total' => 'AS10', 'pic' => 'AT9', 'night' => 'AD14', 'cross_country' => 'AK14'],
            'aircraft' => ['Cessna SEP' => 'AT19', 'Mudry Cap 10' => 'AT27', 'Piper PA28' => 'AT34',
                'Tobago 10' => 'AT41', 'Robin DR400' => 'AT47'],
        ],
        3 => [
            'id' => 'helicopter',
            'metrics' => ['total' => 'AL5', 'pic' => 'AM4', 'night' => 'AO2', 'cross_country' => 'AO4'],
            'aircraft' => ['RH22' => 'X13', 'RH44' => 'AC13'],
        ],
        4 => [
            'id' => 'uav',
            'metrics' => ['total' => 'Z4', 'pic' => 'Z3'],
            'aircraft' => ['F450' => 'Q13', 'Exo225' => 'Q19', 'SPARK' => 'Q25',
                'AIR2' => 'Q31', 'MINI4' => 'Q37'],
        ],
    ];
}

function dang_flight_ods_column(string $letters): int
{
    $column = 0;
    foreach (str_split(strtoupper($letters)) as $letter) {
        if ($letter < 'A' || $letter > 'Z') {
            throw new RuntimeException('Invalid ODS cell column.');
        }
        $column = $column * 26 + (ord($letter) - ord('A') + 1);
    }
    return $column;
}

function dang_flight_ods_cell_position(string $reference): array
{
    if (!preg_match('/^([A-Z]+)([1-9][0-9]*)$/', $reference, $match)) {
        throw new RuntimeException('Invalid ODS cell address.');
    }
    return [(int) $match[2], dang_flight_ods_column($match[1])];
}

/** Read a cached ODS number or ISO 8601 duration, returning hours. */
function dang_flight_ods_cell_hours(XMLReader $reader, string $units): ?float
{
    $office = 'urn:oasis:names:tc:opendocument:xmlns:office:1.0';
    $type = (string) ($reader->getAttributeNs('value-type', $office) ?? '');
    if ($type === 'time') {
        $duration = $reader->getAttributeNs('time-value', $office);
        if (is_string($duration) && $duration !== '') {
            try {
                $value = new DateInterval($duration);
            } catch (Exception $exception) {
                throw new RuntimeException('Invalid ODS duration.', 0, $exception);
            }
            if ($value->invert || $value->y || $value->m) {
                throw new RuntimeException('Unsupported ODS duration.');
            }
            return round(($value->d * 24) + $value->h + ($value->i / 60)
                + ($value->s / 3600) + ($value->f / 3600), 2);
        }
    }

    $raw = $reader->getAttributeNs('value', $office);
    if ($raw === null || $raw === '') {
        if ($reader->getAttributeNs(
            'formula',
            'urn:oasis:names:tc:opendocument:xmlns:table:1.0'
        ) !== null) {
            throw new RuntimeException('An ODS formula has no saved calculated value. Open and save the spreadsheet in LibreOffice.');
        }
        return null;
    }
    if (!is_numeric($raw)) {
        throw new RuntimeException('Non-numeric saved ODS value.');
    }
    $value = (float) $raw * ($units === 'days' ? 24 : 1);
    if (!is_finite($value) || $value < 0) {
        throw new RuntimeException('Invalid saved flight hours.');
    }
    return round($value, 2);
}

/**
 * Stream content.xml directly from the ODS ZIP (no whole-workbook load).
 * Handles compressed/repeated ODS rows and columns correctly.
 */
function dang_flight_ods_extract(string $file, string $units = 'hours', int $maxSeconds = 10): array
{
    if (!class_exists(XMLReader::class) || !class_exists(ZipArchive::class)) {
        throw new RuntimeException('PHP extensions xmlreader and zip are required (php-xml php-zip).');
    }
    if (!in_array($units, ['hours', 'days'], true)) {
        throw new RuntimeException('ODS numeric units must be hours or days.');
    }
    $file = realpath($file) ?: '';
    if ($file === '' || !is_file($file) || !is_readable($file)) {
        throw new RuntimeException('ODS logbook not found or unreadable by PHP.');
    }
    $zip = new ZipArchive();
    if ($zip->open($file) !== true) {
        throw new RuntimeException('Could not open ODS ZIP.');
    }
    try {
        if ($zip->locateName('content.xml') === false) {
            throw new RuntimeException('ODS content.xml missing.');
        }
    } finally {
        $zip->close();
    }

    $map = dang_flight_ods_map();
    $target = [];
    $groups = [];
    foreach ($map as $sheet => $def) {
        $id = $def['id'];
        $groups[$id] = ['aircraft' => []];
        foreach (['metrics', 'aircraft'] as $kind) {
            foreach ($def[$kind] as $key => $reference) {
                [$row, $col] = dang_flight_ods_cell_position($reference);
                $target[$sheet][$row][$col] = [$id, $kind, $key];
                if ($kind === 'metrics') {
                    $groups[$id][$key] = null;
                } else {
                    $groups[$id]['aircraft'][$key] = null;
                }
            }
        }
    }

    $reader = new XMLReader();
    if (!$reader->open('zip://' . $file . '#content.xml', null, LIBXML_NONET | LIBXML_COMPACT)) {
        throw new RuntimeException('Unable to stream the ODS content.xml.');
    }
    $tableNs = 'urn:oasis:names:tc:opendocument:xmlns:table:1.0';
    $sheetIndex = -1;
    $rowIndex = 0;
    $columnIndex = 0;
    $rowTargets = [];
    $seenSheets = [];
    $matched = 0;
    $started = microtime(true);
    try {
        while ($reader->read()) {
            if (microtime(true) - $started > max(1, $maxSeconds)) {
                throw new RuntimeException('ODS reading exceeded the time limit. Try reducing logbook size.');
            }
            if ($reader->namespaceURI !== $tableNs) {
                continue;
            }
            if ($reader->nodeType === XMLReader::ELEMENT) {
                switch ($reader->localName) {
                    case 'table':
                        $sheetIndex++;
                        $seenSheets[$sheetIndex] = true;
                        $rowIndex = 0;
                        break;
                    case 'table-row':
                        $repeat = max(1, (int) ($reader->getAttributeNs('number-rows-repeated', $tableNs) ?? 1));
                        $start = $rowIndex + 1;
                        $rowIndex += $repeat;
                        $columnIndex = 0;
                        $rowTargets = [];
                        if (isset($target[$sheetIndex])) {
                            foreach ($target[$sheetIndex] as $row => $columns) {
                                if ($row >= $start && $row <= $rowIndex) {
                                    foreach ($columns as $col => $info) {
                                        $rowTargets[$col] = $info;
                                    }
                                }
                            }
                        }
                        break;
                    case 'table-cell':
                    case 'covered-table-cell':
                        $repeat = max(1, (int) ($reader->getAttributeNs('number-columns-repeated', $tableNs) ?? 1));
                        $end = $columnIndex + $repeat;
                        if ($rowTargets) {
                            foreach ($rowTargets as $col => $info) {
                                if ($col > $columnIndex && $col <= $end) {
                                    [$id, $kind, $key] = $info;
                                    $value = $reader->localName === 'covered-table-cell'
                                        ? null : dang_flight_ods_cell_hours($reader, $units);
                                    if ($kind === 'metrics') {
                                        $groups[$id][$key] = $value;
                                    } else {
                                        $groups[$id]['aircraft'][$key] = $value;
                                    }
                                    $matched++;
                                }
                            }
                        }
                        $columnIndex = $end;
                        break;
                }
            } elseif ($reader->nodeType === XMLReader::END_ELEMENT && $reader->localName === 'table-row') {
                $rowTargets = [];
            }
        }
    } finally {
        $reader->close();
    }
    foreach (array_keys($map) as $sheet) {
        if (!isset($seenSheets[$sheet])) {
            throw new RuntimeException("ODS worksheet index {$sheet} is missing.");
        }
    }
    if ($matched < 3) {
        throw new RuntimeException('No expected flight-hour cells were located. Check the ODS sheet layout.');
    }
    return [
        'updated_at' => gmdate('Y-m-d', (int) (filemtime($file) ?: time())),
        'units' => 'hours',
        'groups' => $groups,
    ];
}
