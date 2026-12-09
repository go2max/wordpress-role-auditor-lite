# WordPress Role Auditor

A friendly, **read-only** WordPress plugin that shows you who can do what on your site. It lists every role, flags the powerful ("sensitive") capabilities each role has, and labels user accounts that deserve a second look. It never changes anything.

## Why this exists

Over time, WordPress sites collect roles and users: a contractor who became an administrator "just for a day", a plugin that added its own role, an account with no role at all. Reviewing that by hand through the dashboard is slow. Role Auditor builds one tidy inventory you can read, share, or export to CSV, so you can decide what to tighten up, using whatever tool you prefer for the actual changes.

## Features

- Inventory of all roles with the number of enabled capabilities.
- Highlights nine sensitive capabilities per role: `manage_options`, `edit_users`, `create_users`, `delete_users`, `install_plugins`, `update_plugins`, `delete_plugins`, `update_core`, `unfiltered_html`.
- Lists up to 500 users with their roles and a review label: `standard`, `privileged`, `multiple-privileged-roles` or `no-role`.
- One-click CSV export of the latest audit.
- Read-only by design: no role, capability or user is ever edited.
- Admin-only (`manage_options`), nonce-protected, all output escaped.
- Clean, non-destructive uninstall.

## Quick start

1. Copy this folder to `wp-content/plugins/wordpress-role-auditor/` (or zip it and use Plugins > Add New > Upload Plugin).
2. Activate **WordPress Role Auditor**.
3. Go to **Tools > Role Auditor** and click **Build role and user inventory**.

## Installation

See [docs/INSTALLATION.md](docs/INSTALLATION.md). Requires WordPress 6.2+ and PHP 7.4+.

## Usage walkthrough

1. Open **Tools > Role Auditor**.
2. Click **Build role and user inventory**. The page reloads with results.
3. In the **Roles** table, check the "Sensitive capabilities" column. Anything other than the roles you expect (usually just Administrator) is worth investigating.
4. In the **Users** table, look at the **Signal** column:
   - `standard`: none of the user's roles hold sensitive capabilities.
   - `privileged`: one role with sensitive capabilities.
   - `multiple-privileged-roles`: two or more such roles. Check that this is intended.
   - `no-role`: the account has no role. Often a leftover.
5. Click **Export CSV** to download the same data for a spreadsheet or a review meeting.
6. Make any changes using your usual tools. Re-run the audit afterwards to confirm.

Signals are prompts for human review, not verdicts. Plenty of sensitive access is perfectly intentional.

More detail: [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

## How it works (short version)

Clicking the button sends a nonce-protected form to `admin-post.php`. The plugin reads `wp_roles()`, asks `WRA_Rules::enabled()` which sensitive capabilities each role holds, then reads up to 500 users and labels each with `WRA_Rules::user_signal()`. The result is saved in a per-admin transient for one hour and shown on the page; export re-formats that cached copy as CSV. Full tour: [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md).

## Privacy and safety

**Reads:** role names, slugs and capability maps; user IDs, logins, emails and role assignments (up to 500 accounts).
**Writes:** only a temporary, per-admin cache (transient `wra_results_<user id>`, expires after one hour). Removed on uninstall.
**Never:** modifies roles, capabilities or users; sends data to any external service; creates custom database tables; runs for non-administrators.

CSV files contain user emails, so handle downloads according to your own data policies.

## Limitations

- Only the first 500 users (by ID) are scanned; the page warns when the limit is hit.
- The list of sensitive capabilities is fixed in code (`WRA_Rules::sensitive()`), not configurable in the UI.
- It checks role capabilities, not per-user capability overrides or capabilities granted by other plugins at runtime.
- Multisite super-admin status is not examined.
- Strings are wrapped for translation but no translation files ship yet.

## FAQ

Short answers live in [docs/FAQ.md](docs/FAQ.md). For example: *Will it change my roles?* No. *Is my data sent anywhere?* No.

## Running the tests

Plain PHP, no WordPress needed:

```bash
php tests/run-plain.php
```

With PHPUnit (9.6) installed (`composer install`):

```bash
vendor/bin/phpunit
```

Syntax check: `find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l`

## Contributing

Bug reports and pull requests are welcome. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

Want to try it on a real site first? Follow the hands-on checklist in [docs/TESTING.md](docs/TESTING.md).

## About / Built with AI

WordPress Role Auditor was **designed and written by Maxxed AI**. The code is AI-generated and was human-reviewed and directed. It is small and has a unit-tested rules engine, but it has not had a formal third-party security audit. Please read the code and try it on a staging site before relying on it in production. Reviews and fixes are very welcome.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
