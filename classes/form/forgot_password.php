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

namespace local_slxdforgotpassword\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/login/forgot_password_form.php');
require_once($CFG->dirroot . '/login/lib.php');

/**
 * Moodle's forgotten password form with only the email address: no search by username.
 *
 * As Moodle's (login_forgot_password_form): the plugins' fields (extend_forgot_password_form, such as an
 * anti-spam check) first, the reCAPTCHA when the site asks for it, and the same validation, the plugins' included.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class forgot_password extends \login_forgot_password_form {
    /**
     * The form: the email address and the button.
     */
    public function definition() {
        global $CFG, $USER;

        $mform = $this->_form;
        $mform->setDisableShortforms(true);

        // Hook for plugins to extend the form, as Moodle's form does.
        \core_login_extend_forgot_password_form($mform);

        // The autocomplete purpose of the field: \core\user from Moodle 5.3, user/editlib.php before.
        if (method_exists(\core\user::class, 'edit_map_field_purpose')) {
            $purpose = \core\user::edit_map_field_purpose($USER->id, 'email');
        } else {
            require_once($CFG->dirroot . '/user/editlib.php');
            $purpose = user_edit_map_field_purpose($USER->id, 'email');
        }
        $mform->addElement('text', 'email', get_string('email'), 'maxlength="100" size="30"' . $purpose);
        $mform->setType('email', PARAM_RAW_TRIMMED);
        $mform->addRule('email', get_string('required'), 'required', null, 'client');

        // Core's reCAPTCHA in this form, from Moodle 5.0.
        if (function_exists('forgotpassword_captcha_enabled') && forgotpassword_captcha_enabled()) {
            $mform->addElement('recaptcha', 'recaptcha_element', '');
        }

        $mform->addElement('submit', 'submitbutton', get_string('submit', 'local_slxdforgotpassword'));
    }

    /**
     * Moodle's validation, which asks for the username or the email: here the email, which is the only field.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        if (trim((string) ($data['email'] ?? '')) === '') {
            return ['email' => get_string('required')];
        }
        unset($data['username']);
        return parent::validation($data, $files);
    }
}
