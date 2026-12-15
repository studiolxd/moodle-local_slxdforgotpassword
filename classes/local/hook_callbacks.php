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

namespace local_slxdforgotpassword\local;

use core\hook\after_config;
use core\url;

/**
 * Hook callbacks of local_slxdforgotpassword.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Sends a request for Moodle's forgotten password page (login/forgot_password.php) to the plugin's, which asks
     * only for the email address. Only the request for the form: Moodle's page keeps the link of the email
     * (?token=…, and its redirect to itself with the token in the session), where the user sets the new password.
     *
     * Not with the site setting forgottenpasswordurl: Moodle's page sends there every request, the email's link
     * included, and the token would be lost.
     *
     * @param after_config $hook
     */
    public static function after_config(after_config $hook): void {
        global $CFG, $SCRIPT, $SESSION;

        if (during_initial_install() || CLI_SCRIPT || AJAX_SCRIPT || empty($SCRIPT)) {
            return;
        }
        if (
            !redirect_rule::applies(
                $SCRIPT,
                $_SERVER['REQUEST_METHOD'] ?? '',
                optional_param('token', '', PARAM_ALPHANUM) !== '',
                !empty($SESSION->password_reset_token),
                (string) ($CFG->forgottenpasswordurl ?? '')
            )
        ) {
            return;
        }
        redirect(new url('/local/slxdforgotpassword/index.php'));
    }
}
