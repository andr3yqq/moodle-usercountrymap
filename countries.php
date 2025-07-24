<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Page which counts users and provides it as json
 *
 * @package     local_usercountrymap
 * @copyright   2025 andr3yqq <andrejsejanov@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_login();
require_capability('moodle/site:config', context_system::instance());

header('Content-Type: application/json');

global $DB;

$users = $DB->get_records_sql("SELECT country, COUNT(*) as count FROM {user} WHERE deleted = 0 AND country <> '' GROUP BY country");

$countrycounts = [];
$alpha2toalpha3 = [
        'US' => 'USA',
        'LT' => 'LTU',
        'DE' => 'DEU',
        'FR' => 'FRA',
        'PL' => 'POL',
        'IT' => 'ITA',
];

foreach ($users as $record) {
    $alpha2 = strtoupper($record->country);
    if (array_key_exists($alpha2, $alpha2toalpha3)) {
        $alpha3 = $alpha2toalpha3[$alpha2];
        $countrycounts[$alpha3] = (int)$record->count;
    }
}

echo json_encode($countrycounts);
