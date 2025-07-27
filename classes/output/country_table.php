<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_usercountrymap\output;

use renderable;
use templatable;
use renderer_base;

/**
 * Templatable for table rendering
 *
 * @package     local_usercountrymap
 * @copyright   2025 andr3yqq <andrejsejanov@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class country_table implements renderable, templatable {
    /** @var array */
    private $data;

    /**
     * Constructor
     *
     * @var array $countrycounts
     */
    public function __construct(array $countrycounts) {
        $this->data = [];

        foreach ($countrycounts as $code => $count) {
            $this->data[] = [
                    'code' => $code,
                    'count' => $count,
            ];
        }
    }

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $tablenabled = get_config('local_usercountrymap', 'displaytable');
        return [
                'title' => get_string('countryusertable', 'local_usercountrymap'),
                'countries' => $this->data,
                'enabled' => $tablenabled,
        ];
    }
}
