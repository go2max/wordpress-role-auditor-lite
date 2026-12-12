# WordPress Role Auditor

[![CI](https://github.com/go2max/wordpress-role-auditor-lite/actions/workflows/ci.yml/badge.svg)](https://github.com/go2max/wordpress-role-auditor-lite/actions/workflows/ci.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE)
[![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](wordpress-role-auditor.php)
[![WordPress 6.2+](https://img.shields.io/badge/WordPress-6.2%2B-21759b.svg)](readme.txt)

**See who can do what on your WordPress site.** A read-only audit of every role, the powerful capabilities each one holds, and the user accounts that deserve a second look, exportable to CSV. It never changes anything.

![Role Auditor report: roles with user counts and sensitive capabilities](assets/screenshots/role-auditor-overview.png)

<sub>Real screenshot: WordPress 7.2 on PHP 8.3 (WordPress Playground) with demo roles and users.</sub>

## Features

- **Role inventory**: every role with its user count, number of enabled capabilities, and which of nine sensitive capabilities it holds (`manage_options`, `edit_users`, `create_users`, `delete_users`, `install_plugins`, `update_plugins`, `delete_plugins`, `update_core`, `unfiltered_html`).
- **User review signals**: up to 500 accounts, each labelled `standard`, `privileged`, `multiple-privileged-roles` or `no-role`.
- **CSV export** of the latest audit, with spreadsheet-formula (CSV injection) protection.
- **Read-only by design**: no role, capability or user is ever edited.
- **Locked down**: admin-only (`manage_options`), nonce-protected forms, all output escaped, no external requests.
- **Clean uninstall**: removes only its own one-hour cache.

<table>
  <tr>
    <td><img src="assets/screenshots/users-signals.png" alt="Users table with colour-coded review signals"></td>
    <td><img src="assets/screenshots/roles-sensitive-capabilities.png" alt="Roles table listing sensitive capabilities per role"></td>
  </tr>
  <tr>
    <td align="center">Accounts with review signals</td>
    <td align="center">Sensitive capabilities per role</td>
  </tr>
</table>

## Installation

**From a ZIP (recommended)**

1. Download the latest `wordpress-role-auditor` ZIP from the [CI artifacts](https://github.com/go2max/wordpress-role-auditor-lite/actions/workflows/ci.yml) (open the most recent green run on `main`; GitHub sign-in required), or build it yourself (below).
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the ZIP, then **Install Now** and **Activate**.

**From source**

```bash
git clone https://github.com/go2max/wordpress-role-auditor-lite.git
cd wordpress-role-auditor-lite
# Either copy the folder into wp-content/plugins/wordpress-role-auditor/ ...
# ... or build a clean, installable ZIP (dev files are excluded via .gitattributes):
git archive --format=zip --prefix=wordpress-role-auditor/ -o wordpress-role-auditor.zip HEAD
```

More options: [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Usage

1. Open **Tools > Role Auditor** and click **Build role and user inventory**.
2. **Roles**: anything other than the roles you expect (usually just Administrator) holding sensitive capabilities is worth investigating.
3. **Users**: review the **Signal** column.
   - `privileged`: one role with sensitive capabilities.
   - `multiple-privileged-roles`: two or more such roles. Check this is intended.
   - `no-role`: the account has no role. Often a leftover.
4. Click **Export CSV** for a spreadsheet or review meeting. Make changes with your usual tools, then re-run the audit.

Signals are prompts for human review, not verdicts. Full guide: [docs/USER_GUIDE.md](docs/USER_GUIDE.md). How it works: [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md).

## FAQ

**Will it change my roles or users?** No. It only reads. The one thing it writes is a per-admin cached report (transient `wra_results_<user id>`) that expires after an hour.

**Is any data sent anywhere?** No. Nothing leaves your server. The CSV contains user emails, so handle downloads under your own data policy.

**Why only 500 users?** A safety bound so large sites can't run out of memory or time out. The page tells you when there were more.

**Does it see per-user capability grants or multisite super admins?** No. It audits role capabilities only. More answers in [docs/FAQ.md](docs/FAQ.md).

## Requirements

- WordPress 6.2 or newer (tested up to 7.2)
- PHP 7.4 or newer (CI runs 7.4, 8.1 and 8.3)
- An administrator account (`manage_options`)

## Development

```bash
composer install
vendor/bin/phpunit            # unit tests for the rules engine
php tests/run-plain.php       # same tests, no Composer needed
composer lint                 # php -l on every PHP file
```

A hands-on checklist for trying it on a real (staging) site is in [docs/TESTING.md](docs/TESTING.md).

## Contributing

Issues and pull requests are welcome. Keep the plugin read-only, put pure logic in `WRA_Rules` with tests, and escape all output. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md). Changes are listed in [docs/CHANGELOG.md](docs/CHANGELOG.md).

> Built with AI assistance and human review; please try it on a staging site before production.

## License

[GPL-2.0-or-later](LICENSE).
