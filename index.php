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
 * Main plugin page
 *
 * @package     local_usercountrymap
 * @copyright   2025 andr3yqq <andrejsejanov@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/local/usercountrymap/lib.php');
global $DB;

$context = context_system::instance();
$PAGE->requires->css(new moodle_url('/local/usercountrymap/vendor/leaflet/leaflet.css'));
$PAGE->requires->js(new moodle_url('/local/usercountrymap/vendor/leaflet/leaflet.js'), true);
$PAGE->requires->js_call_amd('local_usercountrymap/map', 'init', [
        'usermap',
        (new moodle_url('/local/usercountrymap/countries.php'))->out(false),
        (new moodle_url('/local/usercountrymap/geo/countries.geo.json'))->out(false)
]);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/usercountrymap/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('pluginname', 'local_usercountrymap'));
$PAGE->set_heading(get_string('pluginname', 'local_usercountrymap'));

require_login();

$allowviewmap = has_capability('local/usercountrymap:viewmap', $context);

$users = $DB->get_records_sql("SELECT country, COUNT(*) as count FROM {user} WHERE deleted = 0 AND country <> '' GROUP BY country");

$countrycounts = [];
foreach ($users as $record) {
    $countrycounts[$record->country] = (int)$record->count;
}

$js_countrycounts = json_encode($countrycounts);


$renderer = $PAGE->get_renderer('local_usercountrymap');

echo $OUTPUT->header();

echo $renderer->render_map();


echo $OUTPUT->footer();