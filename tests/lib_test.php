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

namespace local_usercountrymap;

defined('MOODLE_INTERNAL') || die();

global $CFG;

require_once($CFG->dirroot . '/local/usercountrymap/lib.php');

/**
 * User country map lib tests
 *
 * @package     local_usercountrymap
 * @copyright   2025 andr3yqq <andrejsejanov@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class lib_test extends \advanced_testcase {

    /**
     * Testing the translation of greeting messages.
     *
     * @covers ::local_usercountrymap_get_country_counts()
     *
     */
    public function test_local_usercountrymap_get_country_counts(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $generator->create_user(['country' => 'LT']);
        $generator->create_user(['country' => 'LT']);
        $generator->create_user(['country' => 'EE']);

        $counts = local_usercountrymap_get_country_counts();

        $this->assertArrayHasKey('LTU', $counts);
        $this->assertArrayHasKey('EST', $counts);
        $this->assertEquals(2, $counts['LTU']);
        $this->assertEquals(1, $counts['EST']);
    }
}
