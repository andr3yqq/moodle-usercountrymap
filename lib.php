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
 * Library functions for user country map
 *
 * @package     local_usercountrymap
 * @copyright   2025 andr3yqq <andrejsejanov@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Insert a link to index.php on the site front page navigation menu.
 *
 * @param navigation_node $frontpage Node representing the front page in the navigation tree.
 */
function local_usercountrymap_extend_navigation_frontpage(navigation_node $frontpage) {
    if (isloggedin()) {
        $frontpage->add(
                get_string('pluginname', 'local_usercountrymap'),
                new moodle_url('/local/usercountrymap/index.php'),
                navigation_node::TYPE_CUSTOM,
        );
    }
}

/**
 * Returns an array mapping ISO 3166-1 alpha-3 country codes to user counts.
 *
 * @return array Country code => user count
 */
function local_usercountrymap_get_country_counts() {

    global $DB;

    $users = $DB->get_records_sql
    ("SELECT country, COUNT(*) as count FROM {user} WHERE deleted = 0 AND country <> '' GROUP BY country");

    $countrycounts = [];

    $alpha2toalpha3 = [
            'US' => 'USA',
            'LT' => 'LTU',
            'DE' => 'DEU',
            'FR' => 'FRA',
            'PL' => 'POL',
            'IT' => 'ITA',
            'DZ' => 'DZA',
            'AO' => 'AGO',
            'BJ' => 'BEN',
            'BW' => 'BWA',
            'BF' => 'BFA',
            'BI' => 'BDI',
            'CM' => 'CMR',
            'CV' => 'CPV',
            'CF' => 'CAF',
            'TD' => 'TCD',
            'KM' => 'COM',
            'CG' => 'COG',
            'CD' => 'COD',
            'CI' => 'CIV',
            'DJ' => 'DJI',
            'EG' => 'EGY',
            'GQ' => 'GNQ',
            'ER' => 'ERI',
            'ET' => 'ETH',
            'GA' => 'GAB',
            'GM' => 'GMB',
            'GH' => 'GHA',
            'GN' => 'GIN',
            'GW' => 'GNB',
            'KE' => 'KEN',
            'LS' => 'LSO',
            'LR' => 'LBR',
            'LY' => 'LBY',
            'MG' => 'MDG',
            'MW' => 'MWI',
            'ML' => 'MLI',
            'MR' => 'MRT',
            'MU' => 'MUS',
            'YT' => 'MYT',
            'MA' => 'MAR',
            'MZ' => 'MOZ',
            'NA' => 'NAM',
            'NE' => 'NER',
            'NG' => 'NGA',
            'RE' => 'REU',
            'RW' => 'RWA',
            'SH' => 'SHN',
            'ST' => 'STP',
            'SN' => 'SEN',
            'SC' => 'SYC',
            'SL' => 'SLE',
            'SO' => 'SOM',
            'ZA' => 'ZAF',
            'SS' => 'SSD',
            'SD' => 'SDN',
            'SZ' => 'SWZ',
            'TZ' => 'TZA',
            'TG' => 'TGO',
            'TN' => 'TUN',
            'UG' => 'UGA',
            'EH' => 'ESH',
            'ZM' => 'ZMB',
            'ZW' => 'ZWE',
            'AF' => 'AFG',
            'AM' => 'ARM',
            'AZ' => 'AZE',
            'BH' => 'BHR',
            'BD' => 'BGD',
            'BT' => 'BTN',
            'IO' => 'IOT',
            'BN' => 'BRN',
            'KH' => 'KHM',
            'CN' => 'CHN',
            'CX' => 'CXR',
            'CC' => 'CCK',
            'GE' => 'GEO',
            'HK' => 'HKG',
            'IN' => 'IND',
            'ID' => 'IDN',
            'IR' => 'IRN',
            'IQ' => 'IRQ',
            'JP' => 'JPN',
            'JO' => 'JOR',
            'KZ' => 'KAZ',
            'KP' => 'PRK',
            'KR' => 'KOR',
            'KW' => 'KWT',
            'KG' => 'KGZ',
            'LB' => 'LBN',
            'MO' => 'MAC',
            'MY' => 'MYS',
            'MV' => 'MDV',
            'MN' => 'MNG',
            'MM' => 'MMR',
            'NP' => 'NPL',
            'OM' => 'OMN',
            'PK' => 'PAK',
            'PS' => 'PSE',
            'PH' => 'PHL',
            'QA' => 'QAT',
            'SA' => 'SAU',
            'SG' => 'SGP',
            'LK' => 'LKA',
            'SY' => 'SYR',
            'TW' => 'TWN',
            'TJ' => 'TJK',
            'TH' => 'THA',
            'TR' => 'TUR',
            'TM' => 'TKM',
            'AE' => 'ARE',
            'UZ' => 'UZB',
            'VN' => 'VNM',
            'YE' => 'YEM',
            'AX' => 'ALA',
            'AL' => 'ALB',
            'AD' => 'AND',
            'AT' => 'AUT',
            'BY' => 'BLR',
            'BE' => 'BEL',
            'BA' => 'BIH',
            'BG' => 'BGR',
            'HR' => 'HRV',
            'CY' => 'CYP',
            'CZ' => 'CZE',
            'DK' => 'DNK',
            'EE' => 'EST',
            'FO' => 'FRO',
            'FI' => 'FIN',
            'GI' => 'GIB',
            'GR' => 'GRC',
            'VA' => 'VAT',
            'HU' => 'HUN',
            'IS' => 'ISL',
            'IE' => 'IRL',
            'IL' => 'ISR',
            'LV' => 'LVA',
            'LI' => 'LIE',
            'LU' => 'LUX',
            'MK' => 'MKD',
            'MT' => 'MLT',
            'MD' => 'MDA',
            'MC' => 'MCO',
            'ME' => 'MNE',
            'NL' => 'NLD',
            'NO' => 'NOR',
            'PT' => 'PRT',
            'RO' => 'ROU',
            'RU' => 'RUS',
            'SM' => 'SMR',
            'RS' => 'SRB',
            'SK' => 'SVK',
            'SI' => 'SVN',
            'ES' => 'ESP',
            'SE' => 'SWE',
            'CH' => 'CHE',
            'UA' => 'UKR',
            'GB' => 'GBR',
            'AI' => 'AIA',
            'AG' => 'ATG',
            'AW' => 'ABW',
            'BS' => 'BHS',
            'BB' => 'BRB',
            'BZ' => 'BLZ',
            'BM' => 'BMU',
            'VG' => 'VGB',
            'CA' => 'CAN',
            'KY' => 'CYM',
            'CR' => 'CRI',
            'CU' => 'CUB',
            'DM' => 'DMA',
            'DO' => 'DOM',
            'SV' => 'SLV',
            'GL' => 'GRL',
            'GD' => 'GRD',
            'GP' => 'GLP',
            'GT' => 'GTM',
            'HT' => 'HTI',
            'HN' => 'HND',
            'JM' => 'JAM',
            'MQ' => 'MTQ',
            'MX' => 'MEX',
            'NI' => 'NIC',
            'PA' => 'PAN',
            'PR' => 'PRI',
            'KN' => 'KNA',
            'LC' => 'LCA',
            'PM' => 'SPM',
            'VC' => 'VCT',
            'BL' => 'BLM',
            'TT' => 'TTO',
            'TC' => 'TCA',
            'VI' => 'VIR',
            'AS' => 'ASM',
            'AU' => 'AUS',
            'CK' => 'COK',
            'FJ' => 'FJI',
            'PF' => 'PYF',
            'GU' => 'GUM',
            'KI' => 'KIR',
            'MH' => 'MHL',
            'FM' => 'FSM',
            'NR' => 'NRU',
            'NC' => 'NCL',
            'NZ' => 'NZL',
            'NU' => 'NIU',
            'NF' => 'NFK',
            'MP' => 'MNP',
            'PW' => 'PLW',
            'PG' => 'PNG',
            'PN' => 'PCN',
            'WS' => 'WSM',
            'SB' => 'SLB',
            'TL' => 'TLS',
            'TO' => 'TON',
            'VU' => 'VUT',
            'AR' => 'ARG',
            'BO' => 'BOL',
            'BR' => 'BRA',
            'CL' => 'CHL',
            'CO' => 'COL',
            'EC' => 'ECU',
            'FK' => 'FLK',
            'GF' => 'GUF',
            'GY' => 'GUY',
            'PY' => 'PRY',
            'PE' => 'PER',
            'UY' => 'URY',
            'VE' => 'VEN',
    ];

    foreach ($users as $record) {
        $alpha2 = strtoupper($record->country);
        if (array_key_exists($alpha2, $alpha2toalpha3)) {
            $alpha3 = $alpha2toalpha3[$alpha2];
            $countrycounts[$alpha3] = (int)$record->count;
        }
    }

    return $countrycounts;
}
