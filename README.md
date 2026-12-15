# Forgotten password by email (`local_slxdforgotpassword`)

Español: [README.es.md](README.es.md)

Moodle local plugin that leaves the **forgotten password** page with a single field, the **email address**: without the
search by username that Moodle has. It does not touch core and has no settings: installed, it works. Developed by Studio LXD;
generic (no texts or data of any organisation).

## Requirements

- Moodle 4.5 to 5.3 (`requires = 2024100700`, `supported = [405, 503]`) and PHP 8.1 or later (the minimum of the Moodle version).
- No dependencies on other plugins.
- Version 0.1.0, maturity ALPHA.

## Installation

1. Copy the folder to `local/slxdforgotpassword` (in Moodle 5.1 or later, `public/local/slxdforgotpassword`).
2. Run the upgrade: *Site administration > Notifications*, or `php admin/cli/upgrade.php`.

To stop using it, uninstall it: Moodle's page shows its two searches again.

## How it works

- **The plugin's page** (`/local/slxdforgotpassword/index.php`, in Moodle's `login` layout) asks only for the email and does
  with it what Moodle's does: it calls `core_login_process_password_reset()` (same email with the link, same checks,
  *Protect usernames*, `protectusernames`, included) and the plugins' hooks (`extend_forgot_password_form`, its validation
  and `post_forgot_password_requests`), so the fields other plugins add to the form, such as an anti-spam check, are still
  there. Core's reCAPTCHA, if the site asks for it, too. The form is Moodle's (`login_forgot_password_form`) without the
  username field.
- **Moodle's page** (`login/forgot_password.php`) is still the one of the email's link, where the new password is set. A
  `\core\hook\after_config` hook sends to the plugin's page only the request for the form: a `GET` without a token (neither in
  the address, the email's link, nor in the session, where Moodle keeps it when it redirects to itself). So every link to
  «Forgotten your password?» (the login page's, an email's, one typed by hand) reaches the plugin's page, and the email's
  link keeps working.
- **It does not use the *Forgotten password URL* setting** (`forgottenpasswordurl`): with it, Moodle's page sends every request
  there, the email's link included, and the token would be lost. If the site has that setting, the plugin steps aside: the
  setting rules.

## Privacy

The plugin stores no personal data (`null_provider`): the reset request is Moodle's.

## Tests

```bash
vendor/bin/phpunit --testsuite local_slxdforgotpassword_testsuite
```

## License

GNU GPL v3 or later. © 2026 Studio LXD.
