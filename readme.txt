=== WordPress Role Auditor ===
Contributors: maxxedai
Tags: roles, capabilities, users, security audit
Requires at least: 6.2
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inventory roles, sensitive capabilities, and assigned users without changing access.

== Description ==

WordPress Role Auditor builds a bounded, read-only inventory of WordPress roles and up to 500 users. The report identifies sensitive capabilities, accounts with no role, and accounts assigned multiple privileged roles. Results can be exported to CSV. Signals require manual review; the plugin never changes capabilities or role assignments.

Designed and written by Maxxed AI (AI-generated code, human-reviewed and directed). Please review before production use.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP via Plugins > Add New > Upload Plugin.
2. Activate the plugin through the "Plugins" screen.
3. Go to Tools > Role Auditor to run your first audit.

== Frequently Asked Questions ==

= Does this plugin change any roles or capabilities? =

No. It is strictly read-only.

= How many users does it scan? =

Up to 500 accounts per audit, as a safety bound. The report flags when this limit is reached.

= Where are results stored? =

In a short-lived, per-admin WordPress transient that expires after one hour.

== Privacy ==

The plugin processes user logins, emails, and role assignments already in your database, only to build the on-screen report and optional CSV export. No data is sent to any external service.

== Changelog ==

= 1.1.0 =
* Standalone plugin layout, About panel, guarded uninstall, rules-engine tests.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.0 =
No breaking changes.
