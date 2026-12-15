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

use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(forgot_password::class)]
/**
 * Tests for the forgotten password form by email.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdforgotpassword\form\forgot_password
 */
final class forgot_password_test extends \advanced_testcase {
    /**
     * The form asks for the email only.
     */
    public function test_definition(): void {
        $this->resetAfterTest();
        $form = new forgot_password();
        $mform = (new \ReflectionProperty($form, '_form'))->getValue($form);

        $this->assertTrue($mform->elementExists('email'));
        $this->assertFalse($mform->elementExists('username'));
        $this->assertFalse($mform->elementExists('searchbyusername'));
        $this->assertTrue($mform->elementExists('submitbutton'));
    }

    /**
     * An empty or wrong email is refused; a valid one passes Moodle's validation of the email (other plugins, such as
     * an anti-spam check, may still add their own errors).
     */
    public function test_validation(): void {
        global $CFG;
        $this->resetAfterTest();
        $CFG->protectusernames = 1;
        $user = $this->getDataGenerator()->create_user(['email' => 'learner@example.com']);
        $form = new forgot_password();

        $this->assertArrayHasKey('email', $form->validation(['email' => ''], []));
        $this->assertArrayHasKey('email', $form->validation(['email' => 'not an email'], []));
        $this->assertArrayNotHasKey('email', $form->validation(['email' => $user->email], []));
        $this->assertArrayNotHasKey('username', $form->validation(['email' => $user->email], []));
    }
}
