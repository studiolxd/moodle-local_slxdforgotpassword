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
 * Forgotten password, by email address only: the page where Moodle's sends the request for the form
 * (local\hook_callbacks::after_config). It sends Moodle's email with the reset link, which leads to Moodle's page.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.RequireLogin.Missing -- Public page: the forgotten password, as Moodle's.
// From the plugin's folder, or from the web root when the folder is a symbolic link (__DIR__ is then the link's target).
require((is_file(__DIR__ . '/../../config.php') || empty($_SERVER['DOCUMENT_ROOT']))
    ? __DIR__ . '/../../config.php'
    : rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/config.php');
require_once($CFG->libdir . '/authlib.php');
require_once($CFG->dirroot . '/login/lib.php');

$PAGE->set_url('/local/slxdforgotpassword/index.php');
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('login');
$PAGE->set_title(get_string('passwordforgotten'));
$PAGE->set_heading($SITE->fullname);

// As Moodle's page: a site that sends the forgotten password elsewhere goes there, and a user already logged in has
// nothing to do here.
if (!empty($CFG->forgottenpasswordurl)) {
    redirect($CFG->forgottenpasswordurl);
}
if (isloggedin() && !isguestuser()) {
    redirect($CFG->wwwroot . '/index.php', get_string('loginalready'), 5);
}

$mform = new \local_slxdforgotpassword\form\forgot_password();

if ($data = $mform->get_data()) {
    // As core_login_process_password_reset_request(), with the email.
    [$status, $notice, $url] = core_login_process_password_reset('', $data->email);
    core_login_post_forgot_password_requests($data);

    echo $OUTPUT->header();
    notice($notice, $url);
    die; // Never reached.
}

echo $OUTPUT->header();
echo $OUTPUT->box(get_string('instructions', 'local_slxdforgotpassword'), 'generalbox boxwidthnormal boxaligncenter');
$mform->display();
echo $OUTPUT->footer();
