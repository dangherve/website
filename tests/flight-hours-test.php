<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/flight_hours.php';
$empty = dang_flight_hours_load(__DIR__ . '/../data/flight-hours.json');
if (count($empty['groups']) !== 3 || count($empty['groups']['airplane']['aircraft']) !== 5) {
    throw new RuntimeException('Expected 3 groups and 5 airplane categories.');
}
if ($empty['groups']['uav']['metrics']['night'] !== null) {
    throw new RuntimeException('Missing source hours must remain null.');
}
if (dang_flight_ods_column('AS') !== 45 || dang_flight_ods_cell_position('AT19') !== [19, 46]) {
    throw new RuntimeException('ODS address conversion failed.');
}
if (dang_flight_hours_number('bad') !== null || dang_flight_hours_number(-2) !== null
    || dang_flight_hours_display(2.5) !== '2.5') {
    throw new RuntimeException('Hour normalization failed.');
}
$config = [
    'ods_file' => '/nonexistent/source.ods',
    'cache_file' => '/nonexistent/cache.json',
    'fallback_json' => __DIR__ . '/../data/flight-hours.json',
];
$live = dang_flight_hours_live($config);
if ($live['groups']['airplane']['metrics']['total'] !== null) {
    throw new RuntimeException('Missing ODS should have safe fallback.');
}
echo "Flight hours parser and fallback tests passed.\n";
