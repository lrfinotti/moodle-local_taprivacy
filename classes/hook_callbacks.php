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

namespace local_taprivacy;

/**
 * Hides students' real names from users who hold one of the configured roles.
 *
 * @package   local_taprivacy
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /** @var bool whether the restrictions apply to the user making this request. */
    protected static bool $restricted = false;

    /**
     * Change the name format, and refuse quiz report downloads, for restricted users.
     *
     * @param \core\hook\after_config $hook
     */
    public static function after_config(\core\hook\after_config $hook): void {
        global $CFG, $SCRIPT;

        self::$restricted = self::is_restricted_user();
        if (!self::$restricted) {
            return;
        }

        // These only change the settings for the current request, they are not saved.
        // Moodle uses the second one wherever it asks for the "full" name.
        $format = get_config('local_taprivacy', 'nameformat') ?: 'alternatename';
        $CFG->fullnamedisplay = $format;
        $CFG->alternativefullnameformat = $format;

        // Downloaded reports have the real names in their own columns, whatever the name format.
        // The statistics report has no student names in it.
        if (
            $SCRIPT === '/mod/quiz/report.php'
            && get_config('local_taprivacy', 'blockdownloads')
            && optional_param('download', '', PARAM_ALPHA) !== ''
            && optional_param('mode', '', PARAM_ALPHA) !== 'statistics'
        ) {
            throw new \moodle_exception('downloadblocked', 'local_taprivacy');
        }
    }

    /**
     * Hide the download form and the filter by initials of the real name in quiz reports.
     *
     * This is only cosmetic. Downloads are refused in after_config().
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation(
        \core\hook\output\before_standard_head_html_generation $hook
    ): void {
        global $SCRIPT;

        if (!self::$restricted || $SCRIPT !== '/mod/quiz/report.php') {
            return;
        }
        $selectors = ['.initialbar'];
        if (
            get_config('local_taprivacy', 'blockdownloads')
            && optional_param('mode', '', PARAM_ALPHA) !== 'statistics'
        ) {
            $selectors[] = '.dataformatselector';
        }
        $hook->add_html('<style>' . implode(', ', $selectors) . ' { display: none !important; }</style>');
    }

    /**
     * Does the current user hold one of the configured roles, in any context?
     *
     * @return bool
     */
    protected static function is_restricted_user(): bool {
        global $CFG, $DB, $USER;

        if (during_initial_install() || isset($CFG->upgraderunning)) {
            return false;
        }
        if (!isloggedin() || isguestuser() || is_siteadmin()) {
            return false;
        }
        $roleids = array_filter(explode(',', (string) get_config('local_taprivacy', 'roles')));
        if (!$roleids) {
            return false;
        }
        [$insql, $params] = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED);
        $params['userid'] = $USER->id;
        return $DB->record_exists_select('role_assignments', "userid = :userid AND roleid $insql", $params);
    }
}
