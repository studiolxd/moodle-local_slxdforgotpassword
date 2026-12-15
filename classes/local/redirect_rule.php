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

/**
 * When a request for Moodle's forgotten password page goes to the plugin's.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class redirect_rule {
    /** @var string Moodle's forgotten password page, as $SCRIPT gives it. */
    public const CORE_PAGE = '/login/forgot_password.php';

    /**
     * Whether the request goes to the plugin's page: a GET for Moodle's page that asks for the form, that is, without
     * a reset token (in the URL, from the email's link, or in the session, where Moodle's page keeps it for its own
     * redirect), and when the site does not send the forgotten password to another URL (forgottenpasswordurl).
     *
     * @param string $script The script of the request ($SCRIPT).
     * @param string $method The request's method.
     * @param bool $hastoken Whether the request brings a token.
     * @param bool $hassessiontoken Whether the session keeps one.
     * @param string $forgottenpasswordurl The site setting forgottenpasswordurl.
     * @return bool
     */
    public static function applies(
        string $script,
        string $method,
        bool $hastoken,
        bool $hassessiontoken,
        string $forgottenpasswordurl
    ): bool {
        return $script === self::CORE_PAGE
            && strtoupper($method) === 'GET'
            && !$hastoken
            && !$hassessiontoken
            && $forgottenpasswordurl === '';
    }
}
