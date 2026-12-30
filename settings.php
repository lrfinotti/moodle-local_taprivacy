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
 * Admin settings.
 *
 * @package   local_taprivacy
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_taprivacy', new lang_string('pluginname', 'local_taprivacy'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configmultiselect(
            'local_taprivacy/roles',
            new lang_string('roles', 'local_taprivacy'),
            new lang_string('roles_desc', 'local_taprivacy'),
            [],
            role_get_names(null, ROLENAME_BOTH, true)
        ));
        $settings->add(new admin_setting_configselect(
            'local_taprivacy/nameformat',
            new lang_string('nameformat', 'local_taprivacy'),
            new lang_string('nameformat_desc', 'local_taprivacy'),
            'alternatename',
            [
                'alternatename' => new lang_string('alternatename'),
                'firstname' => new lang_string('firstname'),
            ]
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_taprivacy/blockdownloads',
            new lang_string('blockdownloads', 'local_taprivacy'),
            new lang_string('blockdownloads_desc', 'local_taprivacy'),
            1
        ));
    }
}
