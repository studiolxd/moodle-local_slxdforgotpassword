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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(redirect_rule::class)]
/**
 * Tests for the requests of Moodle's forgotten password page that go to the plugin's.
 *
 * @package    local_slxdforgotpassword
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_slxdforgotpassword\local\redirect_rule
 */
final class redirect_rule_test extends \basic_testcase {
    /**
     * Requests and whether they go to the plugin's page.
     *
     * @return array
     */
    public static function requests_provider(): array {
        return [
            'The form' => ['/login/forgot_password.php', 'GET', false, false, '', true],
            'Another page' => ['/login/index.php', 'GET', false, false, '', false],
            'The email link' => ['/login/forgot_password.php', 'GET', true, false, '', false],
            'Moodle\'s redirect with the token in the session' => ['/login/forgot_password.php', 'GET', false, true, '', false],
            'A form post' => ['/login/forgot_password.php', 'POST', false, false, '', false],
            'The site sends it elsewhere' => ['/login/forgot_password.php', 'GET', false, false, 'https://example.com', false],
        ];
    }

    /**
     * Only a request for the form of Moodle's page goes to the plugin's.
     *
     * @param string $script
     * @param string $method
     * @param bool $hastoken
     * @param bool $hassessiontoken
     * @param string $forgottenpasswordurl
     * @param bool $expected
     * @dataProvider requests_provider
     */
    #[DataProvider('requests_provider')]
    public function test_applies(
        string $script,
        string $method,
        bool $hastoken,
        bool $hassessiontoken,
        string $forgottenpasswordurl,
        bool $expected
    ): void {
        $this->assertSame(
            $expected,
            redirect_rule::applies($script, $method, $hastoken, $hassessiontoken, $forgottenpasswordurl)
        );
    }
}
