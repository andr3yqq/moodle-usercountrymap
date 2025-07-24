<?php
require_once('../../config.php');
require_login();
require_capability('moodle/site:config', context_system::instance());

header('Content-Type: application/json');

global $DB;

$users = $DB->get_records_sql("SELECT country, COUNT(*) as count FROM {user} WHERE deleted = 0 AND country <> '' GROUP BY country");

$countrycounts = [];
/*foreach ($users as $record) {
    $countrycounts[$record->country] = (int)$record->count;
}*/
$alpha2_to_alpha3 = [
        'US' => 'USA',
        'LT' => 'LTU',
        'DE' => 'DEU',
        'FR' => 'FRA',
        'PL' => 'POL',
        'IT' => 'ITA',
    // Add more as needed or use a full list from ISO
];

foreach ($users as $record) {
    $alpha2 = strtoupper($record->country);
    if (array_key_exists($alpha2, $alpha2_to_alpha3)) {
        $alpha3 = $alpha2_to_alpha3[$alpha2];
        $countrycounts[$alpha3] = (int)$record->count;
    }
}

echo json_encode($countrycounts);
